<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LegalRegulation extends Model
{
    protected $table = 'legal_regulations';

    protected $fillable = [
        'regulation_number',
        'year',
        'category',
        'title',
        'status',
        'issuing_institution',
        'summary',
    ];
}