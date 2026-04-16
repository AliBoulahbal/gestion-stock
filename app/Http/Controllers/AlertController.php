<?php

namespace App\Http\Controllers;

use App\Models\Alert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AlertController extends Controller
{
    /**
     * Afficher la liste des alertes
     */
    public function index()
    {
        $alerts = Alert::with('product')
            ->latest()
            ->paginate(20);

        $stats = [
            'total' => Alert::count(),
            'unread' => Alert::where('is_read', false)->count(),
            'unresolved' => Alert::where('is_resolved', false)->count(),
            'low_stock' => Alert::where('type', 'low_stock')->count(),
        ];

        return view('alerts.index', compact('alerts', 'stats'));
    }

    /**
     * Marquer une alerte comme lue
     */
    public function markAsRead(Alert $alert)
    {
        $alert->update(['is_read' => true]);

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Alerte marquée comme lue');
    }

    /**
     * Marquer une alerte comme résolue
     */
    public function markAsResolved(Alert $alert)
    {
        $alert->update([
            'is_read' => true,
            'is_resolved' => true
        ]);

        if (request()->ajax()) {
            return response()->json(['success' => true]);
        }

        return back()->with('success', 'Alerte marquée comme résolue');
    }

    /**
     * Marquer toutes les alertes comme lues
     */
    public function markAllAsRead()
    {
        Alert::where('is_read', false)->update(['is_read' => true]);

        if (request()->ajax()) {
            return response()->json(['success' => true, 'count' => 0]);
        }

        return back()->with('success', 'Toutes les alertes ont été marquées comme lues');
    }

    /**
     * Marquer toutes les alertes comme résolues
     */
    public function markAllAsResolved()
    {
        Alert::where('is_resolved', false)->update([
            'is_read' => true,
            'is_resolved' => true
        ]);

        return back()->with('success', 'Toutes les alertes ont été marquées comme résolues');
    }

    /**
     * Supprimer une alerte
     */
    public function destroy(Alert $alert)
    {
        $alert->delete();

        return back()->with('success', 'Alerte supprimée avec succès');
    }

    /**
     * Supprimer toutes les alertes résolues
     */
    public function clearResolved()
    {
        Alert::where('is_resolved', true)->delete();

        return back()->with('success', 'Alertes résolues supprimées avec succès');
    }

    /**
     * Exporter la liste des alertes
     */
    public function exportList()
    {
        $alerts = Alert::with('product')->get();

        $filename = 'alertes_' . now()->format('Y-m-d_His') . '.csv';
        $handle = fopen('php://output', 'w');

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // En-têtes CSV
        fputcsv($handle, [
            'ID',
            'Type',
            'Message',
            'Produit',
            'SKU',
            'Lu',
            'Résolu',
            'Date création'
        ]);

        foreach ($alerts as $alert) {
            fputcsv($handle, [
                $alert->id,
                $alert->type == 'low_stock' ? 'Stock bas' : $alert->type,
                $alert->message,
                $alert->product->designation ?? 'N/A',
                $alert->product->sku ?? 'N/A',
                $alert->is_read ? 'Oui' : 'Non',
                $alert->is_resolved ? 'Oui' : 'Non',
                $alert->created_at->format('d/m/Y H:i')
            ]);
        }

        fclose($handle);
        exit;
    }

    /**
     * Obtenir les statistiques des alertes (pour API)
     */
    public function statistics()
    {
        return response()->json([
            'total' => Alert::count(),
            'unread' => Alert::where('is_read', false)->count(),
            'unresolved' => Alert::where('is_resolved', false)->count(),
            'by_type' => Alert::select('type', DB::raw('count(*) as total'))
                ->groupBy('type')
                ->get()
        ]);
    }

    /**
     * Résolution rapide d'une alerte (pour AJAX)
     */
    public function quickResolve(Alert $alert)
    {
        $alert->update([
            'is_read' => true,
            'is_resolved' => true
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Alerte résolue'
        ]);
    }
}
