<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ingredient extends Model {
    protected $fillable = [
        'name',
        'price',
        'unit',
        'ingredient_category_id',
    ];

    public function category(): BelongsTo {
        return $this->belongsTo(IngredientCategory::class, 'ingredient_category_id');
    }
}
