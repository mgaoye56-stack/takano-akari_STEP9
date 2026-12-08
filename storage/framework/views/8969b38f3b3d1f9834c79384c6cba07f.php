<?php $__env->startSection('content'); ?>

        <div class="container mt-5">
            <h1 class="text-start mb-5">商品登録</h1>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form action="/product/store" method="POST" enctype="multipart/form-data">
                <?php echo csrf_field(); ?> 

                <div class="mb-3">
                    <label for="name" class="form-label">商品名</label>
                    <input type="text" name="name" id="name" class="form-control" value="<?php echo e(old('name')); ?>">
                </div>

                <div class="mb-3">
                    <label for="price" class="form-label">価格</label>
                    <input type="number" name="price" id="price" class="form-control" value="<?php echo e(old('price')); ?>">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">商品説明</label>
                    <textarea name="description" id="description" class="form-control"><?php echo e(old('description')); ?></textarea>
                </div>

                <div class="mb-3">
                    <label for="company" class="form-label">会社名</label>
                    <input type="text" name="company" id="company" class="form-control" value="<?php echo e(old('company')); ?>">
                </div>

                <div class="mb-3">
                    <label for="stock" class="form-label">在庫数</label>
                    <input type="number" name="stock" id="stock" class="form-control" value="<?php echo e(old('stock')); ?>">
                </div>

                <div class="mb-3">
                    <label for="image" class="form-label">商品画像</label>
                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                </div>

                <a href="/" class="btn btn-secondary">戻る</a>
                <button type="submit" class="btn btn-primary">登録</button>
            </form>
        </div>

        <?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/resources/views/product_create.blade.php ENDPATH**/ ?>