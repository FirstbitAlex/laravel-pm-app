<?php

namespace App\Http\Controllers;

use App\DTO\MenuDTO;
use App\Http\Requests\StoreMenuRequest;
use App\Services\MenuService;

class MenuController extends Controller {
    public function __construct(
        private MenuService $service
    ) {}

    public function index() {
        $menu_list = $this->service->getAllNames();
        return view('menu.index', compact("menu_list"));
    }

    public function store(StoreMenuRequest $request) {
        $validated = $request->validated();

        $dto = new MenuDTO(
            $validated["name"],
            $validated["recipe_id"],
        );

        $this->service->createMenu($dto);

        return redirect()->route('menu.index');
    }
}
