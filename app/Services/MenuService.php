<?php

namespace App\Services;

use App\DTO\MenuDTO;
use App\Models\Menu;
use App\Repositories\MenuRepository;

class MenuService {
    public function __construct(
        private MenuRepository $menuRepo
    ) {
    }

    public function getAllNames(): array {
        return $this->menuRepo->allNames();
    }

    public function createMenu(MenuDTO $dto) : Menu {
        return $this->menuRepo->create([
            'name' => $dto->name,
            'recipe_id' => $dto->recipeId,
        ]);
    }
}
