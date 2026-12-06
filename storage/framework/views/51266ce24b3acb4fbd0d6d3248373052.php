<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>購入画面</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5 px-4">
    <div style="max-width: 500px;">
        <h1 class="mb-4">購入画面</h1>

        <?php if(session('success')): ?>
        <div class="alert alert-success">
            <?php echo e(session('success')); ?>

        </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
        <div class="alert alert-danger">
            <?php echo e(session('error')); ?>

        </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
        <div class="alert alert-danger">
            <ul class="mb-0">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <?php endif; ?>

        <div class="mx-auto" style="max-width: 500px;">
            <div class="card-body">
                <h5 class="card-title">商品名:<?php echo e($product->name); ?></h5>
                <p class="card-text">説明:<?php echo e($product->description); ?></p>

                <div class="mb-3">
                    <div class="row align-items-center">
                        <div class="col-10 ps-3">
                            <img src="<?php echo e(asset($product->image)); ?>"
                                alt="<?php echo e($product->name); ?>"
                                class="img-fluid"
                                style="max-width: 300px;">
                        </div>
                    </div>
                </div>
                
                <div class="mb-3">

                <form action="<?php echo e(url('/purchase/' .$product->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?> 

                    <label for="quantity" class="form-label"></label>
                    <input type="number" name="quantity" id="quantity"
                    class="form-control" min="1"
                    max="<?php echo e($product->stock); ?>" value="1">
                </div>

                <p class="card-text">金額:<?php echo e(number_format($product->price)); ?>円</p>
                <p class="card-text">残り:<?php echo e($product->stock); ?></p>
                <p class="card-text">会社:<?php echo e($product->company); ?></p>

                <button type="submit" class="btn btn-success">
                    購入する
                </button>
                </form>

                <a href="<?php echo e(url('/product/' . $product->id)); ?>" class="btn btn-secondary">
                    戻る
                
                </a>
            </div>
        </div>
    </div>
</body>
</html><?php /**PATH /app/resources/views/purchase.blade.php ENDPATH**/ ?>