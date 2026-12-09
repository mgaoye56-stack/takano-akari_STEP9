<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PurchaseRequest;
use App\Models\Product;
use App\Models\Sale;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PurchaseController extends Controller
{
    // APIで商品を購入する
    public function store(PurchaseRequest $request, $id)
    {
        $sale = DB::transaction(function () use ($request, $id) {

            // 商品を取得してロック
            $product = Product::where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = $request->quantity;

            // 自分の商品は購入できない
            if ((int) $product->user_id === (int) auth()->id()) {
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

            // 在庫を減らす
            $product->stock -= $quantity;
            $product->save();

            // 購入履歴を登録
            return Sale::create([
                'user_id' => auth()->id(),
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        });

        return response()->json([
            'message' => '購入が完了しました。',
            'sale' => $sale,
        ], 201);
    }
}