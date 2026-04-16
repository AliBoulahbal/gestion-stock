<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    protected $fillable = [
        'product_id',
        'physical_quantity',
        'theoretical_quantity',
        'difference',
        'remarks',
        'inventory_date',
        'created_by'
    ];

    protected $casts = [
        'inventory_date' => 'date'
    ];

    protected static function booted()
    {
        static::creating(function ($inventory) {
            $inventory->created_by = auth()->user()->name ?? 'System';
            $inventory->theoretical_quantity = $inventory->product->current_stock;
            $inventory->difference = $inventory->physical_quantity - $inventory->theoretical_quantity;
        });

        static::created(function ($inventory) {
            // Créer un mouvement d'ajustement si nécessaire
            if ($inventory->difference != 0) {
                $inventory->product->movements()->create([
                    'type' => $inventory->difference > 0 ? 'IN' : 'OUT',
                    'quantity' => abs($inventory->difference),
                    'document_ref' => 'INV-' . $inventory->id,
                    'movement_date' => $inventory->inventory_date,
                    'remarks' => "Ajustement d'inventaire: " . $inventory->remarks
                ]);
            }
        });
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
