<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = ['key', 'value', 'group', 'label', 'type'];

    /**
     * Get a setting value by key.
     */
    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, string $value): void
    {
        static::updateOrCreate(['key' => $key], ['value' => $value]);
    }

    /**
     * Get all settings grouped by their group.
     */
    public static function getGrouped(): array
    {
        return static::all()->groupBy('group')->map(function ($items) {
            return $items->keyBy('key');
        })->toArray();
    }

    /**
     * Get all settings as key => value flat array.
     */
    public static function getAllFlat(): array
    {
        return static::pluck('value', 'key')->toArray();
    }
}
