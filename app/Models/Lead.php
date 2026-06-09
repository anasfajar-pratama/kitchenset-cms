<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    protected $fillable = [
        'name','phone','length_cm','width_cm','material_id','design_id',
        'estimated_price','material_name','design_name','status','notes',
    ];

    protected $casts = [
        'length_cm'       => 'decimal:2',
        'width_cm'        => 'decimal:2',
        'estimated_price' => 'decimal:2',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function design(): BelongsTo
    {
        return $this->belongsTo(Design::class);
    }
}
