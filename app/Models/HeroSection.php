<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    protected $fillable = [
        'title','subtitle','background_image','cta_text','cta_url','is_active','sort_order',
    ];

    protected $casts = ['is_active' => 'boolean'];
}
