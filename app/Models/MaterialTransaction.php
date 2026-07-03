<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'material_id',
        'transaction_date',
        'quantity',
    ];

    protected $casts = [
        'transaction_date' => 'date',
        'quantity' => 'decimal:2',
    ];

    /**
     * Each transaction (inward/outward entry) belongs to one material.
     */
    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
