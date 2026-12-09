<div class="table-responsive">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>商品番号</th>
                <th>商品名</th>
                <th>商品説明</th>
                <th>画像</th>
                <th>料金 (¥)</th>
                <th>詳細</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($products as $product)
                <tr>
                    <td>{{ $product->id }}</td>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->description }}</td>
                    <td>
                        <img src="{{ asset($product->img_path) }}"
                            alt="{{ $product->product_name }}"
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
            @empty
                <tr>
                    <td colspan="6" class="text-center">
                        該当する商品はありません。
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>