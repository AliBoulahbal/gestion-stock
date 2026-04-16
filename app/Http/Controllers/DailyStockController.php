<?php

namespace App\Http\Controllers;

use App\Models\StockMovement;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DailyStockController extends Controller
{
    /**
     * Afficher la fiche journalière complète
     */
    public function index(Request $request)
    {
        $date = $request->get('date', today());
        if (is_string($date)) {
            $date = Carbon::parse($date);
        }

        // Récupérer les mouvements du jour
        $entries = StockMovement::with(['product', 'supplier'])
            ->whereDate('movement_date', $date)
            ->where('type', 'IN')
            ->where('movement_type', 'stock')
            ->orderBy('created_at', 'desc')
            ->get();

        $exits = StockMovement::with(['product', 'supplier'])
            ->whereDate('movement_date', $date)
            ->where('type', 'OUT')
            ->where('movement_type', 'stock')
            ->orderBy('created_at', 'desc')
            ->get();

        $services = StockMovement::with(['product'])
            ->whereDate('movement_date', $date)
            ->where('movement_type', 'service')
            ->orderBy('created_at', 'desc')
            ->get();

        // Statistiques
        $totalEntries = $entries->sum('quantity');
        $totalExits = $exits->sum('quantity');
        $totalServices = $services->count();

        // Nombre de fournisseurs uniques
        $suppliersCount = $entries->pluck('supplier_id')->unique()->filter()->count();

        // Stock final (calculé à partir du stock initial + entrées - sorties)
        $initialStock = $this->getInitialStock($date);
        $finalStock = $initialStock + $totalEntries - $totalExits;

        // Statistiques par service
        $serviceStats = $services->groupBy('service_type')->map(function($items, $key) {
            return [
                'count' => $items->count(),
                'quantity' => $items->sum('quantity'),
                'type' => $key,
                'label' => StockMovement::SERVICE_TYPES_SIMPLE[$key] ?? $key
            ];
        })->values();

        return view('stock.daily-sheet', compact(
            'date',
            'entries',
            'exits',
            'services',
            'totalEntries',
            'totalExits',
            'totalServices',
            'suppliersCount',
            'finalStock',
            'serviceStats'
        ));
    }

    /**
     * Afficher l'aperçu pour le dashboard (version simplifiée)
     */
    public function preview($date = null)
    {
        $date = $date ? Carbon::parse($date) : today();

        // Récupérer les mouvements du jour (limités pour l'aperçu)
        $entries = StockMovement::with(['product', 'supplier'])
            ->whereDate('movement_date', $date)
            ->where('type', 'IN')
            ->where('movement_type', 'stock')
            ->latest()
            ->take(5)
            ->get();

        $exits = StockMovement::with(['product', 'supplier'])
            ->whereDate('movement_date', $date)
            ->where('type', 'OUT')
            ->where('movement_type', 'stock')
            ->latest()
            ->take(5)
            ->get();

        $services = StockMovement::with(['product'])
            ->whereDate('movement_date', $date)
            ->where('movement_type', 'service')
            ->latest()
            ->take(5)
            ->get();

        return view('stock.partials.daily-sheet-preview', compact('entries', 'exits', 'services', 'date'));
    }

    /**
     * Afficher la fiche pour une date spécifique
     */
    public function byDate($date)
    {
        return $this->index(new Request(['date' => $date]));
    }

    /**
     * Imprimer la fiche journalière
     */
    public function print($date = null)
    {
        $date = $date ? Carbon::parse($date) : today();

        $entries = StockMovement::with(['product', 'supplier'])
            ->whereDate('movement_date', $date)
            ->where('type', 'IN')
            ->orderBy('created_at')
            ->get();

        $exits = StockMovement::with(['product', 'supplier'])
            ->whereDate('movement_date', $date)
            ->where('type', 'OUT')
            ->orderBy('created_at')
            ->get();

        $services = StockMovement::with(['product'])
            ->whereDate('movement_date', $date)
            ->where('movement_type', 'service')
            ->orderBy('created_at')
            ->get();

        return view('stock.print.daily-sheet', compact('date', 'entries', 'exits', 'services'));
    }

    /**
     * Rapport des services sur une période
     */
    public function serviceReport(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth());
        $endDate = $request->get('end_date', now()->endOfMonth());
        $serviceType = $request->get('service_type');

        if (is_string($startDate)) {
            $startDate = Carbon::parse($startDate);
        }
        if (is_string($endDate)) {
            $endDate = Carbon::parse($endDate);
        }

        $query = StockMovement::with(['product'])
            ->where('movement_type', 'service')
            ->whereBetween('movement_date', [$startDate, $endDate]);

        if ($serviceType) {
            $query->where('service_type', $serviceType);
        }

        $services = $query->orderBy('movement_date')->get();

        $stats = $services->groupBy('service_type')->map(function($items, $key) {
            return [
                'count' => $items->count(),
                'total_quantity' => $items->sum('quantity'),
                'services' => $items,
                'type' => $key,
                'label' => StockMovement::SERVICE_TYPES_SIMPLE[$key] ?? $key
            ];
        });

        return view('stock.services-report', compact('services', 'stats', 'startDate', 'endDate'));
    }

    /**
     * Exporter la fiche journalière en CSV
     */
    public function export($date = null)
    {
        $date = $date ? Carbon::parse($date) : today();

        $entries = StockMovement::with(['product', 'supplier'])
            ->whereDate('movement_date', $date)
            ->where('type', 'IN')
            ->get();

        $exits = StockMovement::with(['product', 'supplier'])
            ->whereDate('movement_date', $date)
            ->where('type', 'OUT')
            ->get();

        $services = StockMovement::with(['product'])
            ->whereDate('movement_date', $date)
            ->where('movement_type', 'service')
            ->get();

        $filename = 'fiche_journaliere_' . $date->format('Y-m-d') . '.csv';
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // En-têtes
        fputcsv($handle, ['FICHE JOURNALIERE DU ' . $date->format('d/m/Y')]);
        fputcsv($handle, []);

        // Entrées
        fputcsv($handle, ['ENTREES']);
        fputcsv($handle, ['Produit', 'Quantité', 'Fournisseur', 'Document', 'Prix', 'Total']);
        foreach ($entries as $entry) {
            fputcsv($handle, [
                $entry->product->designation ?? 'N/A',
                $entry->quantity,
                $entry->supplier->name ?? $entry->supplier_name ?? 'N/A',
                $entry->document_ref,
                $entry->unit_price ? number_format($entry->unit_price, 2) . ' DA' : '-',
                $entry->total_price ? number_format($entry->total_price, 2) . ' DA' : '-'
            ]);
        }

        fputcsv($handle, []);

        // Sorties
        fputcsv($handle, ['SORTIES']);
        fputcsv($handle, ['Produit', 'Quantité', 'Destination', 'Document']);
        foreach ($exits as $exit) {
            fputcsv($handle, [
                $exit->product->designation ?? 'N/A',
                $exit->quantity,
                $exit->customer ?? $exit->service_destination ?? 'N/A',
                $exit->document_ref
            ]);
        }

        fputcsv($handle, []);

        // Services
        fputcsv($handle, ['SERVICES']);
        fputcsv($handle, ['Service', 'Type', 'Destination', 'Quantité', 'Requérant']);
        foreach ($services as $service) {
            fputcsv($handle, [
                $service->service_name ?? 'Service',
                StockMovement::SERVICE_TYPES_SIMPLE[$service->service_type] ?? $service->service_type,
                $service->service_destination,
                $service->quantity,
                $service->requester_name
            ]);
        }

        fclose($handle);
        exit;
    }

    /**
     * Obtenir les statistiques pour l'API
     */
    public function getStats($date = null)
    {
        $date = $date ? Carbon::parse($date) : today();

        $entries = StockMovement::whereDate('movement_date', $date)
            ->where('type', 'IN')
            ->count();

        $exits = StockMovement::whereDate('movement_date', $date)
            ->where('type', 'OUT')
            ->count();

        $services = StockMovement::whereDate('movement_date', $date)
            ->where('movement_type', 'service')
            ->count();

        return response()->json([
            'date' => $date->format('Y-m-d'),
            'entries' => $entries,
            'exits' => $exits,
            'services' => $services,
            'total_entries' => StockMovement::whereDate('movement_date', $date)
                ->where('type', 'IN')->sum('quantity'),
            'total_exits' => StockMovement::whereDate('movement_date', $date)
                ->where('type', 'OUT')->sum('quantity'),
        ]);
    }

    /**
     * Calculer le stock initial à une date donnée
     */
    private function getInitialStock($date)
    {
        // Cette méthode devrait calculer le stock au début de la journée
        // Vous pouvez l'implémenter selon votre logique métier
        return 0;
    }
}
