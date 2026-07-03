<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    // Fields that are allowed to be mass-assigned (via $request->all() / create())
    protected $fillable = [
        'name',
        'status',
    ];

    /**
     * A category can have many materials.
     * Used to prevent deleting a category that still has materials,
     * and to show materials belonging to a category.
     */
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }
}
