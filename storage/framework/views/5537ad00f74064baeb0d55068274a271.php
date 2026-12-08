<?php $__env->startSection('content'); ?>

    <div class="container mt-5">
        <h1 class="mb-5">出品商品詳細</h1>

        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="mb-3">
        <p>商品名:<?php echo e($product->name); ?></p>
        </div>

        <div class="mb-3">
        <p>説明:<?php echo e($product->description); ?></p>
        </div>

        <div class="mb-3">
            <div class="row align-items-center">
                <div class="col-2">
                    <p>画像:</p>
                </div>

                <div class="col-10 ps-3">
                    <img src="<?php echo e(asset($product->image)); ?>"
                        alt="<?php echo e($product->name); ?>"
                        class="img-fluid"
                        style="max-width: 300px;">
                </div>
            </div>
        </div>

                <div class="mb-3">
                <p>金額:<?php echo e(number_format($product->price)); ?>円</p>
                </div>

                <a href="<?php echo e(url('/mypage/products/' . $product->id . '/edit')); ?>" class="btn btn-primary">
                    編集
                </a>

                <form action="<?php echo e(url('/mypage/products/' . $product->id)); ?>" method="POST" class="d-inline">
                    <?php echo csrf_field(); ?> 
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger" onclick="return confirm('この商品を削除しますか？')">
                        削除
                    </button>
                </form>

                <a href="/mypage" class="btn btn-secondary">
                    戻る
                </a>
            </div>
        </div>
    </div>

    <?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/resources/views/my_product_detail.blade.php ENDPATH**/ ?>