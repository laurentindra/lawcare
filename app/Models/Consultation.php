<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $guarded = [];
    protected $casts = ['scheduled_at' => 'datetime'];

    public function user() { return $this->belongsTo(User::class); }
    public function legalCase() { return $this->belongsTo(LegalCase::class); }
}