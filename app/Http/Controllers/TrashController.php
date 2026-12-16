<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Blog;
use Illuminate\Support\Facades\DB;

class TrashController extends Controller
{
    // Display deleted users and blogs
    public function index()
    {
        // Get deleted users
        $users = User::onlyTrashed()
            ->latest('deleted_at')
            ->get();

        // Get deleted blogs and their authors
        $blogs = Blog::onlyTrashed()
            ->with(['user', 'category'])
            ->latest('deleted_at')
            ->get();

        return view('trash.index', compact('users', 'blogs'));
    }

    // Restore a deleted user
    public function restoreUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        $user->restore();

        return redirect()
            ->route('trash.index')
            ->with('success', 'User successfully restored!');
    }

    // Restore a deleted blog
    public function restoreBlog($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);

        $blog->restore();

        return redirect()
            ->route('trash.index')
            ->with('success', 'Blog successfully restored!');
    }

    // Permanently delete a blog
    public function forceDeleteBlog($id)
    {
        $blog = Blog::onlyTrashed()->findOrFail($id);

        $blog->forceDelete();

        return redirect()
            ->route('trash.index')
            ->with('success', 'Blog permanently deleted!');
    }

    // Permanently delete a user and their blogs
    public function forceDeleteUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        DB::transaction(function () use ($user) {

            // Get all blogs belonging to this user,
            // including blogs already in Trash
            $blogs = Blog::withTrashed()
                ->where('user_id', $user->id)
                ->get();

            // Permanently delete each blog
            foreach ($blogs as $blog) {
                $blog->forceDelete();
            }

            // Permanently delete the user
            $user->forceDelete();
        });

        return redirect()
            ->route('trash.index')
            ->with('success', 'User and their blogs and comments permanently deleted!');
    }
}
