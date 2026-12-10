<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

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

        // 商品一覧を検索
        public static function searchProducts($keyword, $minPrice, $maxPrice, $excludeUserId = null)
        {
            return self::when($excludeUserId !== null, function ($query) use ($excludeUserId) {
                $query->where('user_id', '!=', $excludeUserId);
            })
            ->when($keyword, function ($query, $keyword) {
                $query->where('product_name', 'like', '%' . $keyword . '%');
            })
            ->when($minPrice !== null && $minPrice !== '', function ($query) use ($minPrice) {
                $query->where('price', '>=', $minPrice);
            })
            ->when($maxPrice !== null && $maxPrice !== '', function ($query) use ($maxPrice) {
                $query->where('price', '<=', $maxPrice);
            })
            ->orderBy('id', 'asc')
            ->get();
        }

    // 商品を購入
    public static function purchaseProduct($productId, $quantity, $buyerId): Sale
    {
        return DB::transaction(function () use ($productId, $quantity, $buyerId) {

            // 商品を取得してロック
            $product = self::where('id', $productId)
                ->lockForUpdate()
                ->firstOrFail();

            // 自分の商品は購入できない
            if ((int) $product->user_id === (int) $buyerId) {
                throw ValidationException::withMessages([
                    'product' => '自分の商品は購入できません。',
                ]);
            }

            // 在庫数を確認
            if ($quantity > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => '在庫数が不足しています。',
                ]);
            }

            // 在庫を減らして保存
            $product->stock -= $quantity;
            $product->save();

            // 購入履歴を登録して返す
            return Sale::create([
                'user_id' => $buyerId,
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        });
    }

    // 商品を新規登録
    public static function createProduct(array $productData): Product
    {
        return self::create($productData);
    }

    // 商品情報を更新
    public function updateProduct(array $productData): bool
    {
        return $this->update($productData);
    }

    // 商品を削除
    public function deleteProduct(): bool
    {
        return $this->delete();
    }
        // 商品IDから商品を取得
        public static function findProduct($productId): Product
        {
            return self::findOrFail($productId);
        }
    
        // ログイン中のユーザが出品した商品を取得
        public static function findUserProduct($productId, $userId): Product
        {
            return self::where('id', $productId)
                ->where('user_id', $userId)
                ->firstOrFail();
        }
}
