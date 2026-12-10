<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Company;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Requests\PurchaseRequest;

class ProductController extends Controller
{
    public function index (Request $request)
    {
        // 検索条件を取得
        $keyword = $request->input('keyword');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
    
        // 商品を検索
        $excludeUserId = auth()->id();

        $products = Product::searchProducts(
            $keyword,
            $minPrice,
            $maxPrice,
            $excludeUserId
        );
    
        // Ajax検索の場合は商品一覧だけを返す
        if ($request->ajax()) {
        return view('partials.product_list', compact('products'));
        }

        // 通常アクセスの場合は商品一覧画面全体を返す
        return view('home', compact('products', 'keyword', 'minPrice', 'maxPrice'));
        }

        public function show($productId)
        {
            $product = Product::findProduct($productId);
        
            return view('detail', compact('product'));
        }

public function myShow($productId)
{
    $product = Product::findUserProduct($productId, auth()->id());

    return view('my_product_detail', compact('product'));
}

public function purchase($productId)
{
    $product = Product::findProduct($productId);

    if ((int) $product->user_id === (int) auth()->id()) {
        abort(403);
    }

    return view('purchase', compact('product'));
}


public function processPurchase(PurchaseRequest $request, $productId)
{
    // Modelを呼び出して購入処理を実行
    Product::purchaseProduct(
        $productId,
        $request->quantity,
        auth()->id()
    );

    return redirect('/')
        ->with('success', '購入が完了しました。');
}

public function create()
{
    $companies = Company::getAllCompanies();

    return view('product_create', compact('companies'));
}

public function edit($productId)
{
    $product = Product::findUserProduct($productId, auth()->id());
    $companies = Company::getAllCompanies();

    return view('product_edit', compact('product', 'companies'));
}

public function update(UpdateProductRequest $request, $productId)
{
    // ログイン中のユーザ自身の商品を取得
    $product = Product::findUserProduct($productId, auth()->id());

    // 更新する商品情報をまとめる
    $productData = [
        'product_name' => $request->product_name,
        'company_id' => $request->company_id,
        'description' => $request->description,
        'price' => $request->price,
        'stock' => $request->stock,
    ];

    // 新しい画像が選択されている場合だけ保存
    if ($request->hasFile('img_path')) {
        $imagePath = $request->file('img_path')->store('products', 'public');
        $productData['img_path'] = '/storage/' . $imagePath;
    }

    // Modelを呼び出して商品情報を更新
    $product->updateProduct($productData);

    return redirect('/mypage/products/' . $productId)
        ->with('success', '商品を更新しました。');
}

public function store(StoreProductRequest $request)
{
    // 商品画像を保存
    $imagePath = $request->file('img_path')->store('products', 'public');

    // 商品を登録
    Product::createProduct([
    'product_name' => $request->product_name,
    'company_id' => $request->company_id,
    'description' => $request->description,
    'img_path' => '/storage/' . $imagePath,
    'price' => $request->price,
    'stock' => $request->stock,
    'user_id' => auth()->id(),
]);

    return redirect('/')
        ->with('success', '商品を登録しました。');
}
    // 商品削除
    public function destroy($productId)
    {
        $product = Product::findUserProduct($productId, auth()->id());

        $product->deleteProduct();

        return redirect('/mypage')->with('success', '商品を削除しました。');
}
}
