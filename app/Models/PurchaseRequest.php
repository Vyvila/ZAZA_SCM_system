<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseRequest extends Model
{
    protected $primaryKey = 'request_id';

    protected $fillable = [
        'requested_by',
        'request_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'request_date' => 'datetime',
        ];
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requested_by', 'user_id');
    }

    public function items()
    {
        return $this->hasMany(PurchaseRequestItem::class, 'request_id', 'request_id');
    }

    public function purchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::class, 'request_id', 'request_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'entity_id', 'request_id')
            ->where('entity_type', 'PurchaseRequest')
            ->orderByDesc('created_at');
    }
}
