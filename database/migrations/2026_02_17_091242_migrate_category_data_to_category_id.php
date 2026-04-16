<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Récupérer tous les produits avec une catégorie
        $products = Product::whereNotNull('category')->get();

        foreach ($products as $product) {
            // Chercher ou créer la catégorie
            $category = Category::firstOrCreate(
                ['name' => $product->category],
                [
                    'slug' => Str::slug($product->category),
                    'is_active' => true
                ]
            );

            // Mettre à jour le produit
            $product->category_id = $category->id;
            $product->save();
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remettre category_id à null pour tous les produits
        Product::query()->update(['category_id' => null]);
    }
};
