<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class IngredientsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {

        DB ::table('ingredients')->delete();

        DB::table('ingredients')->insert(array (
            0 =>
            array (
                'id' => 1,
                'name' => 'Мука',
                'price' => '20.00',
                'unit' => 'кг',
                'ingredient_category_id' => 1,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            1 =>
            array (
                'id' => 2,
                'name' => 'Рис',
                'price' => '50.00',
                'unit' => 'кг',
                'ingredient_category_id' => 1,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            2 =>
            array (
                'id' => 3,
                'name' => 'Овсянка',
                'price' => '45.00',
                'unit' => 'кг',
                'ingredient_category_id' => 1,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            3 =>
            array (
                'id' => 4,
                'name' => 'Молоко',
                'price' => '30.00',
                'unit' => 'л',
                'ingredient_category_id' => 2,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            4 =>
            array (
                'id' => 5,
                'name' => 'Сыр',
                'price' => '200.00',
                'unit' => 'кг',
                'ingredient_category_id' => 2,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            5 =>
            array (
                'id' => 6,
                'name' => 'Йогурт',
                'price' => '60.00',
                'unit' => 'л',
                'ingredient_category_id' => 2,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            6 =>
            array (
                'id' => 7,
                'name' => 'Помидор',
                'price' => '15.00',
                'unit' => 'кг',
                'ingredient_category_id' => 3,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            7 =>
            array (
                'id' => 8,
                'name' => 'Огурец',
                'price' => '12.00',
                'unit' => 'кг',
                'ingredient_category_id' => 3,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            8 =>
            array (
                'id' => 9,
                'name' => 'Морковь',
                'price' => '10.00',
                'unit' => 'кг',
                'ingredient_category_id' => 3,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            9 =>
            array (
                'id' => 10,
                'name' => 'Яблоко',
                'price' => '25.00',
                'unit' => 'кг',
                'ingredient_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            10 =>
            array (
                'id' => 11,
                'name' => 'Банан',
                'price' => '40.00',
                'unit' => 'кг',
                'ingredient_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            11 =>
            array (
                'id' => 12,
                'name' => 'Апельсин',
                'price' => '35.00',
                'unit' => 'кг',
                'ingredient_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            12 =>
            array (
                'id' => 13,
                'name' => 'Соль',
                'price' => '5.00',
                'unit' => 'кг',
                'ingredient_category_id' => 5,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            13 =>
            array (
                'id' => 14,
                'name' => 'Перец',
                'price' => '50.00',
                'unit' => 'кг',
                'ingredient_category_id' => 5,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            14 =>
            array (
                'id' => 15,
                'name' => 'Паприка',
                'price' => '70.00',
                'unit' => 'кг',
                'ingredient_category_id' => 5,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            15 =>
            array (
                'id' => 16,
                'name' => 'Гречка',
                'price' => '55.00',
                'unit' => 'кг',
                'ingredient_category_id' => 1,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            16 =>
            array (
                'id' => 17,
                'name' => 'Кукуруза',
                'price' => '45.00',
                'unit' => 'кг',
                'ingredient_category_id' => 1,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            17 =>
            array (
                'id' => 18,
                'name' => 'Творог',
                'price' => '150.00',
                'unit' => 'кг',
                'ingredient_category_id' => 2,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            18 =>
            array (
                'id' => 19,
                'name' => 'Сметана',
                'price' => '70.00',
                'unit' => 'л',
                'ingredient_category_id' => 2,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            19 =>
            array (
                'id' => 20,
                'name' => 'Кабачок',
                'price' => '20.00',
                'unit' => 'кг',
                'ingredient_category_id' => 3,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            20 =>
            array (
                'id' => 21,
                'name' => 'Баклажан',
                'price' => '25.00',
                'unit' => 'кг',
                'ingredient_category_id' => 3,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            21 =>
            array (
                'id' => 22,
                'name' => 'Груша',
                'price' => '30.00',
                'unit' => 'кг',
                'ingredient_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            22 =>
            array (
                'id' => 23,
                'name' => 'Виноград',
                'price' => '50.00',
                'unit' => 'кг',
                'ingredient_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            23 =>
            array (
                'id' => 24,
                'name' => 'Корица',
                'price' => '100.00',
                'unit' => 'кг',
                'ingredient_category_id' => 5,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            24 =>
            array (
                'id' => 25,
                'name' => 'Имбирь',
                'price' => '90.00',
                'unit' => 'кг',
                'ingredient_category_id' => 5,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            25 =>
            array (
                'id' => 26,
                'name' => 'Семена льна',
                'price' => '120.00',
                'unit' => 'кг',
                'ingredient_category_id' => 5,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            26 =>
            array (
                'id' => 27,
                'name' => 'Пшено',
                'price' => '40.00',
                'unit' => 'кг',
                'ingredient_category_id' => 1,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            27 =>
            array (
                'id' => 28,
                'name' => 'Йогурт натуральный',
                'price' => '60.00',
                'unit' => 'л',
                'ingredient_category_id' => 2,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            28 =>
            array (
                'id' => 29,
                'name' => 'Капуста',
                'price' => '15.00',
                'unit' => 'кг',
                'ingredient_category_id' => 3,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            29 =>
            array (
                'id' => 30,
                'name' => 'Персик',
                'price' => '45.00',
                'unit' => 'кг',
                'ingredient_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            30 =>
            array (
                'id' => 31,
                'name' => 'Слива',
                'price' => '50.00',
                'unit' => 'кг',
                'ingredient_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            31 =>
            array (
                'id' => 32,
                'name' => 'Базилик',
                'price' => '60.00',
                'unit' => 'кг',
                'ingredient_category_id' => 5,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            32 =>
            array (
                'id' => 33,
                'name' => 'Ржаная мука',
                'price' => '25.00',
                'unit' => 'кг',
                'ingredient_category_id' => 1,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            33 =>
            array (
                'id' => 34,
                'name' => 'Сливки',
                'price' => '100.00',
                'unit' => 'л',
                'ingredient_category_id' => 2,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            34 =>
            array (
                'id' => 35,
                'name' => 'Лук',
                'price' => '10.00',
                'unit' => 'кг',
                'ingredient_category_id' => 3,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            35 =>
            array (
                'id' => 36,
                'name' => 'Чеснок',
                'price' => '15.00',
                'unit' => 'кг',
                'ingredient_category_id' => 3,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            36 =>
            array (
                'id' => 37,
                'name' => 'Лимон',
                'price' => '35.00',
                'unit' => 'кг',
                'ingredient_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            37 =>
            array (
                'id' => 38,
                'name' => 'Мята',
                'price' => '70.00',
                'unit' => 'кг',
                'ingredient_category_id' => 5,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            38 =>
            array (
                'id' => 39,
                'name' => 'Куриное филе',
                'price' => '200.00',
                'unit' => 'кг',
                'ingredient_category_id' => 1,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            39 =>
            array (
                'id' => 40,
                'name' => 'Сливочное масло',
                'price' => '250.00',
                'unit' => 'кг',
                'ingredient_category_id' => 2,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            40 =>
            array (
                'id' => 41,
                'name' => 'Болгарский перец',
                'price' => '25.00',
                'unit' => 'кг',
                'ingredient_category_id' => 3,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            41 =>
            array (
                'id' => 42,
                'name' => 'Черника',
                'price' => '60.00',
                'unit' => 'кг',
                'ingredient_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            42 =>
            array (
                'id' => 43,
                'name' => 'Куркума',
                'price' => '90.00',
                'unit' => 'кг',
                'ingredient_category_id' => 5,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            43 =>
            array (
                'id' => 44,
                'name' => 'Горох',
                'price' => '45.00',
                'unit' => 'кг',
                'ingredient_category_id' => 1,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            44 =>
            array (
                'id' => 45,
                'name' => 'Молочный шоколад',
                'price' => '150.00',
                'unit' => 'кг',
                'ingredient_category_id' => 2,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            45 =>
            array (
                'id' => 46,
                'name' => 'Редис',
                'price' => '20.00',
                'unit' => 'кг',
                'ingredient_category_id' => 3,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            46 =>
            array (
                'id' => 47,
                'name' => 'Малина',
                'price' => '70.00',
                'unit' => 'кг',
                'ingredient_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            47 =>
            array (
                'id' => 48,
                'name' => 'Тимьян',
                'price' => '60.00',
                'unit' => 'кг',
                'ingredient_category_id' => 5,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            48 =>
            array (
                'id' => 49,
                'name' => 'Фасоль',
                'price' => '50.00',
                'unit' => 'кг',
                'ingredient_category_id' => 1,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
            49 =>
            array (
                'id' => 50,
                'name' => 'Киви',
                'price' => '80.00',
                'unit' => 'кг',
                'ingredient_category_id' => 4,
                'created_at' => '2025-09-14 15:59:42',
                'updated_at' => '2025-09-14 15:59:42',
            ),
        ));


    }
}
