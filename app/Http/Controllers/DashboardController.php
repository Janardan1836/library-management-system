<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\IssuedBook;

class DashboardController extends Controller
{
    public function index()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        $totalBooks = Book::count();
        $totalUsers = User::count();
        $totalBooksIssued = IssuedBook::count();

        $recentBooks = Book::latest()->take(5)->get();

        return view('dashboard', compact(
            'totalBooks',
            'totalUsers',
            'totalBooksIssued',
            'recentBooks'
        ));
    }
}
