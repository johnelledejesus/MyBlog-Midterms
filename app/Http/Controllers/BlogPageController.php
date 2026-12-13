<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\User;

class BlogPageController extends Controller
{
    public function showBlogs()
    {
        $blogs = Blog::with('user')->latest()->get();

        return view('blogs.all-blogs', compact('blogs'));
    }

    public function showBlogForm()
    {
        $users = User::all();

        return view('blogs.write-blog', compact('users'));
    }

    public function saveBlog(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'title' => 'required',
            'description' => 'required',
            'body' => 'required'
        ]);

        Blog::create([
            'user_id' => $request->user_id,
            'title' => $request->title,
            'description' => $request->description,
            'body' => $request->body
        ]);

        return redirect('/blogs')->with('success', 'Blog published successfully!');
    }
}
