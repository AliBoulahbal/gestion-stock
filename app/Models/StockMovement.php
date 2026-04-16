<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = [
        'product_id',
        'movement_type',
        'service_type',
        'type',
        'quantity',
        'unit_price',
        'total_price',
        'document_ref',
        'movement_date',
        'remarks',
        'supplier_id',
        'customer',
        'service_name',
        'service_description',
        'service_destination',
        'requester_name',
        'approved_by',
        'created_by'
    ];

    protected $casts = [
        'movement_date' => 'date',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2'
    ];

    // Types de mouvements
    const MOVEMENT_TYPES = [
        'stock' => 'Mouvement de stock',
        'service' => 'Prestation de service'
    ];

    // Types de services disponibles (bilingue)
    const SERVICE_TYPES = [
        'hebergement' => [
            'ar' => 'خدمات الإيواء',
            'fr' => 'Hébergement'
        ],
        'restauration' => [
            'ar' => 'خدمات التموين',
            'fr' => 'Restauration'
        ],
        'administration' => [
            'ar' => 'الإدارة',
            'fr' => 'Administration'
        ],
        'maintenance' => [
            'ar' => 'الصيانة',
            'fr' => 'Maintenance'
        ],
        'transport' => [
            'ar' => 'النقل',
            'fr' => 'Transport'
        ],
        'nettoyage' => [
            'ar' => 'التنظيف',
            'fr' => 'Nettoyage'
        ],
        'securite' => [
            'ar' => 'الأمن',
            'fr' => 'Sécurité'
        ],
        'autre' => [
            'ar' => 'أخرى',
            'fr' => 'Autre'
        ]
    ];

    // Types de services (version simplifiée pour les selects)
    const SERVICE_TYPES_SIMPLE = [
        'hebergement' => 'خدمات الإيواء - Hébergement',
        'restauration' => 'خدمات التموين - Restauration',
        'administration' => 'الإدارة - Administration',
        'maintenance' => 'الصيانة - Maintenance',
        'transport' => 'النقل - Transport',
        'nettoyage' => 'التنظيف - Nettoyage',
        'securite' => 'الأمن - Sécurité',
        'autre' => 'أخرى - Autre'
    ];

    /**
     * Relations
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Scopes
     */
    public function scopeIn($query)
    {
        return $query->where('type', 'IN');
    }

    public function scopeOut($query)
    {
        return $query->where('type', 'OUT');
    }

    public function scopeStockMovements($query)
    {
        return $query->where('movement_type', 'stock');
    }

    public function scopeServiceMovements($query)
    {
        return $query->where('movement_type', 'service');
    }

    public function scopeByServiceType($query, $type)
    {
        return $query->where('service_type', $type);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('movement_date', [$startDate, $endDate]);
    }

    public function scopeToday($query)
    {
        return $query->whereDate('movement_date', today());
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('movement_date', now()->month)
                     ->whereYear('movement_date', now()->year);
    }

    /**
     * Accessors
     */
    public function getServiceTypeLabelAttribute(): string
    {
        return self::SERVICE_TYPES_SIMPLE[$this->service_type] ?? $this->service_type;
    }

    public function getServiceTypeArAttribute(): string
    {
        return self::SERVICE_TYPES[$this->service_type]['ar'] ?? $this->service_type;
    }

    public function getServiceTypeFrAttribute(): string
    {
        return self::SERVICE_TYPES[$this->service_type]['fr'] ?? $this->service_type;
    }

    public function getMovementTypeLabelAttribute(): string
    {
        return self::MOVEMENT_TYPES[$this->movement_type] ?? $this->movement_type;
    }

    public function getFormattedTotalPriceAttribute(): string
    {
        return number_format($this->total_price ?? 0, 2) . ' DA';
    }

    public function getFormattedDateAttribute(): string
    {
        return $this->movement_date->format('d/m/Y');
    }

    public function getArabicDateAttribute(): string
    {
        return $this->movement_date->format('Y/m/d');
    }

    public function getIsServiceAttribute(): bool
    {
        return $this->movement_type === 'service';
    }

    public function getIsStockAttribute(): bool
    {
        return $this->movement_type === 'stock';
    }
}
