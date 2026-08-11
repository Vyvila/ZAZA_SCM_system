<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    protected $primaryKey = 'shipment_id';

    protected $fillable = [
        'created_by',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'created_by' => 'int',
        ];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }

    public function items()
    {
        return $this->hasMany(ShipmentItem::class, 'shipment_id', 'shipment_id');
    }
}
