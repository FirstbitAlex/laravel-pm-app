<?php

namespace App\Services;

use App\DTO\IngredientDTO;
use App\Models\Ingredient;
use App\Repositories\IngredientRepository;

class IngredientrService {
    public function __construct(private IngredientRepository $ingredientRepo) {
    }

    public function getAllNames() {
        $this->ingredientRepo->allNames();
    }

    public function createIngredient(IngredientDTO $dto): Ingredient {
        if (empty($dto->name) || empty($dto->categoryId)) {
            throw new \Exception('Название ингредиента обязательно');
        }

        return $this->ingredientRepo->create([
            'name'  => $dto->name,
            'price' => $dto->price,
            'unit'  => $dto->unit,
            'ingredient_category_id' => $dto->categoryId,
        ]);
    }
}
