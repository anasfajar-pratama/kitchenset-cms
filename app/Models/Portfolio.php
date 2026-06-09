<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    protected $fillable = [
        'name','slug','category','thumbnail','description','location','completed_at','is_published','sort_order',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'completed_at' => 'date',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($portfolio) {
            if (empty($portfolio->slug)) {
                $portfolio->slug = Str::slug($portfolio->name);
            }
        });
    }

    public function images(): HasMany
    {
        return $this->hasMany(PortfolioImage::class)->orderBy('sort_order');
    }
}
