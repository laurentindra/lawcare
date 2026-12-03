<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalGuide extends Model
{
    protected $fillable = [
        'category', 'title', 'slug', 'read_time_minutes',
        'steps_count', 'gradient', 'content',
    ];
}