@extends('layouts.app')

@section('content')

    <div class="container mt-5">
        <h1 class="mb-4">商品一覧</h1>

        <form action="/" method="GET" class="mb-4" id="search-form">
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

        <div id="product-list">
            @include('partials.product_list')
        </div>   
    </div>

    <script>
        document.getElementById('search-form').addEventListener('submit', function (event) {
    // 通常のページ遷移を止める
    event.preventDefault();

    // 入力された検索条件を取得する
    const form = this;
    const params = new URLSearchParams(new FormData(form));

    // Ajaxで検索結果を取得する
    fetch(form.action + '?' + params.toString(), {
        headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'text/html'
        }
    })
    .then(response => response.text())
    .then(html => {
        // 商品一覧だけを差し替える
        document.getElementById('product-list').innerHTML = html;
    })
    .catch(error => {
        console.error('検索エラー:', error);
    });
});
</script>
@endsection

