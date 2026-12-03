<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>マイページ</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <h1 class="text-center mb-5">マイページ</h1>

        <div class="text-center d-flex justify-content-center gap-3">
            <a href="/product/create" class="btn btn-primary">
                商品を新規登録する
            </a>
        <a href="/mypage/account/edit" class="btn btn-secondary">
            アカウント情報を編集する
        </a>
        <form action="/logout" method="POST">
            @csrf 
            <button type="submit" class="btn btn-danger">
                ログアウト
            </button>
        </form>
        </div>
    </div>
</body>
</html>

