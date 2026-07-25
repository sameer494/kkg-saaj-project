<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scheme extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'slug',
        'description',
        'eligibility',
        'benefits',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
