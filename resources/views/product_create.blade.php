@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h1 class="text-start mb-5">商品登録</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/product/store" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="product_name" class="form-label">商品名</label>
            <input type="text" name="product_name" id="product_name"
                class="form-control" value="{{ old('product_name') }}">
        </div>

        <div class="mb-3">
            <label for="price" class="form-label">価格</label>
            <input type="number" name="price" id="price"
                class="form-control" value="{{ old('price') }}">
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">商品説明</label>
            <textarea name="description" id="description"
                class="form-control">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="company_id" class="form-label">会社名</label>
            <select name="company_id" id="company_id" class="form-control">
                <option value="">会社を選択してください</option>
                @foreach ($companies as $company)
                    <option value="{{ $company->id }}"
                        {{ old('company_id') == $company->id ? 'selected' : '' }}>
                        {{ $company->company_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="stock" class="form-label">在庫数</label>
            <input type="number" name="stock" id="stock"
                class="form-control" value="{{ old('stock') }}">
        </div>

        <div class="mb-3">
            <label for="img_path" class="form-label">商品画像</label>
            <input type="file" name="img_path" id="img_path"
                class="form-control" accept="image/*">
        </div>

        <a href="/mypage" class="btn btn-secondary">戻る</a>
        <button type="submit" class="btn btn-primary">登録</button>
    </form>
</div>
@endsection