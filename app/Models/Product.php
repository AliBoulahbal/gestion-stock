<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'designation',
        'sku',
        'unit',
        'min_stock',
        'purchase_price',
        'selling_price',
        'category_id',
        'supplier_id',
        'brand',
        'sub_category',
        'description',
        'location',
        'is_active'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'purchase_price' => 'decimal:2',
        'selling_price' => 'decimal:2'
    ];

    /**
     * Relations
     */
    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class)->orderBy('movement_date', 'desc');
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    public function alerts(): HasMany
    {
        return $this->hasMany(Alert::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Accessors
     */
    public function getCurrentStockAttribute(): int
    {
        $in = $this->movements()->where('type', 'IN')->sum('quantity');
        $out = $this->movements()->where('type', 'OUT')->sum('quantity');
        return $in - $out;
    }

    public function getStockValueAttribute(): float
    {
        return $this->current_stock * ($this->purchase_price ?? 0);
    }

    public function getFormattedStockValueAttribute(): string
    {
        return number_format($this->stock_value, 2) . ' DA';
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->current_stock <= $this->min_stock;
    }

    public function getMovementCountAttribute(): int
    {
        return $this->movements()->count();
    }

    public function getCategoryNameAttribute(): string
    {
        return $this->category->name ?? $this->category ?? 'Non catégorisé';
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeLowStock($query)
    {
        return $query->whereRaw('(SELECT COALESCE(SUM(CASE WHEN type = "IN" THEN quantity ELSE -quantity END), 0)
                                 FROM stock_movements WHERE product_id = products.id) <= min_stock');
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeBySupplier($query, $supplierId)
    {
        return $query->where('supplier_id', $supplierId);
    }

    public function scopeByBrand($query, $brand)
    {
        return $query->where('brand', $brand);
    }
}
