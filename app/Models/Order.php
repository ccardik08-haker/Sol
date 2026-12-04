<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'order_date',
        'status',
        'total',
        'items',
    ];

    protected function casts(): array
    {
        return [
            'order_date' => 'date',
            'total' => 'decimal:2',
            'items' => 'array',
        ];
    }

    public const STATUSES = [
        'new' => 'Новый',
        'processing' => 'В работе',
        'completed' => 'Выполнен',
        'cancelled' => 'Отменён',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getItemsCountAttribute(): int
    {
        return count($this->items ?? []);
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    public function getStatusClassAttribute(): string
    {
        return match ($this->status) {
            'new' => 'status-new',
            'processing' => 'status-processing',
            'completed' => 'status-completed',
            'cancelled' => 'status-cancelled',
            default => 'status-new',
        };
    }
}
