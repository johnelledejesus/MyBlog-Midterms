<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Status;

class UserPageController extends Controller
{
    // Display users, search, and filter
    public function showUsers(Request $request)
    {
        $users = User::with('status')
            ->withCount('blogs');

        // Search by name or email
        if ($request->filled('q')) {
            $search = $request->q;

            $users->where(function ($query) use ($search) {
                $query->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // Filter by status
        if ($request->filled('status_id')) {
            $users->where('status_id', $request->status_id);
        }

        // Display 10 users per page
        $users = $users->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        $statuses = Status::all();

        return view('users.users-page', compact('users', 'statuses'));
    }

    // Display Add User form
    public function create()
    {
        $statuses = Status::all();

        return view('users.user-form', compact('statuses'));
    }

    // Save new user
    public function saveUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'status_id' => 'nullable|exists:statuses,id'
        ]);

        User::create($validated);

        return redirect()->route('users.index')
            ->with('success', 'User successfully added!');
    }

    // Display Edit User form
    public function edit($id)
    {
        $user = User::findOrFail($id);

        $statuses = Status::all();

        return view('users.user-form', compact('user', 'statuses'));
    }

    // Update existing user
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'status_id' => 'nullable|exists:statuses,id'
        ]);

        $user->update($validated);

        return redirect()->route('users.index')
            ->with('success', 'User successfully updated!');
    }

    // Move a user to Trash
    public function deleteUser($id)
    {
    $user = User::findOrFail($id);

    $user->delete();

    return redirect()
        ->route('users.index')
        ->with('success', 'User moved to Trash successfully!');
    }

}
