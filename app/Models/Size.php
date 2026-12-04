<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Size extends Model
{
    protected $fillable = [
        'value',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:1',
        ];
    }

    public function getLabelAttribute(): string
    {
        return rtrim(rtrim((string) $this->value, '0'), '.');
    }
}
