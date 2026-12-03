<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = ['author_name', 'author_role', 'quote', 'rating', 'avatar_bg', 'is_featured'];

    public function getInitialsAttribute(): string
    {
        $words = array_values(array_filter(explode(' ', trim($this->author_name))));
        return strtoupper(
            substr($words[0] ?? 'U', 0, 1) .
            substr($words[1] ?? '', 0, 1)
        );
    }
}