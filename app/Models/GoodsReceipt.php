<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoodsReceipt extends Model
{
    protected $primaryKey = 'receipt_id';

    protected $fillable = [
        'po_id',
        'received_by',
        'date',
    ];

    protected function casts(): array
    {
        return [
            'po_id' => 'int',
            'received_by' => 'int',
            'date' => 'datetime',
        ];
    }

    public function purchaseOrder()
    {
        return $this->belongsTo(PurchaseOrder::class, 'po_id', 'po_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by', 'user_id');
    }

    public function items()
    {
        return $this->hasMany(GoodsReceiptItem::class, 'receipt_id', 'receipt_id');
    }
}
