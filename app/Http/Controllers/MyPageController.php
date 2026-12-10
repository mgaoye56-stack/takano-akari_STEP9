<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class MyPageController extends Controller
{
    public function index()
    {
        // ログイン中のユーザを取得
        $user = Auth::user();

        // Modelから出品商品を取得
        $products = $user->getMyProducts();

        // Modelから購入履歴を取得
        $purchases = $user->getPurchaseHistory();

        return view('mypage', compact('user', 'products', 'purchases'));
    }
}