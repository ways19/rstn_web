<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiPutriSurvey extends Model
{
    protected $table = 'si_putri_surveys';

    protected $fillable = [
        'name',
        'unit',
        'rating',
        'ease_of_access',
        'completeness',
        'speed',
        'clarity',
        'feedback',
        'ip_address',
    ];

    protected $casts = [
        'rating' => 'integer',
        'ease_of_access' => 'integer',
        'completeness' => 'integer',
        'speed' => 'integer',
        'clarity' => 'integer',
    ];
}
