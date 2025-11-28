<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function home() {

        // $recipe = DB::select('select * from recipes where id = :id', ['id' => 3])[0];
        // $recipe = collect(DB::select('SELECT * FROM recipes WHERE id = :id', ['id' => 3]))->first();

        // dd($recipe);
        // $cat = Recipe::find($recipe->id)->category;

        // $recipe = Recipe::find(3)->toArray();
        // // $cat = $recipe->category->only(['id', 'name']);

        // // $cat = $recipe->category->select('id', 'name')->first()->toArray();
        // $cat = $recipe->category->toArray();

        $recipe = Recipe::find(3);
        $category = $recipe->category;

        return view('home', ["recipe" => $recipe, "cat" => $category ]);
    }
}
