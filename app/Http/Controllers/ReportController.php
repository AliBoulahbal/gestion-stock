<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function stockReport(Request $request)
    {
        $products = Product::with('movements')->get();

        if ($request->has('export') && $request->export == 'pdf') {
            return $this->exportStockReport($products);
        }

        return view('reports.stock', compact('products'));
    }

    public function movementsReport(Request $request)
    {
        $query = StockMovement::with('product');

        if ($request->filled('date_from')) {
            $query->where('movement_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('movement_date', '<=', $request->date_to);
        }

        if ($request->filled('product_id')) {
            $query->where('product_id', $request->product_id);
        }

        $movements = $query->orderBy('movement_date', 'desc')->get();

        if ($request->has('export') && $request->export == 'pdf') {
            return $this->exportMovementsReport($movements);
        }

        $products = Product::all();
        return view('reports.movements', compact('movements', 'products'));
    }

    private function exportStockReport($products)
    {
        $pdf = Pdf::loadView('reports.pdf.stock', compact('products'));
        return $pdf->download('rapport-stock-' . now()->format('Y-m-d') . '.pdf');
    }

    private function exportMovementsReport($movements)
    {
        $pdf = Pdf::loadView('reports.pdf.movements', compact('movements'));
        return $pdf->download('mouvements-' . now()->format('Y-m-d') . '.pdf');
    }
}
