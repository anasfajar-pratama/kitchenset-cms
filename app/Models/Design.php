<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Design extends Model
{
    protected $fillable = ['name','image','markup_percentage','description','is_active','sort_order'];

    protected $casts = [
        'markup_percentage' => 'decimal:2',
        'is_active'         => 'boolean',
    ];

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }
}
