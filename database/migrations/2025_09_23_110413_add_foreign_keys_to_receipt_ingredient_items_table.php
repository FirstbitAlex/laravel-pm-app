<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('recipe_ingredient_items', function (Blueprint $table) {
            $table->foreign(['ingredient_id'])->references(['id'])->on('ingredients')->onUpdate('no action')->onDelete('cascade');
            $table->foreign(['recipe_id'])->references(['id'])->on('recipes')->onUpdate('no action')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('recipe_ingredient_items', function (Blueprint $table) {
            $table->dropForeign('recipe_ingredient_items_ingredient_id_foreign');
            $table->dropForeign('recipe_ingredient_items_recipe_id_foreign');
        });
    }
};
