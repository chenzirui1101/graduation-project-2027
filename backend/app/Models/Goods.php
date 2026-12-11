<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Goods extends Model
{
    use SoftDeletes;

    protected $table = 'goods';

    protected $fillable = [
        'category_id',
        'name',
        'image',
        'price',
        'num',
        'sales',
        'content',
        'is_on_sale',
        'sort',
    ];

    protected $casts = [
        'price' => 'float',
        'num' => 'integer',
        'sales' => 'integer',
        'is_on_sale' => 'boolean',
        'sort' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function album(): HasMany
    {
        return $this->hasMany(GoodsImage::class)->orderBy('sort');
    }
}
