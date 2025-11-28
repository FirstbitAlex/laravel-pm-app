<?php

namespace App\Services;

use App\Repositories\RecipeRepository;
use App\DTO\RecipeDTO;
use App\Models\Recipe;

class RecipeService {
    public function __construct(private RecipeRepository $recipeRepo) {
    }

    public function getAllNames(): array {
        return $this->recipeRepo->allNames();
    }

    public function createRecipe(RecipeDTO $dto): Recipe {
        if (empty($dto->name)) {
            throw new \Exception('Название рецепта обязательно');
        }

        return $this->recipeRepo->create([
            'name' => $dto->name,
            'recipe_category_id' => $dto->categoryId,
        ]);
    }
}
