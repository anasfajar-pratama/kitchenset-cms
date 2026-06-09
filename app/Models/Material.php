<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    protected $fillable = ['name','price_per_m2','image','description','is_active','sort_order'];

    protected $casts = [
        'price_per_m2' => 'decimal:2',
        'is_active'    => 'boolean',
    ];

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }
}
