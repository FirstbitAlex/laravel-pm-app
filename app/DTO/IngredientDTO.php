<?php

namespace App\DTO;

class IngredientDTO {
    public function __construct(
        public string $name,
        public string $price,
        public string $unit,
        public int $categoryId
    ) {
    }
}
