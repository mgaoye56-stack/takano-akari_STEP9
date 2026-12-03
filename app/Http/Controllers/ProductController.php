<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index ()
    {
        $products = Product::all();

        return view('home', compact('products'));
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

    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'image' => 'required',
        'price' => 'required|integer|min:1',
        'stock' => 'required|integer|min:0',
    ]);

    $product->update($request->all());

    return redirect('/mypage/products/' . $id)
        ->with('success', '商品を更新しました。');
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required',
        'description' => 'required',
        'image' => 'required',
        'price' => 'required|integer|min:1',
        'stock' => 'required|integer|min:0',
    ]);

    Product::create($request->all());

    return redirect('/')
        ->with('success', '商品を登録しました。');
}
}