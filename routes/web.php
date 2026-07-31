<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\IssuedBookController;
use App\Models\User;
use App\Models\Book;
use App\Models\IssuedBook;

/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/

Route::get('/', [AuthController::class, 'showLogin'])->name('home');

/*
|--------------------------------------------------------------------------
| Authentication
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'loginSubmit'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register-submit', [AuthController::class, 'registerSubmit'])->name('register.submit');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {

    $totalBooks = Book::count();
    $totalUsers = User::count();

    $totalBooksIssued = IssuedBook::where('status', 'Issued')->count();
    $booksReturned = IssuedBook::where('status', 'Returned')->count();

    $booksDueSoon = IssuedBook::where('status', 'Issued')
        ->whereDate('due_date', '<=', now()->addDays(3))
        ->count();

    $currentIssuedBooks = IssuedBook::with('book')
        ->where('status', 'Issued')
        ->latest()
        ->take(5)
        ->get();

    $recentBooks = Book::latest()
        ->take(5)
        ->get();

    $newRegistrations = User::whereDate('created_at', today())->count();

    $availableBooks = Book::where('quantity', '>', 0)->count();

    return view('admin.dashboard', compact(
        'totalBooks',
        'totalUsers',
        'totalBooksIssued',
        'booksReturned',
        'booksDueSoon',
        'currentIssuedBooks',
        'recentBooks',
        'newRegistrations',
        'availableBooks'
    ));

})->name('dashboard');

/*
|--------------------------------------------------------------------------
| User Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/user-dashbord', [AuthController::class, 'userDashboard'])
    ->middleware('auth')
    ->name('user.dashbord');

Route::get('/user/dashboard', [AuthController::class, 'userDashboard'])
    ->middleware('auth')
    ->name('user.dashboard');

Route::get('/user/profile', [AuthController::class, 'userProfile'])
    ->middleware('auth')
    ->name('user.profile');

/*
|--------------------------------------------------------------------------
| Books
|--------------------------------------------------------------------------
*/

Route::resource('books', BookController::class);

Route::get('/user/books', [BookController::class, 'userBookList'])
    ->middleware('auth')
    ->name('user.books');

/*
|--------------------------------------------------------------------------
| Users
|--------------------------------------------------------------------------
*/

Route::get('/users', [UserController::class, 'index'])->name('users.index');

Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');

Route::post('/users/update/{id}', [UserController::class, 'update'])->name('users.update');

Route::get('/users/delete/{id}', [UserController::class, 'destroy'])->name('users.delete');

/*
|--------------------------------------------------------------------------
| Admin Book Issue
|--------------------------------------------------------------------------
*/

Route::get('/issue-book', [IssuedBookController::class, 'create'])
    ->name('issue.create');

Route::post('/admin/issue-book', [IssuedBookController::class, 'store'])
    ->name('issue.store');

/*
|--------------------------------------------------------------------------
| User Book Issue
|--------------------------------------------------------------------------
*/

Route::post('/issue-book', [IssuedBookController::class, 'issueBook'])
    ->middleware('auth')
    ->name('issue.book');

Route::get('/my-issued-books', [IssuedBookController::class, 'userIssuedBooks'])
    ->middleware('auth')
    ->name('issue.book.list');

Route::post('/cancel-issue/{id}', [IssuedBookController::class, 'cancelIssue'])
    ->middleware('auth')
    ->name('cancel.issue');

/*
|--------------------------------------------------------------------------
| Admin Issued / Returned / Due Books
|--------------------------------------------------------------------------
*/

Route::get('/issued-books', [IssuedBookController::class, 'index'])
    ->name('issued.index');

Route::get('/due-books', [IssuedBookController::class, 'dueBooks'])
    ->name('due.books');

Route::get('/return-book/{id}', [IssuedBookController::class, 'returnBook'])
    ->name('return.book');

Route::get('/returned-books', [IssuedBookController::class, 'returnedBooks'])
    ->name('returned.books');
    Route::post('/issue-book', [IssuedBookController::class, 'issueBook'])
    ->name('issue.book');
    Route::get('/issue-book/{id}', [IssuedBookController::class, 'showIssueForm'])
    ->name('issue.form');
    Route::post('/issue-book', [IssuedBookController::class, 'issueBook'])
    ->name('issue.book');
    Route::post('/approve-request/{id}', 
    [IssuedBookController::class,'approveRequest']
)->name('approve.request');
Route::get('/user/return-book/{id}', [IssuedBookController::class, 'userReturnBook'])
    ->middleware('auth')
    ->name('user.return.book');
    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.submit');

Route::get('/admin/dashboard', [AuthController::class, 'adminDashboard'])
    ->name('admin.dashboard');

Route::get('/admin/logout', [AuthController::class, 'adminLogout'])
    ->name('admin.logout');
    