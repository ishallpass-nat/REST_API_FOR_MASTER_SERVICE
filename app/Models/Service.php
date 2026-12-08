<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Service extends Model
{
    protected $fillable = [
            'name',
            'description',
            'price',
            'duration_days',
            'status'

    ];
    public function orders(): HasMany{
        return $this->hasMany(Order::class);

}
}