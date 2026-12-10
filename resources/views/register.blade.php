<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>新規ユーザ登録</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">

        <h1 class="text-center mb-5">新規ユーザ登録</h1>

        <form action="/register" method="POST">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Name(ユーザ名)</label>
                <input type="text" name="name" id="name"
                    class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label for="name_kanji" class="form-label">名前(漢字)</label>
                <input type="text" name="name_kanji" id="name_kanji"
                    class="form-control" value="{{ old('name_kanji') }}" required>
            </div>

            <div class="mb-3">
                <label for="name_kana" class="form-label">名前（カナ）</label>
                <input type="text" name="name_kana" id="name_kana"
                    class="form-control" value="{{ old('name_kana') }}" required>
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" name="email" id="email"
                    class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" name="password" id="password"
                    class="form-control" required>
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="form-control" required>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <button type="submit" class="btn btn-primary">登録する</button>
            <a href="/login" class="btn btn-secondary">ログインはこちら</a>

        </form>
    </div>
</body>
</html>