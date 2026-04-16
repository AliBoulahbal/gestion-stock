<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Afficher le formulaire de création d'un produit
     */
    public function create()
    {
        // Récupérer toutes les catégories actives
        $categories = Category::where('is_active', true)->get();

        // Récupérer tous les fournisseurs actifs
        $suppliers = Supplier::where('is_active', true)->get();

        // Vérifier si des catégories existent
        if ($categories->isEmpty()) {
            // Créer quelques catégories par défaut si aucune n'existe
            $defaultCategories = [
                ['name' => 'Informatique', 'slug' => 'informatique', 'is_active' => true],
                ['name' => 'Téléphonie', 'slug' => 'telephonie', 'is_active' => true],
                ['name' => 'Électroménager', 'slug' => 'electromenager', 'is_active' => true],
                ['name' => 'Fournitures de bureau', 'slug' => 'fournitures-bureau', 'is_active' => true],
            ];

            foreach ($defaultCategories as $cat) {
                Category::create($cat);
            }

            // Recharger les catégories
            $categories = Category::where('is_active', true)->get();
        }

        return view('products.create', compact('categories', 'suppliers'));
    }

    /**
     * Enregistrer un nouveau produit
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'designation' => 'required|string|max:255',
        'sku' => 'required|string|unique:products',
        'unit' => 'required|string|max:50',
        'min_stock' => 'required|integer|min:0',
        'category_id' => 'nullable|exists:categories,id',
        'supplier_id' => 'nullable|exists:suppliers,id',
        'brand' => 'nullable|string|max:100',
        'sub_category' => 'nullable|string|max:100',
        'description' => 'nullable|string',
        'location' => 'nullable|string|max:100',
        'is_active' => 'boolean',
        // purchase_price et selling_price sont ignorés
    ]);

    // Valeurs par défaut pour les prix (0 ou null)
    $validated['purchase_price'] = 0;
    $validated['selling_price'] = 0;

    Product::create($validated);

    return redirect()->route('stock.index')
        ->with('success', 'Produit créé avec succès !');
}

    /**
     * Afficher le formulaire d'édition d'un produit
     */
    public function edit(Product $product)
{
    $categories = Category::where('is_active', true)->get();
    $suppliers = Supplier::where('is_active', true)->get();

    return view('products.edit', compact('product', 'categories', 'suppliers'));
}

    /**
     * Mettre à jour un produit
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'designation' => 'required|string|max:255',
            'sku' => 'required|string|unique:products,sku,' . $product->id,
            'unit' => 'required|string|max:50',
            'min_stock' => 'required|integer|min:0',
            'category_id' => 'nullable|exists:categories,id',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'purchase_price' => 'nullable|numeric|min:0',
            'selling_price' => 'nullable|numeric|min:0',
            'brand' => 'nullable|string|max:100',
            'sub_category' => 'nullable|string|max:100',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:100',
            'is_active' => 'boolean',
        ]);

        $product->update($validated);

        return redirect()->route('stock.index')
            ->with('success', 'Produit mis à jour avec succès !');
    }

    /**
     * Supprimer un produit
     */
    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('stock.index')
            ->with('success', 'Produit supprimé avec succès !');
    }
}
