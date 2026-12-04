<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'category_id',
        'subcategory_id',
        'name',
        'manufacturer',
        'image',
        'composition',
        'description',
        'price',
        'stock',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function subcategory(): BelongsTo
    {
        return $this->belongsTo(Subcategory::class);
    }

    public function getImageUrlAttribute(): string
    {
        return asset('images/products/'.$this->image);
    }

    public function stockForSize(int $sizeId): int
    {
        $stock = $this->stock ?? [];

        return (int) ($stock[$sizeId] ?? $stock[(string) $sizeId] ?? 0);
    }

    public function setStockForSize(int $sizeId, int $quantity): void
    {
        $stock = $this->stock ?? [];
        $stock[$sizeId] = max(0, $quantity);
        $this->stock = $stock;
    }

    public function getTotalStockAttribute(): int
    {
        return (int) array_sum(array_map('intval', $this->stock ?? []));
    }

    public function getIsLowStockAttribute(): bool
    {
        return $this->total_stock <= 3;
    }
}
