<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalCase extends Model
{
    protected $guarded = [];
    protected $casts = ['next_deadline' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function notes() { return $this->hasMany(CaseNote::class)->latest(); }
    public function documents() { return $this->hasMany(ClientDocument::class)->latest(); }
    public function appointments() { return $this->hasMany(Appointment::class)->orderBy('scheduled_at'); }
}