<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\IngredientsController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'home'])->name('home');

// Route::prefix('recipe')->name('recipe.')->group(function () {
//     Route::get('/', [RecipeController::class, 'index'])->name('index');
//     Route::get('/create', [RecipeController::class, 'create'])->name('create');
//     Route::post('/', [RecipeController::class, 'store'])->name('store');
// });

Route::resource('recipe', RecipeController::class)->names([
    'index' => 'recipe.index',
    'create' => 'recipe.create',
    'store' => 'recipe.store',
]);


Route::resource('ingredient', IngredientsController::class)->names([
    'index' => 'ingredient.index',
    'create' => 'ingredient.create',
    'store' => 'ingredient.store',
]);


Route::resource('menu', MenuController::class)->names([
    'index' => 'menu.index',
    'create' => 'menu.create',
    'store' => 'menu.store',
]);

// Route::prefix('menu')->name('menu.')->group(function () {
//     Route::get('/', [MenuController::class, 'index'])->name('index');
// });
