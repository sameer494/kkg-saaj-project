<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class CropCalendar extends Model
{
    protected $table = 'crop_calendar';

    protected $fillable = [
        'month', 'crop_name', 'activity', 'advisory', 'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'month' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('month')->orderBy('sort_order');
    }

    public function getMonthNameAttribute(): string
    {
        $months = [
            1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
            5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
            9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December',
        ];
        return $months[$this->month] ?? '';
    }
}
