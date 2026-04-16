<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AlertController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\DailyStockController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application.
|
*/

// =============================================
// ROUTES PUBLIQUES (SANS AUTHENTIFICATION)
// =============================================
Route::middleware('guest')->group(function () {
    // Page de connexion
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Page d'inscription
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    // Mot de passe oublié (optionnel)
    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');
});

// =============================================
// ROUTES PROTÉGÉES (AVEC AUTHENTIFICATION)
// =============================================
Route::middleware('auth')->group(function () {

    // =============================================
    // AUTHENTIFICATION
    // =============================================
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profil utilisateur
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [AuthController::class, 'updateProfile'])->name('profile.update');

    // =============================================
    // DASHBOARD
    // =============================================
    Route::get('/', [StockController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard', [StockController::class, 'dashboard'])->name('dashboard');

    // =============================================
    // ROUTES POUR LES PRODUITS
    // =============================================
    Route::prefix('products')->name('products.')->group(function () {
        // Routes CRUD de base
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{product}', [ProductController::class, 'show'])->name('show');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');

        // Routes supplémentaires
        Route::post('/{product}/duplicate', [ProductController::class, 'duplicate'])->name('duplicate');
        Route::get('/export/csv', [ProductController::class, 'exportCsv'])->name('export.csv');
        Route::post('/import/csv', [ProductController::class, 'importCsv'])->name('import.csv');
        Route::get('/print/label/{product}', [ProductController::class, 'printLabel'])->name('print.label');
        Route::post('/quick/store', [ProductController::class, 'quickStore'])->name('quick.store');
        Route::get('/search', [ProductController::class, 'search'])->name('search');
    });

    // =============================================
    // ROUTES POUR LE STOCK
    // =============================================
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/', [StockController::class, 'index'])->name('index');
        Route::get('/product/{product}', [StockController::class, 'show'])->name('show');
        Route::post('/product/{product}/movement', [StockController::class, 'storeMovement'])->name('movement.store');
        Route::get('/movements', [StockController::class, 'movements'])->name('movements');
        Route::get('/movements/export', [StockController::class, 'exportMovements'])->name('movements.export');
        Route::get('/movements/services', [StockController::class, 'serviceMovements'])->name('movements.services');
        Route::get('/movements/print/range', [StockController::class, 'printMovements'])->name('movements.print');
        Route::post('/movement/service/store', [StockController::class, 'storeServiceMovement'])->name('movement.service.store');
        Route::get('/alerts', [StockController::class, 'alerts'])->name('alerts');
            Route::get('/stock/export', [StockController::class, 'exportMovements'])->name('stock.export');

    });

    // =============================================
    // ROUTES POUR LA FICHE JOURNALIÈRE
    // =============================================
    Route::prefix('daily')->name('daily.')->group(function () {
        Route::get('/', [DailyStockController::class, 'index'])->name('index');
        Route::get('/date/{date}', [DailyStockController::class, 'byDate'])->name('by-date');
        Route::get('/preview/{date?}', [DailyStockController::class, 'preview'])->name('preview');
        Route::get('/print/{date?}', [DailyStockController::class, 'print'])->name('print');
        Route::get('/services/report', [DailyStockController::class, 'serviceReport'])->name('services.report');
        Route::get('/export/{date?}', [DailyStockController::class, 'export'])->name('export');
        Route::get('/stats/{date?}', [DailyStockController::class, 'getStats'])->name('stats');
    });

    // =============================================
    // ROUTES POUR LES INVENTAIRES
    // =============================================
    Route::resource('inventory', InventoryController::class);
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/product/{product}/history', [InventoryController::class, 'productHistory'])->name('product.history');
        Route::post('/{inventory}/validate', [InventoryController::class, 'validate'])->name('validate');
        Route::get('/report/pdf', [InventoryController::class, 'pdfReport'])->name('report.pdf');
        Route::get('/export/csv', [InventoryController::class, 'exportCsv'])->name('export.csv');
        Route::post('/import/csv', [InventoryController::class, 'importCsv'])->name('import.csv');
        Route::get('/print/{inventory}', [InventoryController::class, 'print'])->name('print');
        Route::post('/quick/store', [InventoryController::class, 'quickInventory'])->name('quick.store');
    });

    // =============================================
    // ROUTES POUR LES CATÉGORIES
    // =============================================
    Route::resource('categories', CategoryController::class);
    Route::prefix('categories')->name('categories.')->group(function () {
        Route::get('/{category}/products', [CategoryController::class, 'products'])->name('products');
        Route::post('/{category}/toggle-status', [CategoryController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/export/list', [CategoryController::class, 'exportList'])->name('export');
        Route::post('/import/csv', [CategoryController::class, 'importCsv'])->name('import.csv');
        Route::post('/quick/store', [CategoryController::class, 'quickStore'])->name('quick.store');
        Route::get('/search', [CategoryController::class, 'search'])->name('search');
        Route::get('/stats', [CategoryController::class, 'statistics'])->name('stats');
        Route::get('/print/{category}', [CategoryController::class, 'print'])->name('print');
    });

    // =============================================
    // ROUTES POUR LES FOURNISSEURS
    // =============================================
    Route::resource('suppliers', SupplierController::class);
    Route::prefix('suppliers')->name('suppliers.')->group(function () {
        Route::get('/{supplier}/products', [SupplierController::class, 'products'])->name('products');
        Route::get('/{supplier}/movements', [SupplierController::class, 'movements'])->name('movements');
        Route::post('/{supplier}/toggle-status', [SupplierController::class, 'toggleStatus'])->name('toggle-status');
        Route::get('/export/list', [SupplierController::class, 'exportList'])->name('export');
        Route::post('/import/csv', [SupplierController::class, 'importCsv'])->name('import.csv');
        Route::get('/print/{supplier}', [SupplierController::class, 'print'])->name('print');
        Route::post('/quick/store', [SupplierController::class, 'quickStore'])->name('quick.store');
        Route::get('/search', [SupplierController::class, 'search'])->name('search');
        Route::get('/stats', [SupplierController::class, 'statistics'])->name('stats');
    });

    // =============================================
    // ROUTES POUR LES SERVICES
    // =============================================
    Route::prefix('services')->name('services.')->group(function () {
        Route::get('/', [ServiceController::class, 'index'])->name('index');
        Route::get('/create', [ServiceController::class, 'create'])->name('create');
        Route::post('/', [ServiceController::class, 'store'])->name('store');
        Route::get('/{service}', [ServiceController::class, 'show'])->name('show');
        Route::get('/{service}/edit', [ServiceController::class, 'edit'])->name('edit');
        Route::put('/{service}', [ServiceController::class, 'update'])->name('update');
        Route::delete('/{service}', [ServiceController::class, 'destroy'])->name('destroy');
        Route::get('/report/monthly', [ServiceController::class, 'monthlyReport'])->name('report.monthly');
        Route::get('/export/csv', [ServiceController::class, 'exportCsv'])->name('export.csv');
        Route::post('/import/csv', [ServiceController::class, 'importCsv'])->name('import.csv');
        Route::get('/by-type/{type}', [ServiceController::class, 'byType'])->name('by-type');
        Route::get('/stats/monthly', [ServiceController::class, 'monthlyStats'])->name('stats.monthly');
        Route::get('/search', [ServiceController::class, 'search'])->name('search');
        Route::post('/quick/store', [ServiceController::class, 'quickStore'])->name('quick.store');
    });

    // =============================================
    // ROUTES POUR LES RAPPORTS
    // =============================================
    Route::prefix('reports')->name('reports.')->group(function () {
        // Rapports de stock
        Route::get('/stock', [ReportController::class, 'stockReport'])->name('stock');
        Route::get('/stock/pdf', [ReportController::class, 'stockPdf'])->name('stock.pdf');
        Route::get('/stock/excel', [ReportController::class, 'stockExcel'])->name('stock.excel');

        // Rapports de mouvements
        Route::get('/movements', [ReportController::class, 'movementsReport'])->name('movements');
        Route::get('/movements/pdf', [ReportController::class, 'movementsPdf'])->name('movements.pdf');
        Route::get('/movements/excel', [ReportController::class, 'movementsExcel'])->name('movements.excel');

        // Rapports par catégorie
        Route::get('/by-category', [ReportController::class, 'byCategory'])->name('by-category');
        Route::get('/by-category/pdf', [ReportController::class, 'byCategoryPdf'])->name('by-category.pdf');
        Route::get('/by-category/excel', [ReportController::class, 'byCategoryExcel'])->name('by-category.excel');

        // Rapports par fournisseur
        Route::get('/by-supplier', [ReportController::class, 'bySupplier'])->name('by-supplier');
        Route::get('/by-supplier/pdf', [ReportController::class, 'bySupplierPdf'])->name('by-supplier.pdf');
        Route::get('/by-supplier/excel', [ReportController::class, 'bySupplierExcel'])->name('by-supplier.excel');
        Route::get('/by-supplier/{supplier}', [ReportController::class, 'bySupplierDetail'])->name('by-supplier.detail');

        // Rapports de services
        Route::get('/services', [ReportController::class, 'servicesReport'])->name('services');
        Route::get('/services/pdf', [ReportController::class, 'servicesPdf'])->name('services.pdf');
        Route::get('/services/excel', [ReportController::class, 'servicesExcel'])->name('services.excel');

        // Rapports d'inventaire
        Route::get('/inventory', [ReportController::class, 'inventoryReport'])->name('inventory');
        Route::get('/inventory/pdf', [ReportController::class, 'inventoryPdf'])->name('inventory.pdf');
        Route::get('/inventory/excel', [ReportController::class, 'inventoryExcel'])->name('inventory.excel');

        // Rapports de valeur
        Route::get('/valuation', [ReportController::class, 'valuationReport'])->name('valuation');
        Route::get('/valuation/pdf', [ReportController::class, 'valuationPdf'])->name('valuation.pdf');
        Route::get('/valuation/excel', [ReportController::class, 'valuationExcel'])->name('valuation.excel');

        // Rapports journaliers
        Route::get('/daily', [ReportController::class, 'dailyReport'])->name('daily');
        Route::get('/daily/pdf', [ReportController::class, 'dailyPdf'])->name('daily.pdf');
        Route::get('/daily/excel', [ReportController::class, 'dailyExcel'])->name('daily.excel');

        // Rapports personnalisés
        Route::get('/custom', [ReportController::class, 'customReport'])->name('custom');
        Route::post('/custom/generate', [ReportController::class, 'generateCustomReport'])->name('custom.generate');
    });

    // =============================================
    // ROUTES POUR LES ALERTES
    // =============================================
    Route::prefix('alerts')->name('alerts.')->group(function () {
        Route::get('/', [AlertController::class, 'index'])->name('index');
        Route::post('/{alert}/mark-read', [AlertController::class, 'markAsRead'])->name('mark-read');
        Route::post('/{alert}/mark-resolved', [AlertController::class, 'markAsResolved'])->name('mark-resolved');
        Route::post('/mark-all-read', [AlertController::class, 'markAllAsRead'])->name('mark-all-read');
        Route::delete('/{alert}', [AlertController::class, 'destroy'])->name('destroy');
        Route::delete('/clear/resolved', [AlertController::class, 'clearResolved'])->name('clear-resolved');
        Route::get('/export/list', [AlertController::class, 'exportList'])->name('export');
        Route::get('/stats', [AlertController::class, 'statistics'])->name('stats');
    });

    // =============================================
    // ROUTES POUR LES STATISTIQUES
    // =============================================
    Route::prefix('stats')->name('stats.')->group(function () {
        Route::get('/dashboard', [StockController::class, 'dashboard'])->name('dashboard');
        Route::get('/realtime', [StockController::class, 'getStats'])->name('realtime');
        Route::get('/movements/monthly', [StockController::class, 'monthlyStats'])->name('movements.monthly');
        Route::get('/products/top', [StockController::class, 'topProducts'])->name('products.top');
        Route::get('/services/monthly', [ServiceController::class, 'monthlyStats'])->name('services.monthly');
        Route::get('/categories/popular', [CategoryController::class, 'popularStats'])->name('categories.popular');
        Route::get('/suppliers/top', [SupplierController::class, 'topStats'])->name('suppliers.top');
        Route::get('/inventory/turnover', [InventoryController::class, 'turnoverStats'])->name('inventory.turnover');
    });

    // =============================================
    // ROUTES POUR LES EXPORTS
    // =============================================
    Route::prefix('export')->name('export.')->group(function () {
        Route::get('/products', [ProductController::class, 'export'])->name('products');
        Route::get('/movements', [StockController::class, 'exportMovements'])->name('movements');
        Route::get('/inventory', [InventoryController::class, 'export'])->name('inventory');
        Route::get('/suppliers', [SupplierController::class, 'export'])->name('suppliers');
        Route::get('/categories', [CategoryController::class, 'export'])->name('categories');
        Route::get('/services', [ServiceController::class, 'export'])->name('services');
        Route::get('/alerts', [AlertController::class, 'export'])->name('alerts');
        Route::get('/daily/{date?}', [DailyStockController::class, 'export'])->name('daily');
        Route::get('/stock/value', [ReportController::class, 'exportStockValue'])->name('stock.value');
    });

    // =============================================
    // ROUTES POUR LES IMPORTS
    // =============================================
    Route::prefix('import')->name('import.')->group(function () {
        Route::post('/products', [ProductController::class, 'import'])->name('products');
        Route::post('/inventory', [InventoryController::class, 'import'])->name('inventory');
        Route::post('/suppliers', [SupplierController::class, 'import'])->name('suppliers');
        Route::post('/categories', [CategoryController::class, 'import'])->name('categories');
        Route::post('/services', [ServiceController::class, 'import'])->name('services');
        Route::post('/movements', [StockController::class, 'importMovements'])->name('movements');
    });

    // =============================================
    // ROUTES POUR LES IMPRESSIONS
    // =============================================
    Route::prefix('print')->name('print.')->group(function () {
        Route::get('/product/{product}/label', [ProductController::class, 'printLabel'])->name('product.label');
        Route::get('/product/{product}/sheet', [ProductController::class, 'printSheet'])->name('product.sheet');
        Route::get('/inventory/{inventory}', [InventoryController::class, 'print'])->name('inventory');
        Route::get('/movements/range', [StockController::class, 'printMovements'])->name('movements');
        Route::get('/daily/{date?}', [DailyStockController::class, 'print'])->name('daily');
        Route::get('/supplier/{supplier}', [SupplierController::class, 'print'])->name('supplier');
        Route::get('/category/{category}', [CategoryController::class, 'print'])->name('category');
        Route::get('/services/report', [ServiceController::class, 'printReport'])->name('services.report');
    });

    // =============================================
    // API INTERNE POUR AJAX
    // =============================================
    Route::prefix('api')->name('api.')->group(function () {
        // Mouvements
        Route::get('/movements/{movement}', function($id) {
            return App\Models\StockMovement::with(['product', 'supplier'])->findOrFail($id);
        })->name('movements.show');

        Route::get('/movements/product/{product}', function($productId) {
            return App\Models\StockMovement::where('product_id', $productId)
                ->with('supplier')
                ->latest()
                ->take(20)
                ->get();
        })->name('movements.by-product');

        Route::get('/movements/recent', function() {
            return App\Models\StockMovement::with(['product', 'supplier'])
                ->latest()
                ->take(10)
                ->get();
        })->name('movements.recent');

        // Produits
        Route::get('/products/search', [ProductController::class, 'apiSearch'])->name('products.search');
        Route::get('/products/low-stock', function() {
            return App\Models\Product::all()->filter->is_low_stock->values();
        })->name('products.low-stock');

        // Statistiques
        Route::get('/stats', [StockController::class, 'getStats'])->name('stats');
        Route::get('/stats/daily/{date?}', [DailyStockController::class, 'getStats'])->name('stats.daily');
        Route::get('/stats/monthly', [StockController::class, 'monthlyStats'])->name('stats.monthly');

        // Alertes
        Route::get('/alerts/count', function() {
            return response()->json([
                'count' => App\Models\Alert::where('is_resolved', false)->count(),
                'unread' => App\Models\Alert::where('is_read', false)->count()
            ]);
        })->name('alerts.count');

        Route::get('/alerts/recent', function() {
            return App\Models\Alert::with('product')
                ->where('is_resolved', false)
                ->latest()
                ->take(5)
                ->get();
        })->name('alerts.recent');

        // Catégories et sous-catégories
        Route::get('/categories/list', function() {
            return App\Models\Category::select('id', 'name')->get();
        })->name('categories.list');

        Route::get('/subcategories/{category}', function($category) {
            $subCategories = [
                'informatique' => [
                    'ordinateurs' => 'Ordinateurs',
                    'imprimantes' => 'Imprimantes',
                    'accessoires' => 'Accessoires',
                    'reseaux' => 'Réseaux',
                    'stockage' => 'Stockage'
                ],
                'telephonie' => [
                    'smartphones' => 'Smartphones',
                    'accessoires' => 'Accessoires',
                    'tablettes' => 'Tablettes'
                ],
                'electromenager' => [
                    'gros' => 'Gros électroménager',
                    'petit' => 'Petit électroménager',
                    'cuisson' => 'Cuisson'
                ]
            ];

            return response()->json($subCategories[$category] ?? []);
        })->name('subcategories');

        // Fournisseurs
        Route::get('/suppliers/list', function() {
            return App\Models\Supplier::select('id', 'name')->where('is_active', true)->get();
        })->name('suppliers.list');

        // Services
        Route::get('/services/types', function() {
            return App\Models\StockMovement::SERVICE_TYPES_SIMPLE;
        })->name('services.types');
    });

    // =============================================
    // ROUTES POUR LES ACTIONS RAPIDES
    // =============================================
    Route::prefix('quick')->name('quick.')->group(function () {
        Route::post('/product', [ProductController::class, 'quickStore'])->name('product.store');
        Route::post('/movement', [StockController::class, 'quickMovement'])->name('movement');
        Route::post('/inventory', [InventoryController::class, 'quickInventory'])->name('inventory');
        Route::post('/supplier', [SupplierController::class, 'quickStore'])->name('supplier');
        Route::post('/category', [CategoryController::class, 'quickStore'])->name('category');
        Route::post('/service', [ServiceController::class, 'quickStore'])->name('service');
        Route::post('/alert/resolve/{alert}', [AlertController::class, 'quickResolve'])->name('alert.resolve');
    });

    // =============================================
    // ROUTES POUR LA RECHERCHE
    // =============================================
    Route::prefix('search')->name('search.')->group(function () {
        Route::get('/products', [ProductController::class, 'search'])->name('products');
        Route::get('/suppliers', [SupplierController::class, 'search'])->name('suppliers');
        Route::get('/categories', [CategoryController::class, 'search'])->name('categories');
        Route::get('/movements', [StockController::class, 'searchMovements'])->name('movements');
        Route::get('/services', [ServiceController::class, 'search'])->name('services');
    });

    // =============================================
    // ROUTES POUR LES UTILISATEURS (ADMIN UNIQUEMENT)
    // =============================================
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('users', UserController::class);
        Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
        Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
    });

    // Routes pour les alertes
