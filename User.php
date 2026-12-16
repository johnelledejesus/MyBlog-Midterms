<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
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
}
