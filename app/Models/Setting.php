<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'company_name','tagline','logo','favicon','address','phone',
        'whatsapp','email','google_maps','facebook','instagram',
        'youtube','tiktok','meta_description',
    ];

    public static function get(string $key, $default = null)
    {
        $setting = static::first();
        return $setting ? ($setting->$key ?? $default) : $default;
    }
}
