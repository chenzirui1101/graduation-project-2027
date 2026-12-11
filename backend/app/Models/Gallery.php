<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'name',
        'path',
        'size',
        'mime',
        'admin_id',
    ];

    protected $casts = [
        'size' => 'integer',
    ];
}
