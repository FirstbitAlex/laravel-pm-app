<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IngredientCategoriesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {

        DB::table('ingredient_categories')->delete();

        DB::table('ingredient_categories')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'Зерновые',
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            1 =>
            array (
                'id' => 2,
                'name' => 'Молочные',
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            2 =>
            array (
                'id' => 3,
                'name' => 'Овощи',
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            3 =>
            array (
                'id' => 4,
                'name' => 'Фрукты',
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            4 =>
            array (
                'id' => 5,
                'name' => 'Специи',
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
        ));


    }
}
