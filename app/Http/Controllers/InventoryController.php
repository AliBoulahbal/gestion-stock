<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::with('product')
            ->latest()
            ->paginate(20);

        return view('inventory.index', compact('inventories'));
    }

    public function create(Product $product = null)
    {
        $products = Product::active()->get();
        return view('inventory.create', compact('products', 'product'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'physical_quantity' => 'required|integer|min:0',
            'remarks' => 'nullable|string|max:500',
            'inventory_date' => 'required|date',
        ]);

        Inventory::create($validated);

        return redirect()->route('inventory.index')
            ->with('success', 'Inventaire enregistré avec succès !');
    }

    public function show(Inventory $inventory)
    {
        $inventory->load('product');
        return view('inventory.show', compact('inventory'));
    }
}
