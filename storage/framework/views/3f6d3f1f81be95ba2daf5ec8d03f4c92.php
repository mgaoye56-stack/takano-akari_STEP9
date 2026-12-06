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

        <div class="mb-4">
            <a href="/mypage/account/edit" class="btn btn-secondary mb-3">
                アカウント編集
            </a>

            <div class="row">

                <div class="col-6">
                    <div class="col-12">ユーザ名:<?php echo e($user->username); ?></div>
                    <div class="col-12">Eメール:<?php echo e($user->email); ?></div>
                </div>

                <div class="col-6">  
                    <div class="col-12">名前:<?php echo e($user->name); ?></div>
                    <div class="col-12">カナ:<?php echo e($user->kana); ?></div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-5 mb-3">
            <h2>＜出品商品＞</h2>
            <a href="/product/create" class="btn btn-primary">
                新規登録
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>商品番号</th>
                        <th>商品名</th>
                        <th>商品説明</th>
                        <th>画像</th>
                        <th>料金 (¥)</th>
                        <th>詳細</th>
                    </tr>
                </thead>

                <tbody>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td><?php echo e($product->id); ?></td>
                            <td><?php echo e($product->name); ?></td>
                            <td><?php echo e($product->description); ?></td>
                            <td>
                                <img src="<?php echo e(asset($product->image)); ?>"
                                    alt="<?php echo e($product->name); ?>"
                                    width="80">
                            </td>
                            <td><?php echo e(number_format($product->price)); ?>円</td>
                            <td>
                                <a href="<?php echo e(url('/mypage/products/' . $product->id)); ?>"
                                class="btn btn-primary">
                                詳細
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <form action="/logout" method="POST">
            <?php echo csrf_field(); ?> 
            <button type="submit" class="btn btn-danger">
                ログアウト
            </button>
        </form>
        </div>
    </div>
</body>
</html>

<?php /**PATH /app/resources/views/mypage.blade.php ENDPATH**/ ?>