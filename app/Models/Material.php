<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Material extends Model
{
    use HasFactory, SoftDeletes; // SoftDeletes enables Step 3 point 6 (soft delete)

    protected $fillable = [
        'category_id',
        'name',
        'opening_balance',
    ];

    // Cast opening_balance to a decimal with 2 digits so it always behaves as a float with 2 decimals
    protected $casts = [
        'opening_balance' => 'decimal:2',
    ];

    /**
     * Each material belongs to one category.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * A material can have many inward/outward transactions.
     */
    public function transactions(): HasMany
    {
        return $this->hasMany(MaterialTransaction::class);
    }

    /**
     * Calculates the running/current balance of this material:
     * current balance = opening balance + sum of all inward/outward quantities.
     * (Outward entries are stored as negative numbers, so a simple SUM works.)
     */
    public function getCurrentBalanceAttribute(): float
    {
        $totalMovement = $this->transactions()->sum('quantity');
        return round((float) $this->opening_balance + (float) $totalMovement, 2);
    }
}
