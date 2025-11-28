<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\MenuCategory;

class MenuSeeder extends Seeder {
    public function run(): void {
        $breakfast = MenuCategory::where('name', 'Breakfast')->first();
        $lunch = MenuCategory::where('name', 'Lunch')->first();

        $menus = [
            [
                'name' => 'Morning Energy Boost',
                'menu_category_id' => $breakfast->id,
            ],
            [
                'name' => 'Classic Lunch Combo',
                'menu_category_id' => $lunch->id,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::firstOrCreate($menu);
        }
    }
}
