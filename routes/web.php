<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\IssuedBookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CategoryController;

/*
| Home
*/

Route::get('/', [AuthController::class, 'showLogin'])->name('home');

/*
| Authentication (Users)
*/

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'loginSubmit'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register-submit', [AuthController::class, 'registerSubmit'])->name('register.submit');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

/*
| Admin Authentication
*/

Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.submit');
Route::get('/admin/logout', [AuthController::class, 'adminLogout'])->name('admin.logout');

/*
| Admin Dashboard
*/

Route::get('/admin/dashboard', [AuthController::class, 'adminDashboard'])
    ->middleware('admin')
    ->name('admin.dashboard');

/*
| Admin Books
*/

Route::resource('books', BookController::class)->middleware('admin');

/*
| Admin Authors
*/

Route::resource('authors', AuthorController::class)->middleware('admin');

/*
| Admin Categories
*/

Route::resource('categories', CategoryController::class)->middleware('admin');

/*
| Admin Users
*/

Route::get('/users', [UserController::class, 'index'])
    ->middleware('admin')
    ->name('users.index');

Route::get('/users/edit/{id}', [UserController::class, 'edit'])
    ->middleware('admin')
    ->name('users.edit');

Route::post('/users/update/{id}', [UserController::class, 'update'])
    ->middleware('admin')
    ->name('users.update');

Route::get('/users/delete/{id}', [UserController::class, 'destroy'])
    ->middleware('admin')
    ->name('users.delete');

/*
| Admin Book Issue
*/

Route::get('/issue-book', [IssuedBookController::class, 'create'])
    ->middleware('admin')
    ->name('issue.create');

Route::post('/admin/issue-book', [IssuedBookController::class, 'store'])
    ->middleware('admin')
    ->name('issue.store');

Route::get('/issued-books', [IssuedBookController::class, 'index'])
    ->middleware('admin')
    ->name('issued.index');

Route::get('/due-books', [IssuedBookController::class, 'dueBooks'])
    ->middleware('admin')
    ->name('due.books');

Route::get('/return-book/{id}', [IssuedBookController::class, 'returnBook'])
    ->middleware('admin')
    ->name('return.book');

Route::get('/returned-books', [IssuedBookController::class, 'returnedBooks'])
    ->middleware('admin')
    ->name('returned.books');

Route::post('/approve-request/{id}', [IssuedBookController::class, 'approveRequest'])
    ->middleware('admin')
    ->name('approve.request');

/*
| User Dashboard & Profile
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
| User Books
*/

Route::get('/user/books', [BookController::class, 'userBookList'])
    ->middleware('auth')
    ->name('user.books');

/*
| User Book Issue
*/

Route::get('/issue-book/{id}', [IssuedBookController::class, 'showIssueForm'])
    ->middleware('auth')
    ->name('issue.form');

Route::post('/issue-book', [IssuedBookController::class, 'issueBook'])
    ->middleware('auth')
    ->name('issue.book');

Route::get('/my-issued-books', [IssuedBookController::class, 'userIssuedBooks'])
    ->middleware('auth')
    ->name('issue.book.list');

Route::post('/cancel-issue/{id}', [IssuedBookController::class, 'cancelIssue'])
    ->middleware('auth')
    ->name('cancel.issue');

Route::get('/user/return-book/{id}', [IssuedBookController::class, 'userReturnBook'])
    ->middleware('auth')
    ->name('user.return.book');
