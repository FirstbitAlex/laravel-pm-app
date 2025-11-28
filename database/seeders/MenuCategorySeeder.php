<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuCategory;

class MenuCategorySeeder extends Seeder {
    public function run(): void {
        $categories = [
            'Breakfast',
            'Lunch',
            'Dinner',
            'Dessert',
            'Vegan',
        ];

        foreach ($categories as $name) {
            MenuCategory::firstOrCreate(['name' => $name]);
        }
    }
}
