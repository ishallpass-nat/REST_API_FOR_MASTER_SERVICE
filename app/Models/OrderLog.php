<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class OrderLog extends Model
{
    protected $fillable = [
        'order_id',
        'activity',
        'performed_by'
    ];
    public function order(): BelongsTo{
        return $this->belongsTo(Order::class);

    }
    public function performer():belongsTo{
        return $this->belongsTo(User::class, 'performed_by');
    }
    public function logs(): HasMany{
        return $this->hasMany(OrderLog::class);
    }
}
