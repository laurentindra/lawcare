<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LawyerProfile extends Model
{
    protected $fillable = [
        'user_id', 'specialty', 'experience_years', 'fee',
        'rating', 'next_available', 'avatar', 'bar_number',
        'is_verified', 'bio',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'rating' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getInitialsAttribute(): string
    {
        $cleanName = explode(',', $this->user->name)[0];
        $words = array_values(array_filter(explode(' ', trim($cleanName))));
        return strtoupper(
            substr($words[0] ?? 'L', 0, 1) .
            substr($words[1] ?? '', 0, 1)
        );
    }
}