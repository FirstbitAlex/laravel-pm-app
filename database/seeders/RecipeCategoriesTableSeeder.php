<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RecipeCategoriesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {

        \DB::table('recipe_categories')->delete();

        \DB::table('recipe_categories')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'Выпечка',
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            1 =>
            array (
                'id' => 2,
                'name' => 'Салаты',
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            2 =>
            array (
                'id' => 3,
                'name' => 'Напитки',
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            3 =>
            array (
                'id' => 4,
                'name' => 'Десерты',
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
        ));


    }
}
