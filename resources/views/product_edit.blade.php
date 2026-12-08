@extends('layouts.app')

@section('content')

    <div class="container mt-5">
        <h1 class="text-center mb-5">出品商品編集</h1>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
                    @endif                
                <form action="/mypage/products/{{ $product->id }}" method="POST" enctype="multipart/form-data">
                    @csrf 
                    @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">商品名</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $product->name) }}">
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">価格</label>
                    <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $product->price) }}">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">商品説明</label>
                    <textarea name="description" id="description" class="form-control">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="stock" class="form-label">在庫数</label>
                    <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock', $product->stock) }}">
                </div>

                <div class="mb-3">
                    <div class="row align-items-center">
                        <div class="col-auto">
                    <label for="image" class="form-label">商品画像</label>
                </div>
                
                    <div class="col-auto">
                        <img src="{{ asset($product->image) }}"
                        alt="{{ $product->name }}"
                        width="100">
                    </div>

                    <div class="col-auto">
                        <input type="file" name="image" id="image"
                            class="form-control" accept="image/*">
                    </div>
                </div>

            <div class="mt-5">
                <button type="submit" class="btn btn-primary">更新</button>
                <a href="/mypage" class="btn btn-secondary">戻る</a>
            </div>
            </form>
        </div>
    
        @endsection