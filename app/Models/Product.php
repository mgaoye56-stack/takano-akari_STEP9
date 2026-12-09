<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    protected $fillable = [
        'user_id',
        'company_id',
        'product_name',
        'price',
        'stock',
        'description',
        'img_path',
    ];

    // 出品者
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // 会社
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    // 売上・購入履歴
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    // いいね
    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }
}
