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
        <h1 class="mb-5">出品商品詳細</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="mb-3">
        <p>商品名:{{ $product->name }}</p>
        </div>

        <div class="mb-3">
        <p>説明:{{ $product->description }}</p>
        </div>

        <div class="mb-3">
            <div class="row align-items-center">
                <div class="col-2">
                    <p>画像:</p>
                </div>

                <div class="col-10 ps-3">
                    <img src="{{ asset($product->image) }}"
                        alt="{{ $product->name }}"
                        class="img-fluid"
                        style="max-width: 300px;">
                </div>
            </div>
        </div>

                <div class="mb-3">
                <p>金額:{{ number_format($product->price) }}円</p>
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
</body>
</html>
