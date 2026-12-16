<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = [
        'blog_id',
        'user_id',
        'body'
    ];

    // A comment belongs to one blog
    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }

    // A comment belongs to one user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
