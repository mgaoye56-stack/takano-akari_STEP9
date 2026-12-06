<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品編集</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-center mb-5">出品商品編集</h1>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
                    <?php endif; ?>                
                <form action="/mypage/products/<?php echo e($product->id); ?>" method="POST" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?> 
                    <?php echo method_field('PUT'); ?>

                <div class="mb-3">
                    <label for="name" class="form-label">商品名</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?php echo e(old('name', $product->name)); ?>">
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">価格</label>
                    <input type="number" name="price" id="price" class="form-control" value="<?php echo e(old('price', $product->price)); ?>">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">商品説明</label>
                    <textarea name="description" id="description" class="form-control"><?php echo e(old('description', $product->description)); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="stock" class="form-label">在庫数</label>
                    <input type="number" name="stock" id="stock" class="form-control" value="<?php echo e(old('stock', $product->stock)); ?>">
                </div>

                <div class="mb-3">
                    <div class="row align-items-center">
                        <div class="col-auto">
                    <label for="image" class="form-label">商品画像</label>
                </div>
                
                    <div class="col-auto">
                        <img src="<?php echo e(asset($product->image)); ?>"
                        alt="<?php echo e($product->name); ?>"
                        width="100">
                    </div>

                    <div class="col-auto">
                        <input type="file" name="image" id="image"
                            class="form-control" accept="image/*">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">更新</button>
                <a href="/mypage" class="btn btn-secondary">戻る</a>
            </form>
        </div>
    </body>
    </html><?php /**PATH /app/resources/views/product_edit.blade.php ENDPATH**/ ?>