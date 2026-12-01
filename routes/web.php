<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

　// 商品一覧
Route::get('/', [ProductController::class, 'index']);

　// お問い合わせフォームから商品一覧
Route::get('/contact', [ProductController::class, 'index']);

 // 購入ボタンから商品一覧
Route::get('/purchase', [ProductController::class, 'index']);

// ログイン画面から商品一覧
Route::get('/login', [ProductController::class, 'index']);

//商品一覧から商品詳細
Route::get('/product/{id}', [ProductController::class, 'show']);

public function show($id)
{
    $product = Product::findOrFail($id);

    return view('detail', compact('product'));
}

// 購入画面から商品詳細
Route::get('/purchase/{id}', [ProductController::class, 'show']);

// 購入画面から商品一覧
Route::get('/purchase/home', [ProductController::class, 'index']);

// 新規ユーザ登録からログイン画面
Route::get('/register/login', function() {
    return redirect('/login');
});