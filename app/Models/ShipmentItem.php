<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentItem extends Model
{
    protected $primaryKey = 'shipment_item_id';

    protected $fillable = [
        'shipment_id',
        'product_id',
        'quantity',
    ];

    protected function casts(): array
    {
        return [
            'shipment_id' => 'int',
            'product_id' => 'int',
            'quantity' => 'int',
        ];
    }

    public function shipment()
    {
        return $this->belongsTo(Shipment::class, 'shipment_id', 'shipment_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}
