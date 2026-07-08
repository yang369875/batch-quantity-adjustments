<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdjustmentReason extends Model
{
    protected $fillable = [
        'code',
        'name',
        'is_active',
        'applies_to_inventory_adjustments',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'applies_to_inventory_adjustments' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function inventoryAdjustments(): HasMany
    {
        return $this->hasMany(InventoryAdjustment::class);
    }

    public function scopeActiveInventory(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where('applies_to_inventory_adjustments', true);
    }
}
