<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // ================= USER LOGIN =================

    public function showLogin()
    {
        return view('home-interface.home');
    }

    // ================= USER REGISTER =================

    public function showRegister()
    {
        return view('home-interface.register');
    }

    public function registerSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
            'address' => 'required|string',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'address' => $request->address,
        ]);

        return redirect()->route('home')
            ->with('success', 'Registration successful. Please login.');
    }

    // ================= USER LOGIN SUBMIT =================

    public function loginSubmit(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {

            $request->session()->regenerate();

            return redirect()->route('user.dashbord');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Incorrect email or password.');
    }

    // ================= USER DASHBOARD =================

    public function userDashboard()
    {
        $user = Auth::user();

        return view('home-interface.userdashbord', compact('user'));
    }

    // ================= USER PROFILE =================

    public function userProfile()
    {
        return view('home-interface.userprofile');
    }

    // ================= USER LOGOUT =================

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Logged out successfully.');
    }

    // ================= ADMIN LOGIN PAGE =================

    public function showAdminLogin()
    {
        return view('admin.login');
    }

    // ================= ADMIN LOGIN =================

    public function adminLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if ($admin && Hash::check($request->password, $admin->password)) {

            Session::put('admin_id', $admin->id);
            Session::put('admin_name', $admin->name);

            return redirect()->route('admin.dashboard');
        }

        return back()->with('error', 'Invalid Email or Password.');
    }

    // ================= ADMIN DASHBOARD =================

    public function adminDashboard()
{
    if (!Session::has('admin_id')) {
        return redirect('/admin/login');
    }


    $totalBooks = \App\Models\Book::count();
    $totalUsers = \App\Models\User::count();

    $totalBooksIssued = \App\Models\IssuedBook::where('status', 'Issued')->count();
    $booksReturned = \App\Models\IssuedBook::where('status', 'Returned')->count();

    $booksDueSoon = \App\Models\IssuedBook::where('status', 'Issued')
        ->whereDate('due_date', '<=', now()->addDays(3))
        ->count();

    $currentIssuedBooks = \App\Models\IssuedBook::with('book')
        ->where('status', 'Issued')
        ->latest()
        ->take(5)
        ->get();

    $recentBooks = \App\Models\Book::latest()
        ->take(5)
        ->get();

    $newRegistrations = \App\Models\User::whereDate('created_at', today())->count();

    $availableBooks = \App\Models\Book::where('quantity', '>', 0)->count();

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
}
    // ================= ADMIN LOGOUT =================


public function adminLogout(Request $request)
{
    Session::forget('admin_id');
    Session::forget('admin_name');

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('admin.login'); // Admin login page
}

}