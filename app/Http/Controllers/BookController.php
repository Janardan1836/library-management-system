<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    // =========================
    // ADMIN - View All Books
    // =========================
    public function index()
    {
        $books = Book::all();

        return view('admin.books.index', compact('books'));
    }

    // =========================
    // USER - View Available Books
    // =========================
    public function userBookList()
    {
        $books = Book::where('quantity', '>', 0)->get();

        return view('home-interface.booklist', compact('books'));
    }

    // =========================
    // ADMIN - Add Book Form
    // =========================
    public function create()
    {
        return view('admin.books.create');
    }

    // =========================
    // ADMIN - Save Book
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'category' => 'required',
            'quantity' => 'required|integer|min:1',
        ]);

        Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'category' => $request->category,
            'quantity' => $request->quantity,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Book Added Successfully');
    }

    // =========================
    // ADMIN - Edit Book Form
    // =========================
    public function edit($id)
    {
        $book = Book::findOrFail($id);

        return view('admin.books.edit', compact('book'));
    }

    // =========================
    // ADMIN - Update Book
    // =========================
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'category' => 'required',
            'quantity' => 'required|integer|min:0',
        ]);

        $book = Book::findOrFail($id);

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'category' => $request->category,
            'quantity' => $request->quantity,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Book Updated Successfully');
    }

    // =========================
    // ADMIN - Delete Book
    // =========================
    public function destroy($id)
    {
        $book = Book::findOrFail($id);

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Book Deleted Successfully');
    }
}