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
                <h5 class="card-title">商品名:{{ $product->product_name }}</h5>
                <p class="card-text">説明:{{ $product->description }}</p>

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
                
                <div class="mb-3">

                <form action="{{ url('/purchase/' .$product->id) }}" method="POST">
                    @csrf 

                    <label for="quantity" class="form-label"></label>
                    <input type="number" name="quantity" id="quantity"
                    class="form-control" min="1"
                    max="{{ $product->stock }}" value="1">
                </div>

                <p class="card-text">金額:{{ number_format($product->price) }}円</p>
                <p class="card-text">残り:{{ $product->stock }}</p>
                <p class="card-text">会社:{{ $product->company?->company_name }}</p>

                <button type="submit" class="btn btn-success">
                    購入する
                </button>
                </form>

                <a href="{{ url('/product/' . $product->id) }}" class="btn btn-secondary">
                    戻る
                
                </a>
            </div>
        </div>
    </div>
    @endsection