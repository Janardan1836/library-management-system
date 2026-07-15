<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\LibraryUser;
use App\Models\IssuedBook;
class DashboardController extends Controller
{
    public function index()
    {
        if (!session()->has('user_id')) {
            return redirect('/login');
        }

        $totalBooks = Book::count();
        $totalUsers = LibraryUser::count();
 $totalBooksIssued = IssuedBook::count();
 
        $recentBooks = Book::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalBooks',
            'totalUsers',
            'issuedBooksCount',
            'recentBooks'
        ));
    }
    
}