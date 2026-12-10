<?php

namespace App\Http\Controllers;

use App\Models\Like;

class LikeController extends Controller
{
    // いいねの登録・解除
    public function toggle($productId)
    {
        // Modelを呼び出していいね処理を実行
        $isLiked = Like::toggleLike($productId, auth()->id());

        return response()->json([
            'isLiked' => $isLiked,
        ]);
    }
}