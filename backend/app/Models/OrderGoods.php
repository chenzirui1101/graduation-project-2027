<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderGoods extends Model
{
    protected $table = 'order_goods';

    protected $fillable = [
        'order_id',
        'goods_id',
        'name',
        'image',
        'price',
        'count',
    ];

    protected $casts = [
        'price' => 'float',
        'count' => 'integer',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function goods(): BelongsTo
    {
        return $this->belongsTo(Goods::class);
    }
}
