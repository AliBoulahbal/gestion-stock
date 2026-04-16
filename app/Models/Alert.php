<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alert extends Model
{
    protected $fillable = [
        'product_id',
        'type',
        'message',
        'is_read',
        'is_resolved'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_resolved' => 'boolean'
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeUnresolved($query)
    {
        return $query->where('is_resolved', false);
    }

    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }

    public function markAsResolved()
    {
        $this->update(['is_resolved' => true, 'is_read' => true]);
    }
}
