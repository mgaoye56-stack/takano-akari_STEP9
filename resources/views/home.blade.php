<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品一覧</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <div class="container mt-5">
        <h1 class="mb-4">商品一覧</h1>

        <form action="/" method="GET" class="mb-4">
            <div class="d-flex align-items-center gap-2">

                <!-- 商品名　-->
                <input
                type="text"
                name="keyword"
                class="form-control"
                placeholder="商品名で検索"
                value="{{ $keyword ?? '' }}"
                >

                <!--最低金額　-->
                <input
                    type="number"
                    name="min_price"
                    class="form-control"
                    placeholder="最低金額"
                    value="{{ $minPrice ?? '' }}"
                    min="0"
                >

                <span>~</span>

                <!-- 最高金額 -->
                <input
                    type="number"
                    name="max_price"
                    class="form-control"
                    placeholder="最高金額"
                    value="{{ $maxPrice ?? '' }}"
                    min="0"
                    >

                <!-- 検索ボタン -->    
                <button type="submit" class="btn btn-primary text-nowrap">
                    検索
                </button>
            </div>
        </form>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>商品番号</th>
                        <th>商品名</th>
                        <th>商品説明</th>
                        <th>画像</th>
                        <th>料金 (¥) </th>
                        <th>詳細</th>
                    </tr>
                </thead>

            <!-- 商品カードをここに追加 -->
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td> {{ $product->id }}</td>
                            <td> {{ $product->name }}</td>
                            <td> {{ $product->description }}</td>
                            <td>
                                <img src="{{ asset($product->image) }}"
                                    alt="{{ $product->name }}"
                                    width="80">
                            </td>
                            <td>{{ number_format($product->price) }}円</td>
                            <td>
                                <a href="{{ url('/product/' . $product->id) }}"
                                class="btn btn-primary">
                                詳細
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    </body>
</html>