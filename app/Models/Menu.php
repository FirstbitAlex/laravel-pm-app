<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Menu extends Model
{
    protected $fillable = [
        'name',
        'recipe_id'
    ];

    public function recipe(): BelongsTo {
        return $this->belongsTo(Recipe::class, 'recipe_id');
    }

    // public function category(): BelongsTo {
    //     return $this->belongsTo(Recipe::class, 'recipe_id');
    // }
}
