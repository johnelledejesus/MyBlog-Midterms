<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Blog;
use App\Models\User;
use App\Models\Category;
use App\Models\Tag;
use App\Models\Comment;
use HTMLPurifier;
use HTMLPurifier_Config;

class BlogPageController extends Controller
{
    // Clean blog content using HTML Purifier
    private function cleanBlogBody($body)
    {
        $config = HTMLPurifier_Config::createDefault();

        // Load allowed HTML settings
        $settings = config('purifier.settings.default', []);

        foreach ($settings as $key => $value) {
            $config->set($key, $value);
        }

        // Set the cache folder
        $cachePath = storage_path('app/purifier');

        if (!is_dir($cachePath)) {
            mkdir($cachePath, 0755, true);
        }

        $config->set('Cache.SerializerPath', $cachePath);

        $purifier = new HTMLPurifier($config);

        return $purifier->purify($body);
    }

    // Display all blogs or filter by tag
    public function showBlogs(Request $request)
    {
        $blogs = Blog::with(['user', 'category', 'tags'])
            ->when($request->tag, function ($query, $tagId) {
                $query->whereHas('tags', function ($tagQuery) use ($tagId) {
                    $tagQuery->where('tags.id', $tagId);
                });
            })
            ->latest()
            ->get();

        $selectedTag = null;

        if ($request->tag) {
            $selectedTag = Tag::find($request->tag);
        }

        return view('blogs.all-blogs', compact('blogs', 'selectedTag'));
    }

    // Display an individual blog with its details and comments
    public function showBlogDetails(Blog $blog)
    {
        $blog->load([
            'user',
            'category',
            'tags',
            'comments.user'
        ]);

        // Clean content before displaying it
        $blog->body = $this->cleanBlogBody($blog->body);

        $users = User::all();

        return view('blogs.blog-details', compact('blog', 'users'));
    }

    // Save a comment on a blog
    public function saveComment(Request $request, Blog $blog)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'body' => 'required|string|max:1000'
        ]);

        Comment::create([
            'blog_id' => $blog->id,
            'user_id' => $request->user_id,
            'body' => $request->body
        ]);

        return redirect()
            ->route('blogs.show', $blog->id)
            ->with('success', 'Comment posted successfully!');
    }

    // Delete a comment
    public function deleteComment(Comment $comment)
    {
        $blogId = $comment->blog_id;

        $comment->delete();

        return redirect()
            ->route('blogs.show', $blogId)
            ->with('success', 'Comment deleted successfully!');
    }

    // Display the form for creating a blog
    public function showBlogForm()
    {
        $users = User::all();
        $categories = Category::all();
        $tags = Tag::all();

        return view('blogs.write-blog', compact(
            'users',
            'categories',
            'tags'
        ));
    }

    // Save a new blog
    public function saveBlog(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'body' => 'required|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id'
        ]);

        $cleanBody = $this->cleanBlogBody($request->body);

        $blog = Blog::create([
            'user_id' => $request->user_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'body' => $cleanBody
        ]);

        $blog->tags()->sync($request->tags ?? []);

        return redirect('/blogs')
            ->with('success', 'Blog published successfully!');
    }

    // Display the form for editing a blog
    public function editBlog(Blog $blog)
    {
        $users = User::all();
        $categories = Category::all();
        $tags = Tag::all();

        $selectedTags = $blog->tags->pluck('id')->toArray();

        return view('blogs.edit-blog', compact(
            'blog',
            'users',
            'categories',
            'tags',
            'selectedTags'
        ));
    }

    // Update an existing blog
    public function updateBlog(Request $request, Blog $blog)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'body' => 'required|string',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id'
        ]);

        $cleanBody = $this->cleanBlogBody($request->body);

        $blog->update([
            'user_id' => $request->user_id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'body' => $cleanBody
        ]);

        $blog->tags()->sync($request->tags ?? []);

        return redirect('/blogs')
            ->with('success', 'Blog updated successfully!');
    }

    // Move a blog to Trash
    public function deleteBlog(Blog $blog)
    {
        $blog->delete();

        return redirect()
            ->route('blogs.index')
            ->with('success', 'Blog moved to Trash successfully!');
    }
}
