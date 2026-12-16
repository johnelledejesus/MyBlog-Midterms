<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'status_id'
    ];

    // One user can have many blogs
    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }

    // One user belongs to one status
    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    // One user can write many comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }
}
