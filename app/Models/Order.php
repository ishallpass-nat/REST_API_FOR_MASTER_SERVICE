<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Order extends Model
{
    protected $fillable = [
        'customer_id',
        'order_number',
        'service_id',
        'order_date',
        'total',
        'status',
        'approved_by',
        'approved_at'
    ];
    public function customer(): BelongsTo{
        return $this->belongsTo(Customer::class);

    }
    public function approver(): BelongsTo{
        return $this->belongsTo(User::class, 'approved_by');

    }
    public static function requiresApproval(float $total): bool{
        return $total >= 1000000;

    }
}
