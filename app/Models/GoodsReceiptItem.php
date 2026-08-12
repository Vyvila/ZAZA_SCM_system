<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoodsReceiptItem extends Model
{
    protected $primaryKey = 'receipt_item_id';

    protected $fillable = [
        'receipt_id',
        'product_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'receipt_id' => 'int',
            'product_id' => 'int',
            'quantity' => 'int',
        ];
    }

    public function receipt()
    {
        return $this->belongsTo(GoodsReceipt::class, 'receipt_id', 'receipt_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}
