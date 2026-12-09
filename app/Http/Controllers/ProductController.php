<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Company;
use App\Models\Sale;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Http\Requests\PurchaseRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProductController extends Controller
{
    public function index (Request $request)
    {
        // 検索条件を取得
        $keyword = $request->input('keyword');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
    
        // 商品を検索
        $products = Product::when(auth()->check(), function ($query) {
            $query->where('user_id', '!=', auth()->id());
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
    
        // Ajax検索の場合は商品一覧だけを返す
        if ($request->ajax()) {
        return view('partials.product_list', compact('products'));
        }

        // 通常アクセスの場合は商品一覧画面全体を返す
        return view('home', compact('products', 'keyword', 'minPrice', 'maxPrice'));
        }

public function show($id)
{
    $product = Product::findOrFail($id);

    return view('detail', compact('product'));
}

public function myShow($id)
{
    $product = auth()->user()->products()->findOrFail($id);

    return view('my_product_detail', compact('product'));
}

public function purchase($id)
{
    $product = Product::findOrFail($id);

    if ((int) $product->user_id === (int) auth()->id()) {
        abort(403);
    }

    return view('purchase', compact('product'));
}


public function processPurchase(PurchaseRequest $request, $id)
{
    // 購入処理をまとめて実行
    DB::transaction(function () use ($request, $id) {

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
        Sale::create([
            'user_id' => auth()->id(),
            'product_id' => $product->id,
            'quantity' => $quantity,
        ]);
    });

    return redirect('/')
    ->with('success', '購入が完了しました。');
}

public function create()
{
    $companies = Company::orderBy('id', 'asc')->get();

    return view('product_create', compact('companies'));
}

public function edit($id)
{
    $product = auth()->user()->products()->findOrFail($id);
    $companies = Company::orderBy('id', 'asc')->get();

    return view('product_edit', compact('product', 'companies'));
}

public function update(UpdateProductRequest $request, $id)
{
    // ログイン中のユーザ自身の商品を取得
    $product = auth()->user()->products()->findOrFail($id);

    // 入力された商品情報を更新
    $product->product_name = $request->product_name;
    $product->company_id = $request->company_id;
    $product->description = $request->description;
    $product->price = $request->price;
    $product->stock = $request->stock;

    // 新しい画像が選択されている場合だけ保存
    if ($request->hasFile('img_path')) {
        $imagePath = $request->file('img_path')->store('products', 'public');

        $product->img_path = '/storage/' . $imagePath;
    }

    $product->save();

    return redirect('/mypage/products/' . $id)
        ->with('success', '商品を更新しました。');
}

public function store(StoreProductRequest $request)
{
    // 商品画像を保存
    $imagePath = $request->file('img_path')->store('products', 'public');

    // 商品を登録
    Product::create([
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
    public function destroy($id)
    {
        $product = auth()->user()->products()->findOrFail($id);

        $product->delete();

        return redirect('/mypage')->with('success', '商品を削除しました。');
}
}
