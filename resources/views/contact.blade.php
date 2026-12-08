@extends('layouts.app')

@section('content')

    <div class="container mt-5">
        <h1 class="mb-5">お問い合わせフォーム</h1>

        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        <form action="{{ url('/contact') }}" method="POST">
            @csrf 

    <div class="mb-3">
    <label class="form-label ms-3">名前</label>
    <input type="text" name="name" class="form-control" value="{{ old('name') }}">

    @error('name')
        <p class="text-danger">{{ $message }}</p>
    @enderror
    </div>

    <div class="mb-3">
        <label class="form-label ms-3">メールアドレス</label>
        <div class="col-6">
            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
            @error('email')
            <p class="text-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label ms-3">お問い合わせ内容</label>
        <textarea name="message" class="form-control" rows="5">{{ old('message') }}</textarea>

        @error('message')
        <p class="text-danger">{{ $message }}</p>
        @enderror
    </div>

    <div class="mt-4">
    <button type="submit" class="btn btn-primary">
        送信
    </button>

    <a href="{{ url('/') }}" class="btn btn-secondary">
        戻る
    </a>
</div>
</form>
</div>    
    @endsection
