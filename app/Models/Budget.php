<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    protected $primaryKey = 'budget_id';

    protected $fillable = [
        'period',
        'allocated_amount',
        'used_amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'allocated_amount' => 'decimal:2',
            'used_amount' => 'decimal:2',
        ];
    }

    public function remaining(): float
    {
        return (float) $this->allocated_amount - (float) $this->used_amount;
    }

    public function hasAvailable(float $amount): bool
    {
        return $this->remaining() >= $amount;
    }
}
