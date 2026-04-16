<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Alert;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class StockController extends Controller
{
    /**
     * Afficher la liste des produits avec filtres
     */
    public function index(Request $request)
    {
        $query = Product::with(['movements', 'category', 'supplier']);

        // Filtres avancés
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->boolean('low_stock')) {
            $query->lowStock();
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('designation', 'like', "%{$request->search}%")
                  ->orWhere('sku', 'like', "%{$request->search}%")
                  ->orWhere('brand', 'like', "%{$request->search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status == 'active') {
                $query->where('is_active', true);
            } elseif ($request->status == 'inactive') {
                $query->where('is_active', false);
            }
        }

        $products = $query->paginate(20)->withQueryString();

        // Statistiques
        $stats = [
            'total_products' => Product::count(),
            'total_value' => Product::all()->sum('stock_value'),
            'low_stock_count' => Product::all()->filter->is_low_stock->count(),
            'total_movements' => StockMovement::count(),
            'total_services' => StockMovement::where('movement_type', 'service')->count(),
        ];

        $alerts = Alert::with('product')->unresolved()->latest()->take(5)->get();

        // Données pour les filtres
        $categories = Category::active()->get();
        $suppliers = Supplier::active()->get();

        return view('stock.index', compact('products', 'stats', 'alerts', 'categories', 'suppliers'));
    }

    /**
     * Afficher la fiche détaillée d'un produit
     */
    public function show(Product $product)
    {
        $product->load([
            'movements' => function($q) {
                $q->latest('movement_date')->with('supplier');
            },
            'category',
            'supplier'
        ]);

        $suppliers = Supplier::active()->get();
        $categories = Category::active()->get();

        // Statistiques du produit
        $stats = [
            'total_in' => $product->movements()->where('type', 'IN')->sum('quantity'),
            'total_out' => $product->movements()->where('type', 'OUT')->sum('quantity'),
            'avg_price' => $product->movements()->where('type', 'IN')->avg('unit_price'),
            'last_movement' => $product->movements()->latest()->first(),
        ];

        return view('stock.show', compact('product', 'suppliers', 'categories', 'stats'));
    }

    /**
     * Enregistrer un mouvement de stock
     */
    public function storeMovement(Request $request, Product $product)
    {
        $rules = [
            'movement_type' => 'required|in:stock,service',
            'type' => 'required_if:movement_type,stock|in:IN,OUT',
            'quantity' => 'required|integer|min:1',
            'unit_price' => 'nullable|numeric|min:0',
            'document_ref' => 'required|string|max:255',
            'movement_date' => 'required|date',
            'remarks' => 'nullable|string|max:500',
            'supplier_id' => 'nullable|exists:suppliers,id',
            'customer' => 'nullable|string|max:255',
        ];

        // Règles supplémentaires pour les services
        if ($request->movement_type == 'service') {
            $rules['service_name'] = 'required|string|max:255';
            $rules['service_type'] = 'required|in:hebergement,restauration,administration,maintenance,transport,nettoyage,securite,autre';
            $rules['service_destination'] = 'required|string|max:255';
            $rules['requester_name'] = 'required|string|max:255';
            $rules['approved_by'] = 'nullable|string|max:255';
            $rules['customer'] = 'required|string|max:255';
            $request->merge(['type' => 'OUT']); // Les services sont toujours des sorties
        }

        $validated = $request->validate($rules);

        DB::transaction(function () use ($validated, $product, $request) {
            // Préparer les données du mouvement
            $movementData = [
                'product_id' => $product->id,
                'movement_type' => $validated['movement_type'],
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'unit_price' => $validated['unit_price'] ?? null,
                'total_price' => ($validated['unit_price'] ?? 0) * $validated['quantity'],
                'document_ref' => $validated['document_ref'],
                'movement_date' => $validated['movement_date'],
                'remarks' => $validated['remarks'] ?? null,
                'supplier_id' => $validated['supplier_id'] ?? null,
                'customer' => $validated['customer'] ?? null,
                'created_by' => auth()->user()->name ?? 'System',
            ];

            // Ajouter les données spécifiques aux services
            if ($validated['movement_type'] == 'service') {
                $movementData['service_name'] = $validated['service_name'];
                $movementData['service_type'] = $validated['service_type'];
                $movementData['service_destination'] = $validated['service_destination'];
                $movementData['requester_name'] = $validated['requester_name'];
                $movementData['approved_by'] = $validated['approved_by'] ?? null;
            }

            $movement = StockMovement::create($movementData);

            // Mettre à jour le prix d'achat si c'est une entrée de stock avec prix
            if ($validated['movement_type'] == 'stock' && $validated['type'] === 'IN' && isset($validated['unit_price'])) {
                // Moyenne pondérée des prix d'achat
                $avgPrice = $product->movements()
                    ->where('type', 'IN')
                    ->whereNotNull('unit_price')
                    ->avg('unit_price');

                $product->update([
                    'purchase_price' => $avgPrice,
                    'last_supplier_id' => $validated['supplier_id'] ?? $product->last_supplier_id
                ]);
            }

            // Vérifier le stock minimum après le mouvement
            if ($product->fresh()->is_low_stock) {
                Alert::firstOrCreate(
                    [
                        'product_id' => $product->id,
                        'type' => 'low_stock',
                        'is_resolved' => false
                    ],
                    [
                        'message' => "Stock bas pour {$product->designation}. Stock actuel: {$product->current_stock} {$product->unit}",
                    ]
                );
            }
        });

        $message = $request->movement_type == 'service'
            ? 'Service enregistré avec succès !'
            : 'Mouvement de stock enregistré avec succès !';

        return back()->with('success', $message);
    }

    /**
     * Afficher la liste des mouvements avec filtres
     */
    public function movements(Request $request)
    {
        $query = StockMovement::with(['product', 'supplier']);

        if ($request->filled('date_from')) {
            $query->where('movement_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('movement_date', '<=', $request->date_to);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('movement_type')) {
            $query->where('movement_type', $request->movement_type);
        }

        if ($request->filled('service_type')) {
            $query->where('service_type', $request->service_type);
        }

        if ($request->filled('supplier_id')) {
            $query->where('supplier_id', $request->supplier_id);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('document_ref', 'like', "%{$request->search}%")
                  ->orWhere('service_name', 'like', "%{$request->search}%")
                  ->orWhere('customer', 'like', "%{$request->search}%")
                  ->orWhere('service_destination', 'like', "%{$request->search}%");
            });
        }

        $movements = $query->latest('movement_date')->paginate(20)->withQueryString();

        // Statistiques des mouvements
        $stats = [
            'total_in' => StockMovement::where('type', 'IN')->sum('quantity'),
            'total_out' => StockMovement::where('type', 'OUT')->sum('quantity'),
            'total_services' => StockMovement::where('movement_type', 'service')->count(),
            'total_value' => StockMovement::sum('total_price'),
        ];

        $suppliers = Supplier::active()->get();
        $products = Product::active()->get();
        $serviceTypes = StockMovement::SERVICE_TYPES;

        return view('stock.movements', compact('movements', 'stats', 'suppliers', 'products', 'serviceTypes'));
    }

    /**
     * Tableau de bord principal avec toutes les statistiques
     */
    public function dashboard()
{
    $today = today();
    $startOfMonth = now()->startOfMonth();
    $endOfMonth = now()->endOfMonth();

    // Vérifier si les colonnes de services existent
    $hasServiceColumns = Schema::hasColumn('stock_movements', 'service_type');

    // Top produits les plus mouvementés
    $topProducts = Product::withCount('movements')
        ->orderBy('movements_count', 'desc')
        ->take(5)
        ->get();

    // Derniers mouvements
    $recentMovements = StockMovement::with(['product', 'supplier'])
        ->latest()
        ->take(10)
        ->get();

    // Données journalières
    $dailyEntries = StockMovement::with(['product', 'supplier'])
        ->whereDate('movement_date', $today)
        ->where('type', 'IN')
        ->where('movement_type', 'stock')
        ->latest()
        ->get();

    $dailyExits = StockMovement::with(['product', 'supplier'])
        ->whereDate('movement_date', $today)
        ->where('type', 'OUT')
        ->where('movement_type', 'stock')
        ->latest()
        ->get();

    $dailyServices = StockMovement::with(['product'])
        ->whereDate('movement_date', $today)
        ->where('movement_type', 'service')
        ->latest()
        ->get();

    // Alertes non résolues
    $alerts = Alert::with('product')
        ->where('is_resolved', false)
        ->latest()
        ->take(5)
        ->get();

    // Statistiques générales
    $stats = [
        'total_in' => StockMovement::where('type', 'IN')->sum('quantity'),
        'total_out' => StockMovement::where('type', 'OUT')->sum('quantity'),
       'total_value' => null,  // Valeur masquée

        'movements_today' => StockMovement::whereDate('movement_date', $today)->count(),
        'services_today' => $dailyServices->count(),
        'total_products' => Product::count(),
        'active_suppliers' => Supplier::where('is_active', true)->count(),
        'low_stock_alerts' => Alert::where('is_resolved', false)->count(),
        'total_categories' => Category::count(),
        'total_services_month' => StockMovement::where('movement_type', 'service')
            ->whereBetween('movement_date', [$startOfMonth, $endOfMonth])
            ->count(),
    ];

    // Mouvements par mois (pour le graphique)
    $monthlyMovements = StockMovement::select(
            DB::raw('DATE_FORMAT(movement_date, "%Y-%m") as month'),
            DB::raw('SUM(CASE WHEN type = "IN" THEN quantity ELSE 0 END) as total_in'),
            DB::raw('SUM(CASE WHEN type = "OUT" THEN quantity ELSE 0 END) as total_out')
        )
        ->where('movement_date', '>=', now()->subMonths(6))
        ->groupBy('month')
        ->orderBy('month')
        ->get();

    // Statistiques par service pour le mois en cours (avec gestion d'erreur)
    if ($hasServiceColumns) {
        try {
            $serviceStats = StockMovement::where('movement_type', 'service')
                ->whereBetween('movement_date', [$startOfMonth, $endOfMonth])
                ->select('service_type', DB::raw('count(*) as total'), DB::raw('sum(quantity) as total_quantity'))
                ->groupBy('service_type')
                ->get()
                ->map(function($item) {
                    return [
                        'type' => $item->service_type,
                        'label' => StockMovement::SERVICE_TYPES_SIMPLE[$item->service_type] ?? $item->service_type,
                        'count' => $item->total,
                        'quantity' => $item->total_quantity
                    ];
                });
        } catch (\Exception $e) {
            $serviceStats = collect([]);
        }
    } else {
        $serviceStats = collect([]);
    }

    // Catégories populaires
    $popularCategories = Category::withCount('products')
        ->orderBy('products_count', 'desc')
        ->take(5)
        ->get();

    // Top fournisseurs
    $topSuppliers = Supplier::withCount('products')
        ->orderBy('products_count', 'desc')
        ->take(5)
        ->get();

    // Stock par catégorie
   $stockByCategory = Category::with('products')
    ->get()
    ->map(function($category) {
        return [
            'name' => $category->name,
            'total_products' => $category->products->count(),
            // 'total_value' => $category->products->sum('stock_value'), // COMMENTÉ
            'low_stock_count' => $category->products->filter->is_low_stock->count()
        ];
    });

    return view('stock.dashboard', compact(
        'topProducts',
        'recentMovements',
        'dailyEntries',
        'dailyExits',
        'dailyServices',
        'alerts',
        'stats',
        'monthlyMovements',
        'serviceStats',
        'popularCategories',
        'topSuppliers',
        'stockByCategory'
    ));
}

    /**
     * Exporter les mouvements en CSV
     */
    public function exportMovements(Request $request)
    {
        $query = StockMovement::with(['product', 'supplier']);

        if ($request->filled('date_from')) {
            $query->where('movement_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('movement_date', '<=', $request->date_to);
        }

        $movements = $query->orderBy('movement_date')->get();

        $filename = 'mouvements_' . now()->format('Y-m-d_His') . '.csv';
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // En-têtes CSV bilingues
        fputcsv($handle, [
            'Date',
            'Type',
            'Produit',
            'SKU',
            'Quantité',
            'Prix unitaire (DA)',
            'Total (DA)',
            'Document',
            'Fournisseur/Client',
            'Type mouvement',
            'Service Type'
        ]);

        foreach ($movements as $movement) {
            fputcsv($handle, [
                $movement->movement_date->format('d/m/Y H:i'),
                $movement->type == 'IN' ? 'Entrée' : 'Sortie',
                $movement->product->designation ?? 'N/A',
                $movement->product->sku ?? 'N/A',
                $movement->quantity,
                $movement->unit_price ? number_format($movement->unit_price, 2) : '0.00',
                $movement->total_price ? number_format($movement->total_price, 2) : '0.00',
                $movement->document_ref,
                $movement->supplier->name ?? $movement->customer ?? 'N/A',
                $movement->movement_type == 'service' ? 'Service' : 'Stock',
                $movement->service_type ? StockMovement::SERVICE_TYPES[$movement->service_type] : 'N/A'
            ]);
        }

        fclose($handle);
        exit;
    }

    /**
     * API pour les statistiques en temps réel
     */
    public function getStats()
    {
        $today = today();
        $startOfMonth = now()->startOfMonth();

        return response()->json([
            'total_products' => Product::count(),
            'total_movements' => StockMovement::count(),
            'total_services' => StockMovement::where('movement_type', 'service')->count(),
            'stock_value' => Product::all()->sum('stock_value'),
            'low_stock_count' => Product::all()->filter->is_low_stock->count(),
            'movements_today' => StockMovement::whereDate('movement_date', $today)->count(),
            'services_today' => StockMovement::whereDate('movement_date', $today)
                ->where('movement_type', 'service')->count(),
            'entries_today' => StockMovement::whereDate('movement_date', $today)
                ->where('type', 'IN')->sum('quantity'),
            'exits_today' => StockMovement::whereDate('movement_date', $today)
                ->where('type', 'OUT')->sum('quantity'),
            'recent_alerts' => Alert::with('product')
                ->where('is_resolved', false)
                ->latest()
                ->take(5)
                ->get()
        ]);
    }

    /**
     * Statistiques mensuelles pour les graphiques
     */
    public function monthlyStats()
    {
        $stats = [];

        for ($i = 11; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $stats[] = [
                'month' => $month->format('Y-m'),
                'label' => $month->format('F Y'),
                'entries' => StockMovement::whereMonth('movement_date', $month->month)
                    ->whereYear('movement_date', $month->year)
                    ->where('type', 'IN')
                    ->sum('quantity'),
                'exits' => StockMovement::whereMonth('movement_date', $month->month)
                    ->whereYear('movement_date', $month->year)
                    ->where('type', 'OUT')
                    ->sum('quantity'),
                'services' => StockMovement::whereMonth('movement_date', $month->month)
                    ->whereYear('movement_date', $month->year)
                    ->where('movement_type', 'service')
                    ->count()
            ];
        }

        return response()->json($stats);
    }

    /**
     * Top produits
     */
    public function topProducts()
    {
        $products = Product::withCount('movements')
            ->withSum('movements as total_in', 'quantity')
            ->orderBy('movements_count', 'desc')
            ->take(10)
            ->get()
            ->map(function($product) {
                return [
                    'id' => $product->id,
                    'designation' => $product->designation,
                    'sku' => $product->sku,
                    'current_stock' => $product->current_stock,
                    'movements_count' => $product->movements_count,
                    'total_in' => $product->total_in ?? 0,
                    'value' => $product->stock_value
                ];
            });

        return response()->json($products);
    }
}
