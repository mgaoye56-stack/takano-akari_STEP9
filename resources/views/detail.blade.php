<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>商品詳細</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-5">商品詳細</h1>

        <div class="card" style="max-width: 500px;">
            <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}">
            <div class="card-body">
                <h5 class="card-title">{{ $product->name }}</h5>
                <p class="card-text">{{ $product->description }}</p>
                <p class="card-text">{{ number_format($product->price) }}円</p>
                <p class="card-text">在庫{{ $product->stock }}</p>

    @auth    
        @php
            $isFavorite = auth()->user()->favorites()
                ->where('product_id', $product->id)
                ->exists();
        @endphp
                <button
                        type="button"
                        class="favorite-button btn btn-outline-danger mb-3 {{ $isFavorite ? 'text-danger' : '' }}"
                        data-product-id="{{ $product->id }}"
                    >
                    {{ $isFavorite ? '❤︎': '♡' }}
                    </button>
                @else
                <a href="/login" class="btn btn-outline-danger mb-3">
                    ♡ ログインしてお気に入り登録
                </a>
            @endauth

                <a href="{{ url('/purchase/' . $product->id) }}" class="btn btn-success">
                    購入する
                </a>
                <a href="/" class="btn btn-primary">商品一覧に戻る</a>
            </div>
        </div>
    </div>
    <script src="{{ asset('js/favorite.js') }}"></script>
</body>
</html>
