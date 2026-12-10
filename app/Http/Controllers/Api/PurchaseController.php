<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PurchaseRequest;
use App\Models\Product;

class PurchaseController extends Controller
{
    // APIで商品を購入する
    public function store(PurchaseRequest $request, $productId)
    {
        // Modelを呼び出して購入処理を実行
        $sale = Product::purchaseProduct(
            $productId,
            $request->quantity,
            auth()->id()
        );

        // 購入結果を返す
        return response()->json([
            'message' => '購入が完了しました。',
            'sale' => $sale,
        ], 201);
    }
}