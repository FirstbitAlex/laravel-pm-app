<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RecipeTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('recipes')->delete();

        \DB::table('recipes')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'Батон',
                'recipe_category_id' => 1,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            1 =>
            array (
                'id' => 2,
                'name' => 'Хлеб с отрубями',
                'recipe_category_id' => 1,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            2 =>
            array (
                'id' => 3,
                'name' => 'Салат Оливье',
                'recipe_category_id' => 2,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            3 =>
            array (
                'id' => 4,
                'name' => 'Греческий салат',
                'recipe_category_id' => 2,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            4 =>
            array (
                'id' => 5,
                'name' => 'Морковный смузи',
                'recipe_category_id' => 3,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            5 =>
            array (
                'id' => 6,
                'name' => 'Фруктовый смузи',
                'recipe_category_id' => 3,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            6 =>
            array (
                'id' => 7,
                'name' => 'Яблочный пирог',
                'recipe_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            7 =>
            array (
                'id' => 8,
                'name' => 'Шоколадный торт',
                'recipe_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            8 =>
            array (
                'id' => 9,
                'name' => 'Банановый десерт',
                'recipe_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            9 =>
            array (
                'id' => 10,
                'name' => 'Клубничный десерт',
                'recipe_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            10 =>
            array (
                'id' => 11,
                'name' => 'Первый тестовый',
                'recipe_category_id' => 1,
                'created_at' => '2025-09-18 11:19:18',
                'updated_at' => '2025-09-18 11:19:18',
            ),
            11 =>
            array (
                'id' => 12,
                'name' => 'Что попало',
                'recipe_category_id' => 1,
                'created_at' => '2025-09-18 11:20:10',
                'updated_at' => '2025-09-18 11:20:10',
            ),
        ));


    }
}
