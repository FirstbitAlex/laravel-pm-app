<?php

namespace App\Http\Controllers;

use App\DTO\RecipeDTO;
use App\Http\Requests\StoreRecipeRequest;
use App\Models\Recipe;
use App\Models\RecipeCategory;
use App\Services\RecipeService;

class RecipeController extends Controller {
    public function __construct(private RecipeService $service) {
    }

    public function index() {

        // $recipe = new Recipe;
        // $recipe->name = "From Controller";
        // $recipe->recipe_category_id = 2;
        // $recipe->save();

        // $recipe = Recipe::insert([
        //     'name' => "Test from CCC",
        //     'recipe_category_id' => 3,
        // ]);

        // $recipe = Recipe::create([
        //     'name' => 'Test from 111',
        //     'recipe_category_id' => 1,
        // ]);
        // $recipe->save();

        // $recipe = new Recipe([
        //     'name' => 'Test from 333',
        //     'recipe_category_id' => 3,
        // ]);
        // $recipe->save();


        // $recipe = Recipe::find(13);
        // $recipe->name = "Update";
        // $recipe->save();


        // Recipe::updateOrCreate(
        //     ["name" => "Что попало 2"],
        //     ["name" => "Что попало 111", 'recipe_category_id' => 3],
        // );


        // $recipe->save();


        // Recipe::where(["name" => "Updated", 'recipe_category_id' => 3])
        // // ->where('recipe_category_id', 3)
        // ->update(["name" => "Updated 2"]);

        // Recipe::find(13)->delete();
        // Recipe::where(["name" => "Updated 2"])->delete();
        // Recipe::destroy(11);

        // dd("ok");

        // $recipe_list = Recipe::where('recipe_category_id', 4)->first()->toArray();
        // $recipe_list = Recipe::find(4)->toArray();
        // $recipe_list = Recipe::limit(4)->get()->toArray();
        // dd($recipe_list);

        $recipe_list = $this->service->getAllNames();
        return view('recipe.index', compact('recipe_list'));
    }

    public function create() {
        $recipe_categories = RecipeCategory::pluck('name', 'id')->toArray();
        return view('recipe.create', compact('recipe_categories'));
    }

    public function store(StoreRecipeRequest $request) {
        $validated = $request->validated();

        $dto = new RecipeDTO(
            $validated['name'],
            $validated['recipe_category']
        );

        $this->service->createRecipe($dto);

        return redirect()->route('recipe.index');
    }
}
