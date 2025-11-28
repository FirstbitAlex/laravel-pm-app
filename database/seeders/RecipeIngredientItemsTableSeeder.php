<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RecipeIngredientItemsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('recipe_ingredient_items')->delete();

        \DB::table('recipe_ingredient_items')->insert(array (
            0 =>
            array (
                'id' => 1,
                'recipe_id' => 1,
                'ingredient_id' => 1,
                'qty' => 3,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            1 =>
            array (
                'id' => 2,
                'recipe_id' => 1,
                'ingredient_id' => 4,
                'qty' => 2,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            2 =>
            array (
                'id' => 3,
                'recipe_id' => 1,
                'ingredient_id' => 13,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            3 =>
            array (
                'id' => 4,
                'recipe_id' => 1,
                'ingredient_id' => 14,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            4 =>
            array (
                'id' => 5,
                'recipe_id' => 1,
                'ingredient_id' => 16,
                'qty' => 2,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            5 =>
            array (
                'id' => 6,
                'recipe_id' => 2,
                'ingredient_id' => 1,
                'qty' => 3,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            6 =>
            array (
                'id' => 7,
                'recipe_id' => 2,
                'ingredient_id' => 16,
                'qty' => 2,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            7 =>
            array (
                'id' => 8,
                'recipe_id' => 2,
                'ingredient_id' => 17,
                'qty' => 2,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            8 =>
            array (
                'id' => 9,
                'recipe_id' => 2,
                'ingredient_id' => 13,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            9 =>
            array (
                'id' => 10,
                'recipe_id' => 2,
                'ingredient_id' => 15,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            10 =>
            array (
                'id' => 11,
                'recipe_id' => 3,
                'ingredient_id' => 7,
                'qty' => 2,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            11 =>
            array (
                'id' => 12,
                'recipe_id' => 3,
                'ingredient_id' => 8,
                'qty' => 2,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            12 =>
            array (
                'id' => 13,
                'recipe_id' => 3,
                'ingredient_id' => 9,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            13 =>
            array (
                'id' => 14,
                'recipe_id' => 3,
                'ingredient_id' => 4,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            14 =>
            array (
                'id' => 15,
                'recipe_id' => 3,
                'ingredient_id' => 18,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            15 =>
            array (
                'id' => 16,
                'recipe_id' => 4,
                'ingredient_id' => 7,
                'qty' => 2,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            16 =>
            array (
                'id' => 17,
                'recipe_id' => 4,
                'ingredient_id' => 8,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            17 =>
            array (
                'id' => 18,
                'recipe_id' => 4,
                'ingredient_id' => 41,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            18 =>
            array (
                'id' => 19,
                'recipe_id' => 4,
                'ingredient_id' => 32,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            19 =>
            array (
                'id' => 20,
                'recipe_id' => 4,
                'ingredient_id' => 14,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            20 =>
            array (
                'id' => 21,
                'recipe_id' => 5,
                'ingredient_id' => 9,
                'qty' => 3,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            21 =>
            array (
                'id' => 22,
                'recipe_id' => 5,
                'ingredient_id' => 4,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            22 =>
            array (
                'id' => 23,
                'recipe_id' => 5,
                'ingredient_id' => 29,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            23 =>
            array (
                'id' => 24,
                'recipe_id' => 5,
                'ingredient_id' => 38,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            24 =>
            array (
                'id' => 25,
                'recipe_id' => 6,
                'ingredient_id' => 10,
                'qty' => 2,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            25 =>
            array (
                'id' => 26,
                'recipe_id' => 6,
                'ingredient_id' => 11,
                'qty' => 2,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            26 =>
            array (
                'id' => 27,
                'recipe_id' => 6,
                'ingredient_id' => 12,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            27 =>
            array (
                'id' => 28,
                'recipe_id' => 6,
                'ingredient_id' => 30,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            28 =>
            array (
                'id' => 29,
                'recipe_id' => 6,
                'ingredient_id' => 31,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            29 =>
            array (
                'id' => 30,
                'recipe_id' => 7,
                'ingredient_id' => 1,
                'qty' => 2,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            30 =>
            array (
                'id' => 31,
                'recipe_id' => 7,
                'ingredient_id' => 4,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            31 =>
            array (
                'id' => 32,
                'recipe_id' => 7,
                'ingredient_id' => 10,
                'qty' => 3,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            32 =>
            array (
                'id' => 33,
                'recipe_id' => 7,
                'ingredient_id' => 24,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            33 =>
            array (
                'id' => 34,
                'recipe_id' => 7,
                'ingredient_id' => 13,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            34 =>
            array (
                'id' => 35,
                'recipe_id' => 8,
                'ingredient_id' => 1,
                'qty' => 3,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            35 =>
            array (
                'id' => 36,
                'recipe_id' => 8,
                'ingredient_id' => 45,
                'qty' => 2,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            36 =>
            array (
                'id' => 37,
                'recipe_id' => 8,
                'ingredient_id' => 40,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            37 =>
            array (
                'id' => 38,
                'recipe_id' => 8,
                'ingredient_id' => 4,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            38 =>
            array (
                'id' => 39,
                'recipe_id' => 8,
                'ingredient_id' => 13,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            39 =>
            array (
                'id' => 40,
                'recipe_id' => 9,
                'ingredient_id' => 11,
                'qty' => 3,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            40 =>
            array (
                'id' => 41,
                'recipe_id' => 9,
                'ingredient_id' => 40,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            41 =>
            array (
                'id' => 42,
                'recipe_id' => 9,
                'ingredient_id' => 24,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            42 =>
            array (
                'id' => 43,
                'recipe_id' => 9,
                'ingredient_id' => 10,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            43 =>
            array (
                'id' => 44,
                'recipe_id' => 9,
                'ingredient_id' => 4,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            44 =>
            array (
                'id' => 45,
                'recipe_id' => 10,
                'ingredient_id' => 47,
                'qty' => 2,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            45 =>
            array (
                'id' => 46,
                'recipe_id' => 10,
                'ingredient_id' => 40,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            46 =>
            array (
                'id' => 47,
                'recipe_id' => 10,
                'ingredient_id' => 45,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            47 =>
            array (
                'id' => 48,
                'recipe_id' => 10,
                'ingredient_id' => 10,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            48 =>
            array (
                'id' => 49,
                'recipe_id' => 10,
                'ingredient_id' => 24,
                'qty' => 1,
                'created_at' => '2025-09-14 16:00:16',
                'updated_at' => '2025-09-14 16:00:16',
            ),
            49 =>
            array (
                'id' => 50,
                'recipe_id' => 11,
                'ingredient_id' => 1,
                'qty' => 2,
                'created_at' => '2025-09-18 11:19:18',
                'updated_at' => '2025-09-18 11:19:18',
            ),
            50 =>
            array (
                'id' => 51,
                'recipe_id' => 12,
                'ingredient_id' => 23,
                'qty' => 2,
                'created_at' => '2025-09-18 11:20:10',
                'updated_at' => '2025-09-18 11:20:10',
            ),
            51 =>
            array (
                'id' => 52,
                'recipe_id' => 12,
                'ingredient_id' => 2,
                'qty' => 4,
                'created_at' => '2025-09-18 11:20:10',
                'updated_at' => '2025-09-18 11:20:10',
            ),
            52 =>
            array (
                'id' => 53,
                'recipe_id' => 12,
                'ingredient_id' => 19,
                'qty' => 2,
                'created_at' => '2025-09-18 11:20:10',
                'updated_at' => '2025-09-18 11:20:10',
            ),
        ));


    }
}
