@extends('layouts.app')

@section('content')

<div class="container mt-5 px-4">
    <div style="max-width: 500px;">
        <h1 class="mb-4">購入画面</h1>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mx-auto" style="max-width: 500px;">
            <div class="card-body">

                <h5 class="card-title">
                    商品名：{{ $product->product_name }}
                </h5>

                <p class="card-text">
                    説明：{{ $product->description }}
                </p>

                <div class="mb-3">
                    <div class="row align-items-center">
                        <div class="col-10 ps-3">
                            <img src="{{ asset($product->img_path) }}"
                                alt="{{ $product->product_name }}"
                                class="img-fluid"
                                style="max-width: 300px;">
                        </div>
                    </div>
                </div>

                <form id="purchase-form"
                    action="{{ url('/purchase/' . $product->id) }}"
                    method="POST">

                    @csrf

                    <div class="mb-3">
                        <label for="quantity" class="form-label">
                            購入数量
                        </label>

                        <input type="number"
                            name="quantity"
                            id="quantity"
                            class="form-control"
                            min="1"
                            max="{{ $product->stock }}"
                            value="{{ old('quantity', 1) }}"
                            required>
                    </div>

                    <p class="card-text">
                        金額：{{ number_format($product->price) }}円
                    </p>

                    <p class="card-text">
                        残り：{{ $product->stock }}
                    </p>

                    <p class="card-text">
                        会社：{{ $product->company?->company_name }}
                    </p>

                    <!-- 購入確認モーダルを開くボタン -->
                    <button type="button"
                        class="btn btn-success"
                        data-bs-toggle="modal"
                        data-bs-target="#purchaseConfirmModal">
                        購入する
                    </button>

                </form>

                <a href="{{ url('/product/' . $product->id) }}"
                    class="btn btn-secondary">
                    戻る
                </a>

            </div>
        </div>
    </div>
</div>

<!-- 購入確認モーダル -->
<div class="modal fade" id="purchaseConfirmModal"
    tabindex="-1" aria-labelledby="purchaseConfirmLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="purchaseConfirmLabel">
                    購入確認
                </h5>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="閉じる">
                </button>
            </div>

            <div class="modal-body">
                {{ $product->product_name }} を購入しますか？
                <p class="mt-2 mb-0">
                    購入数量：
                    <span id="confirm-quantity">1</span>
                </p>
            </div>

            <div class="modal-footer">

                <button type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal">
                    キャンセル
                </button>

                <!-- 確定したときだけ購入フォームを送信 -->
                <button type="submit"
                    form="purchase-form"
                    class="btn btn-success">
                    購入を確定する
                </button>

            </div>
        </div>
    </div>
</div>

<script>
    // モーダルを開くときに入力された数量を表示する
    document.getElementById('purchaseConfirmModal')
        .addEventListener('show.bs.modal', function () {
            const quantity = document.getElementById('quantity').value;

            document.getElementById('confirm-quantity').textContent = quantity;
        });
</script>

@endsection