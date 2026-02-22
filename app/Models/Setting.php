<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'key',
        'value_id',
        'value_en',
        'type',
        'group',
    ];

    /**
     * Get setting value based on current locale
     */
    public static function get($key, $default = null)
    {
        $setting = static::where('key', $key)->first();

        if (!$setting) {
            return $default;
        }

        $locale = app()->getLocale();
        $valueField = 'value_' . $locale;

        return $setting->$valueField ?? $setting->value_id ?? $default;
    }

    /**
     * Set setting value
     */
    public static function set($key, $valueId, $valueEn = null, $type = 'text', $group = 'general')
    {
        return static::updateOrCreate(
            ['key' => $key],
            [
                'value_id' => $valueId,
                'value_en' => $valueEn ?? $valueId,
                'type' => $type,
                'group' => $group,
            ]
        );
    }
}
