<!DOCTYPE html>
<html lang="ja">
<head>

<meta charset='UTF-8'>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>お問い合わせ</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="mb-5">お問い合わせフォーム</h1>

    <div class="mb-3">
    <label class="form-label ms-3">名前</label>
    <input type="text" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label ms-3">メールアドレス</label>
        <div class="col-6">
            <input type="email" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label ms-3">お問い合わせ内容</label>
        <textarea class="form-control" row="5"></textarea>
    </body>

    <div class="mt-4">
    <button type="button" class="btn btn-primary">
        送信
    </button>

    <button type="button" class="btn btn-secondary">
        戻る
    </button>
    </div>
</html>
<?php /**PATH /app/resources/views/contact.blade.php ENDPATH**/ ?>