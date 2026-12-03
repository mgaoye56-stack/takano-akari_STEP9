<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>アカウント編集</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-5">アカウント編集</h1>

        <form action="/mypage/account/update" method="POST">
            @csrf 

            <div class="mb-3">
                <label for="name" class="form-label">名前</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">メールアドレス</label>
                <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}">
            </div>

            <div class="mb-3">
                <label class="form-label">ユーザ名</label>
                <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}">
            </div>
            
            <div class="mb-3">
                <label class="form-label">カナ</label>
                <input type="text" name="kana" class="form-control" value="{{ old('kana', $user->kana) }}">
            </div>
            
            <button type="submit" class="btn btn-primary">更新する</button>

            <a href="/mypage" class="btn btn-secondary">マイページに戻る</a>
        </form> 
    </div>
</body>
</html>
