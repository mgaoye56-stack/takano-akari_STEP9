<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>出品商品詳細</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-5">出品商品詳細</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card mx-auto" style="max-width: 500px">
            <img src="{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}">

            <div class="card-body">
                <h5 class="card-title">{{ $product->name }}</h5>
                <p class="card-text">{{ $product->description }}</p>
                <p class="card-text">{{ number_format($product->price) }}円</p>
                <p class="card-text">在庫: {{ $product->stock }}</p>

                <a href="{{ url('/mypage/products/' . $product->id . '/edit') }}" class="btn btn-primary">
                    商品を編集する
                </a>

                <a href="/mypage" class="btn btn-secondary">
                    マイページに戻る
                </a>
            </div>
        </div>
    </div>
</body>
</html>
