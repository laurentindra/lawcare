<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalNews extends Model
{
    protected $fillable = ['category', 'title', 'slug', 'excerpt', 'content', 'published_at'];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}