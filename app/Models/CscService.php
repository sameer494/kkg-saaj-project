<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CscService extends Model
{
    use HasFactory;

    protected $table = 'csc_services';

    protected $fillable = [
        'category',
        'title',
        'icon',
        'description',
        'items',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
