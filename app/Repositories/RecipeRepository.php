<?php

namespace App\Repositories;

use App\Models\Recipe;

class RecipeRepository {
    public function allNames(): array {
        return Recipe::pluck('name')->toArray();
    }

    public function create(array $data): Recipe {
        return Recipe::create($data);
    }
}
