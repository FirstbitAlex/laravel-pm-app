<?php

namespace App\DTO;

class MenuDTO {
    public function __construct(
        public string $name,
        public int $recipeId,
    ) {
    }
}