Route::prefix('alerts')->name('alerts.')->group(function () {
    Route::get('/', [AlertController::class, 'index'])->name('index');
    Route::post('/{alert}/mark-read', [AlertController::class, 'markAsRead'])->name('mark-read');
    Route::post('/{alert}/mark-resolved', [AlertController::class, 'markAsResolved'])->name('mark-resolved');
    Route::post('/mark-all-read', [AlertController::class, 'markAllAsRead'])->name('mark-all-read');
    Route::delete('/{alert}', [AlertController::class, 'destroy'])->name('destroy');
    Route::delete('/clear/resolved', [AlertController::class, 'clearResolved'])->name('clear-resolved');
    Route::get('/export/list', [AlertController::class, 'exportList'])->name('export');
    Route::get('/stats', [AlertController::class, 'statistics'])->name('stats');
});

    // =============================================
    // ROUTES POUR LES PARAMÈTRES
    // =============================================
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', function () {
            return view('settings.index');
        })->name('index');

        Route::get('/profile', function () {
            return redirect()->route('profile');
        })->name('profile');

        Route::get('/company', function () {
            return view('settings.company');
        })->name('company');

        Route::post('/company/update', function () {
            // Logique de mise à jour des informations de l'entreprise
            return back()->with('success', 'Informations mises à jour avec succès');
        })->name('company.update');

        Route::get('/notifications', function () {
            return view('settings.notifications');
        })->name('notifications');

        Route::post('/notifications/update', function () {
            return back()->with('success', 'Préférences de notification mises à jour');
        })->name('notifications.update');

        Route::get('/backup', function () {
            return view('settings.backup');
        })->name('backup');

        Route::post('/backup/create', function () {
            // Logique de création de sauvegarde
            return back()->with('success', 'Sauvegarde créée avec succès');
        })->name('backup.create');

        Route::post('/backup/restore', function () {
            // Logique de restauration
            return back()->with('success', 'Sauvegarde restaurée avec succès');
        })->name('backup.restore');
    });
});

