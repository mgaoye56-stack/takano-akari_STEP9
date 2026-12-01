<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MyPageController;
use App\Http\Controllers\AccountController;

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

// 購入画面から商品一覧
Route::get('/purchase/home', [ProductController::class, 'index']);

// 購入画面から商品詳細
Route::get('/purchase/{id}', [ProductController::class, 'purchase']);

// 購入処理
Route::post('/purchase/{id}', [ProductController::class, 'processPurchase']);

// 新規ユーザ登録からログイン画面
Route::get('/register/login', function() {
    return redirect('/login');
    });

// マイページ
Route::get('/mypage' , [MyPageController::class, 'index']);

// 商品新規登録
Route::get('/product/create', [ProductController::class, 'create']);

// 商品登録処理
Route::post('/product/store', [ProductController::class, 'store']);

// 出品商品詳細
Route::get('/mypage/products/{id}', [ProductController::class, 'show']);

// 商品編集
Route::get('/mypage/products/{id}/edit', [ProductController::class, 'edit']);

// アカウント編集
Route::get('/mypage/account/edit', [AccountController::class, 'edit']);
