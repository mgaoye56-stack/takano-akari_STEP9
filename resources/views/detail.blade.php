@extends('layouts.app')

@section('content')

    <div class="container mt-5">
        <h1 class="mb-4">商品詳細</h1>

        <h2>商品名:{{ $product->product_name }}</h2>

        <div class="mb-3">
            <p>説明:{{ $product->description }}</p> 
        </div>

        <div class="mb-3">
            <div class="row align-items-center">
            <div class="col-2">
            <p>画像:</p>
        </div>

        <img src="{{ asset($product->img_path) }}"
            alt="{{ $product->product_name }}"
            class="img-fluid"
            style="max-width: 300px;">
        </div>
    </div>

        <div class="mb-3">
            <p>金額:{{ number_format($product->price) }}円</p>
        </div>

        <p>会社:{{ $product->company?->company_name }}</p>

    @auth    
    @php
    $isLiked = auth()->user()->likes()
        ->where('product_id', $product->id)
        ->exists();
    @endphp

    <button
    type="button"
    class="like-button btn btn-outline-danger mb-3 {{ $isLiked ? 'text-danger' : '' }}"
    data-product-id="{{ $product->id }}"
    >
    
    {{ $isLiked ? '❤︎' : '♡' }}
</button>
            @else
                <button type="button" 
                class="btn btn-outline-danger mb-3"
                onclick="this.classList.toggle('btn-outline-danger'); this.classList.toggle('btn-danger');
                this.innerText = this.classList.contains('btn-danger') ? '❤︎' : '♡'"
                >
                    ♡ 
                </button>
            @endauth

            <div class="d-flex gap-2">
                <a href="{{ url('/purchase/' . $product->id) }}" class="btn btn-success">
                    カートに追加する
                </a>
                <a href="/" class="btn btn-primary">商品一覧に戻る</a>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/favorite.js') }}"></script>
    @endsection
