<?php

namespace App\Repositories;

use App\Models\Menu;

class MenuRepository {
    public function allNames(): array {
        return Menu::pluck("name")->toArray();
    }

    public function create(array $data): Menu {
        return Menu::create($data);
    }
}
