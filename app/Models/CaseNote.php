<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseNote extends Model
{
    protected $guarded = [];

    public function legalCase() { return $this->belongsTo(LegalCase::class); }
    public function user() { return $this->belongsTo(User::class); }
}