// =============================================
// ROUTES DE TEST ET DEBUG (ENVIRONNEMENT LOCAL UNIQUEMENT)
// =============================================
if (app()->environment('local')) {
    Route::get('/test/views', function () {
        $views = [];
        $path = resource_path('views');

        if (is_dir($path)) {
            $files = new RecursiveIteratorIterator(
                new RecursiveDirectoryIterator($path),
                RecursiveIteratorIterator::LEAVES_ONLY
            );

            foreach ($files as $file) {
                if ($file->isFile() && $file->getExtension() == 'php') {
                    $relativePath = str_replace([$path . DIRECTORY_SEPARATOR, '.blade.php'], '', $file->getPathname());
                    $views[] = str_replace(DIRECTORY_SEPARATOR, '.', $relativePath);
                }
            }
        }

        return response()->json([
            'total_views' => count($views),
            'views' => $views
        ]);
    })->name('test.views');

    Route::get('/test/db', function () {
        try {
            DB::connection()->getPdo();
            return response()->json([
                'status' => 'success',
                'message' => 'Connexion à la base de données établie',
                'database' => DB::connection()->getDatabaseName()
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Erreur de connexion: ' . $e->getMessage()
            ], 500);
        }
    })->name('test.db');

    Route::get('/test/routes', function () {
        $routes = collect(Route::getRoutes())->map(function ($route) {
            return [
                'uri' => $route->uri(),
                'name' => $route->getName(),
                'methods' => $route->methods(),
                'action' => $route->getActionName()
            ];
        });

        return response()->json($routes);
    })->name('test.routes');

    Route::get('/test/table/{table}', function($table) {
        try {
            $columns = DB::select('DESCRIBE ' . $table);
            return response()->json([
                'table' => $table,
                'columns' => $columns
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    })->name('test.table');
}

// =============================================
// FALLBACK ROUTE (POUR LES ERREURS 404)
// =============================================
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
