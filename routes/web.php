<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MyPageController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LikeController;
use App\Http\Controllers\ContactController;

// 商品一覧
Route::get('/', [ProductController::class, 'index']);

// お問い合わせフォーム
Route::get('/contact', function () {
    return view('contact');
});

// お問い合わせ送信処理
Route::post('/contact', [ContactController::class, 'store']);

// 購入ボタンから商品一覧
Route::get('/purchase', [ProductController::class, 'index']);

// ログイン画面
Route::get('/login', [LoginController::class, 'show'])->name('login');

// ログイン処理
Route::post('/login', [LoginController::class, 'login']);

// ログアウト処理
Route::post('/logout', [LoginController::class, 'logout']);

// 購入画面から商品一覧
Route::get('/purchase/home', [ProductController::class, 'index']);

// 購入画面から商品詳細
Route::get('/purchase/{id}', [ProductController::class, 'purchase'])->middleware('auth');

// 購入処理
Route::post('/purchase/{id}', [ProductController::class, 'processPurchase'])->middleware('auth');

// 新規ユーザ登録からログイン画面
Route::get('/register/login', function() {
    return redirect('/login');
    });

// マイページ
Route::get('/mypage' , [MyPageController::class, 'index'])->middleware('auth');

// 商品新規登録
Route::get('/product/create', [ProductController::class, 'create'])->middleware('auth');

// 商品登録処理
Route::post('/product/store', [ProductController::class, 'store'])->middleware('auth');

//商品一覧から商品詳細
Route::get('/product/{id}', [ProductController::class, 'show']);


// 商品編集
Route::get('/mypage/products/{id}/edit', [ProductController::class, 'edit'])->middleware('auth');

// 商品更新処理
Route::put('/mypage/products/{id}', [ProductController::class, 'update'])->middleware('auth');

// アカウント編集
Route::get('/mypage/account/edit', [AccountController::class, 'edit'])->middleware('auth');

// アカウント編集処理
Route::post('/mypage/account/update', [AccountController::class, 'update'])->middleware('auth');

// 商品削除
Route::delete('/mypage/products/{id}', [ProductController::class, 'destroy'])
    ->middleware('auth');
    
// 出品商品詳細
Route::get('/mypage/products/{id}', [ProductController::class, 'myShow'])->middleware('auth');

// 新規登録画面
Route::get('/register', function () {
    return view('register');
});

// 新規登録処理
Route::post('/register', [RegisterController::class, 'store']);

// いいねボタン処理
Route::post('/product/{id}/like', [LikeController::class, 'toggle'])
    ->middleware('auth');