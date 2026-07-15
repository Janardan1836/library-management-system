<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Show login page: home.blade.php
    public function showLogin()
    {
        return view('home-interface.home');
    }

    // Show register page: register.blade.php
    public function showRegister()
    {
        return view('home-interface.register');
    }

    // Save registration data in users table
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

    // Check login email and password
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

    // Show dashboard: userdashbord.blade.php
    // public function userDashboard()
    // {
    //     return view('home-interface.userdashbord');
    // }
    // Show dashboard
public function userDashboard()
{
    $user = Auth::user();

    return view('home-interface.userdashbord', compact('user'));
}

    // Logout user
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'Logged out successfully.');
    }
    public function userProfile()
{
    return view('home-interface.userprofile');
}
}
