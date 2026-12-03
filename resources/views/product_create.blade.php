<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品新規登録</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
    <body>
        <div class="container mt-5">
            <h1 class="text-center mb-5">商品新規登録</h1>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/product/store" method="POST">
                @csrf 

                <div class="mb-3">
                    <label for="name" class="form-label">商品名</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">商品説明</label>
                    <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">画像URL</label>
                    <input type="text" name="image" id="image" class="form-control" value="{{ old('image') }}">
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">価格</label>
                    <input type="number" name="price" id="price" class="form-control" value="{{ old('price') }}">
                </div>

                <div class="mb-3">
                    <label for="stock" class="form-label">在庫数</label>
                    <input type="number" name="stock" id="stock" class="form-control" value="{{ old('stock') }}">
                </div>

                <button type="submit" class="btn btn-primary">登録する</button>
            </form>
        </div>
</body>
</html>
