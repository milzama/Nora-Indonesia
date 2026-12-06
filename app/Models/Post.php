<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['title', 'slug', 'content', 'image_url', 'is_published', 'published_at'];
    
    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];
}
