<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    protected $primaryKey = 'po_id';

    protected $fillable = [
        'request_id',
        'approved_by',
        'budget',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'request_id' => 'int',
            'approved_by' => 'int',
            'budget' => 'decimal:2',
        ];
    }

    public function purchaseRequest()
    {
        return $this->belongsTo(PurchaseRequest::class, 'request_id', 'request_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by', 'user_id');
    }

    public function items()
    {
        return $this->hasMany(PurchaseOrderItem::class, 'po_id', 'po_id');
    }

    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class, 'entity_id', 'po_id')
            ->where('entity_type', 'PurchaseOrder')
            ->orderByDesc('created_at');
    }
}
