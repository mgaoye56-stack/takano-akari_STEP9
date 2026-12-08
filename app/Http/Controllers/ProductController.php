<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index (Request $request)
    {   // 検索条件を取得
        $keyword = $request->input('keyword');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');

        // 商品を検索
        $products = Product::when($keyword, function ($query, $keyword) {
            $query->where('name', 'like', '%' . $keyword . '%');
        })
        ->when($minPrice !== null && $minPrice !== '', function ($query) use ($minPrice) {
            $query->where('price', '>=', $minPrice);
        })
    ->when($maxPrice !== null && $maxPrice !== '', function ($query) use ($maxPrice) {
        $query->where('price', '<=', $maxPrice);
    })
    ->orderBy('id', 'asc')
    ->get();

        return view('home', compact('products', 'keyword', 'minPrice', 'maxPrice'));
    }

public function show($id)
{
    $product = Product::findOrFail($id);

    return view('detail', compact('product'));
}

public function myShow($id)
{
    $product = Product::findOrFail($id);

    return view('my_product_detail', compact('product'));
}

public function purchase($id)
{
    $product = Product::findOrFail($id);

    return view('purchase', compact('product'));
}

public function processPurchase(Request $request, $id)
{
    $product = Product::findOrFail($id);

    $request->validate([
        'quantity' => 'required|integer|min:1|max:' . $product->stock,
    ]);

    $quantity = $request->input('quantity');

    $product->stock -= $quantity;
    $product->save();

    Purchase::create([
        'user_id' => auth()->id(),
        'product_id' => $product->id,
        'product_name' => $product->name,
        'product_description' => $product->description,
        'quantity' => $quantity,
        'price' => $product->price,
    ]);

    return redirect('/purchase/' . $id)
        ->with('success', '購入が完了しました。');
}

public function create()
{
    return view('product_create');
}

public function edit($id)
{
    $product = Product::findOrFail($id);

    return view('product_edit', compact('product'));
}

public function update(Request $request, $id)
{
    $product = Product::findOrFail($id);

    // 入力内容を確認
    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'company' => 'required|string|max:255',
        'image' => 'nullable|image',
        'price' => 'required|integer|min:1',
        'stock' => 'required|integer|min:0',
    ]);

    // 商品情報を更新
    $product->name = $request->name;
    $product->description = $request->description;
    $product->company = $request->company;
    $product->price = $request->price;
    $product->stock = $request->stock;

    // 新しい画像が選択されている場合だけ保存
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('products', 'public');

        $product->image = '/storage/' . $imagePath;
    }

    $product->save();

    return redirect('/mypage/products/' . $id)
        ->with('success', '商品を更新しました。');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'image' => 'required|image',
        'price' => 'required|integer|min:1',
        'stock' => 'required|integer|min:0',
        'company' => 'required|string|max:255',
    ]);

    $imagePath = $request->file('image')->store('products', 'public');

    Product::create([
        'name' => $request->name,
        'description' => $request->description,
        'image' => '/storage/' . $imagePath,
        'price' => $request->price,
        'stock' => $request->stock,
        'user_id' => auth()->id(),
        'company' =>$request->company,
    ]);

    return redirect('/')
        ->with('success', '商品を登録しました。');
}
}