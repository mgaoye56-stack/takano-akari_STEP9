<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cytech EC</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #F8FAFB;
            color: #526574;
        }

        header {
            background-color: #DCE6EC;
        }

        main {
            background-color: #F8FAFB;
        }

        footer {
                background-color: #E8EEF1;
        }
    </style>
    
</head>

<body>

    <!-- ヘッダー -->
    <header class="border-bottom bg-white py-3">
        <div class="container-fluid px-4 d-flex align-items-center justify-content-between">

        <!-- 左側:サイト名 -->
    <a href="{{ url('/') }}" class="text-decoration-none text-dark fw-bold fs-4">
        Cytech EC
    </a>

    <!-- 右側:メニュー -->
    <div class="d-flex align-items-center gap-4">

    <a href="{{ url('/') }}" class="text-primary text-decoration-none">
        HOME
    </a>

    <a href="{{ url('/mypage') }}" class="text-primary text-decoration-none">
        マイページ
    </a>

    <span class="text-dark">
    ログインユーザー:{{ auth()->user()?->name_kanji ?? auth()->user()?->name ?? '' }}
    </span>

    <form action="{{ url('/logout') }}" method="POST" class="m-0">
        @csrf 
        <button type="submit" class="btn btn-danger text-white">
            ログアウト
        </button>
    </form>
</div>
</div>
</header>

<!-- 各ページの内容 -->
<main class="container py-4">
    @yield('content')
</main>
<!-- フッター -->
<footer class="border-top bg-white py-4 mt-5">
    <div class="container text-center">

    <!-- お問い合わせボタン -->
    <div class="mb-3">
        <a href="{{ url('/contact') }}"
        class="btn btn-primary text-white">
        お問い合わせ
        </a>
    </div>

    <!-- フッターメニュー -->
    <div class="d-flex justify-content-center gap-4 mb-3">
        <a href="{{ url('/') }}" class="text-primary text-decoration-none">
            HOME
        </a>

        <a href="{{ url('/mypage') }}" class="text-primary text-decoration-none">
            マイページ
        </a>
    </div>

    <!-- コピーライト -->
    <p class="text-muted mb-0">
        © 2024 Company, Inc
    </p>

    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

