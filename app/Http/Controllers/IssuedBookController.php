<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

use App\Models\Book;
use App\Models\LibraryUser;
use App\Models\IssuedBook;
use App\Models\UserBook;


class IssuedBookController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | ADMIN : Issue Book Form
    |--------------------------------------------------------------------------
    */

    public function create()
{
    $books = Book::all();

    $users = LibraryUser::all();


    $requests = UserBook::with(['book','user'])
        ->where('status','Pending')
        ->latest()
        ->get();


    return view(
        'admin.issued_books.create',
        compact('books','users','requests')
    );
}


    /*
    |--------------------------------------------------------------------------
    | ADMIN : Save Issued Book
    |--------------------------------------------------------------------------
    */

    public function store(Request $request)
    {
        $request->validate([
            'book_id'=>'required',
            'user_id'=>'required',
            'issue_date'=>'required|date',
            'due_date'=>'required|date',
        ]);


        $book = Book::findOrFail($request->book_id);


        if($book->quantity <= 0)
        {
            return back()->with('error','Book is Out of Stock.');
        }



        IssuedBook::create([

            'book_id'=>$request->book_id,

            'user_id'=>$request->user_id,

            'issue_date'=>$request->issue_date,

            'due_date'=>$request->due_date,

            'return_date'=>null,

            'status'=>'Issued',

        ]);



        $book->decrement('quantity');



        return redirect()
        ->route('issued.index')
        ->with('success','Book Issued Successfully');

    }





    /*
    |--------------------------------------------------------------------------
    | ADMIN : Issued Books
    |--------------------------------------------------------------------------
    */

    public function index()
    {

        $issuedBooks = IssuedBook::with(['book','user'])
        ->where('status','Issued')
        ->latest()
        ->get();


        return view(
            'admin.issued_books.index',
            compact('issuedBooks')
        );

    }





    /*
    |--------------------------------------------------------------------------
    | USER : Open Issue Page
    |--------------------------------------------------------------------------
    */

    public function showIssueForm($id)
    {

        $book = Book::findOrFail($id);

        $user = Auth::user();


        return view(
            'home-interface.showdate',
            compact('book','user')
        );

    }





    /*
    |--------------------------------------------------------------------------
    | USER : Send Issue Request
    |--------------------------------------------------------------------------
    */

    public function issueBook(Request $request)
    {


        $request->validate([

            'book_id'=>'required|exists:books,id',

            'user_id'=>'required',

            'issue_date'=>'required|date',

            'due_date'=>'required|date',

        ]);



        $book = Book::findOrFail($request->book_id);



        if($book->quantity <= 0)
        {
            return back()
            ->with('error','Book is Out of Stock.');
        }




        // Check duplicate request

        $alreadyRequested = UserBook::where('book_id',$request->book_id)

        ->where('user_id',$request->user_id)

        ->where('status','Pending')

        ->exists();



        if($alreadyRequested)
        {
            return back()
            ->with(
                'error',
                'You already requested this book.'
            );
        }





        UserBook::create([

            'book_id'=>$request->book_id,

            'user_id'=>$request->user_id,

            'issue_date'=>$request->issue_date,

            'due_date'=>$request->due_date,

            'status'=>'Pending',

        ]);




        return redirect()
        ->route('user.books')
        ->with(
            'success',
            'Book request sent successfully.'
        );


    }
    





    /*
    |--------------------------------------------------------------------------
    | USER : My Requests
    |--------------------------------------------------------------------------
    */

   public function userIssuedBooks()
{
    $issuedBooks = IssuedBook::with('book')
        ->where('user_id', Auth::id())
        ->where('status', 'Issued')
        ->latest()
        ->get();

    return view('home-interface.myissued', compact('issuedBooks'));
}
public function userReturnBook($id)
{
    $issue = IssuedBook::where('id', $id)
        ->where('user_id', Auth::id())
        ->where('status', 'Issued')
        ->firstOrFail();

    // Update issued book
    $issue->status = 'Returned';
    $issue->return_date = now();
    $issue->save();

    // Increase available quantity
    Book::where('id', $issue->book_id)
        ->increment('quantity');

    return redirect()
        ->route('issue.book.list')
        ->with('success', 'Book returned successfully.');
}



    /*
    |--------------------------------------------------------------------------
    | ADMIN : Approve Request
    |--------------------------------------------------------------------------
    */

   public function approveRequest($id)
{
    $request = UserBook::findOrFail($id);


    // Check request is pending
    if($request->status != 'Pending')
    {
        return back()->with('error','Request already processed.');
    }


    // Create issued book record
    IssuedBook::create([

        'book_id' => $request->book_id,

        'user_id' => $request->user_id,

        'issue_date' => $request->issue_date,

        'due_date' => $request->due_date,

        'return_date' => null,

        'status' => 'Issued',

    ]);



    // Change Pending to Approved
    $request->status = 'Approved';
    $request->save();



    // Reduce book quantity
    Book::where('id',$request->book_id)
        ->decrement('quantity');



    return back()->with(
        'success',
        'Book request approved successfully.'
    );
}





    /*
    |--------------------------------------------------------------------------
    | ADMIN : Return Book
    |--------------------------------------------------------------------------
    */

    public function returnBook($id)
    {

        $issue = IssuedBook::findOrFail($id);



        $issue->status='Returned';

        $issue->return_date=now();

        $issue->save();



        Book::where('id',$issue->book_id)
        ->increment('quantity');



        return back()
        ->with(
            'success',
            'Book Returned Successfully.'
        );

    }





    /*
    |--------------------------------------------------------------------------
    | ADMIN : Returned Books
    |--------------------------------------------------------------------------
    */

    public function returnedBooks()
    {

        $returnedBooks = IssuedBook::with(['book','user'])

        ->where('status','Returned')

        ->latest()

        ->get();



        return view(
            'admin.issued_books.returned',
            compact('returnedBooks')
        );

    }





    /*
    |--------------------------------------------------------------------------
    | ADMIN : Due Books
    |--------------------------------------------------------------------------
    */

    public function dueBooks()
    {

        $dueBooks = IssuedBook::with(['book','user'])

        ->where('status','Issued')

        ->whereDate(
            'due_date',
            '<=',
            Carbon::today()
        )

        ->latest()

        ->get();



        return view(
            'admin.issued_books.due',
            compact('dueBooks')
        );

    }
    

}