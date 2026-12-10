<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_no',
        'user_id',
        'price',
        'note',
        'address_name',
        'address_tel',
        'address_area',
        'address_detail',
        'is_pay',
        'is_cancel',
        'pay_time',
    ];

    protected $casts = [
        'price' => 'float',
        'is_pay' => 'boolean',
        'is_cancel' => 'boolean',
        'pay_time' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderGoods::class);
    }
}
