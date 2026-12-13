<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserPageController extends Controller
{
    public function showUsers()
    {
        $users = User::withCount('blogs')->get();

        return view('users.users-page', compact('users'));
    }

    public function saveUser(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email
        ]);

        return redirect('/users')->with('success', 'User saved');
    }
}
