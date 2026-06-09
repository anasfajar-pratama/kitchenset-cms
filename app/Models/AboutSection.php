<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutSection extends Model
{
    protected $fillable = [
        'title','description','image','vision','mission','is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];
}
