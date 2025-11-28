<?php

namespace App\Repositories;

use App\Models\Ingredient;

class IngredientRepository {
    public function allNames(): array {
        return Ingredient::pluck('name')->toArray();
    }

    public function create(array $data): Ingredient {
        return Ingredient::create($data);
    }
}
