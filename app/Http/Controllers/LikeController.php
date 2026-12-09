<?php

namespace App\Http\Controllers;

use App\Models\Like;
use App\Models\Product;

class LikeController extends Controller
{
    // いいねの登録・解除
    public function toggle($id)
    {
        $product = Product::findOrFail($id);
        $user = auth()->user();

        $like = Like::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($like) {
            // すでにいいね済みなら解除
            $like->delete();
            $isLiked = false;
        } else {
            // まだならいいねを登録
            Like::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
            ]);

            $isLiked = true;
        }

        return response()->json([
            'isLiked' => $isLiked,
        ]);
    }
}