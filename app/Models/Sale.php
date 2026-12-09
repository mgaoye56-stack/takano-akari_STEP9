<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'quantity',
    ];

    // 購入したユーザ
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // 購入された商品
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}