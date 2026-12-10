<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GoodsImage extends Model
{
    protected $fillable = [
        'goods_id',
        'img',
        'sort',
    ];

    protected $casts = [
        'sort' => 'integer',
    ];

    public function goods(): BelongsTo
    {
        return $this->belongsTo(Goods::class);
    }
}
