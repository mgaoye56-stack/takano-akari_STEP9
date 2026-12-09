@extends('layouts.app')

@section('content')

    <div class="container mt-5">
        <h1 class="mb-5">出品商品詳細</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <p>商品名:{{ $product->product_name }}</p>

        <div class="mb-3">
        <p>説明:{{ $product->description }}</p>
        </div>

        <div class="mb-3">
            <div class="row align-items-center">
                <div class="col-2">
                    <p>画像:</p>
                </div>
                
                <div class="col-10 ps-3">
                <img src="{{ asset($product->img_path) }}"
                    alt="{{ $product->product_name }}"
                    class="img-fluid"
                    style="max-width: 300px;">
                </div>
            </div>

                <div class="mb-3">
                <p>金額:{{ number_format($product->price) }}円</p>
                </div>

                <div class="mb-3">
                <p>会社:{{ $product->company?->company_name }}</p>
                </div>

                <a href="{{ url('/mypage/products/' . $product->id . '/edit') }}" class="btn btn-primary">
                    編集
                </a>

                <form action="{{ url('/mypage/products/' . $product->id) }}" method="POST" class="d-inline">
                    @csrf 
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('この商品を削除しますか？')">
                        削除
                    </button>
                </form>

                <a href="/mypage" class="btn btn-secondary">
                    戻る
                </a>
            </div>
        </div>
    </div>

    @endsection
