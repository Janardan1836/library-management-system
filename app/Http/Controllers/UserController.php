<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // View All Users
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    // Edit User Form
    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.users.edit', compact('user'));
    }

    // Update User
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'name'    => $request->name,
            'email'   => $request->email,
            'address' => $request->address,
        ]);

        return redirect('/users')->with(
            'success',
            'User Updated Successfully'
        );
    }

    // Delete User
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect('/users')->with(
            'success',
            'User Deleted Successfully'
        );
    }
}