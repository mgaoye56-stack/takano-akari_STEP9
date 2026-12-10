<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Like extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
    ];

    // いいねしたユーザ
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // いいねされた商品
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
    // いいねの登録・解除
    public static function toggleLike($productId, $userId): bool
    {
        // 商品が存在するか確認
        $product = Product::findOrFail($productId);

        // ログイン中のユーザが商品にいいねしているか確認
        $like = self::where('user_id', $userId)
            ->where('product_id', $product->id)
            ->first();

        if ($like) {
            // すでにいいね済みなら解除
            $like->delete();

            return false;
        }

        // まだならいいねを登録
        self::create([
            'user_id' => $userId,
            'product_id' => $product->id,
        ]);

        return true;
    }
}
