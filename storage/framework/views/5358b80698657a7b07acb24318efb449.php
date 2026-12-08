<?php $__env->startSection('content'); ?>

    <div class="container mt-5">
        <h1 class="mb-4">商品詳細</h1>

        <div class="mb-3">
            <h2>商品名:<?php echo e($product->name); ?></h2>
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

        <div class="mb-3">
            <p>会社:<?php echo e($product->company); ?></p>
        </div>

    <?php if(auth()->guard()->check()): ?>    
        <?php
            $isFavorite = auth()->user()->favorites()
                ->where('product_id', $product->id)
                ->exists();
        ?>
        
                <button
                        type="button"
                        class="favorite-button btn btn-outline-danger mb-3 <?php echo e($isFavorite ? 'text-danger' : ''); ?>"
                        data-product-id="<?php echo e($product->id); ?>"
                    >
                    <?php echo e($isFavorite ? '❤︎': '♡'); ?>

                    </button>
            <?php else: ?>
                <button type="button" 
                class="btn btn-outline-danger mb-3"
                onclick="this.classList.toggle('btn-outline-danger'); this.classList.toggle('btn-danger');
                this.innerText = this.classList.contains('btn-danger') ? '❤︎' : '♡'"
                >
                    ♡ 
                </button>
            <?php endif; ?>

            <div class="d-flex gap-2">
                <a href="<?php echo e(url('/purchase/' . $product->id)); ?>" class="btn btn-success">
                    カートに追加する
                </a>
                <a href="/" class="btn btn-primary">商品一覧に戻る</a>
            </div>
        </div>
    </div>
    <script src="<?php echo e(asset('js/favorite.js')); ?>"></script>
    <?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/resources/views/detail.blade.php ENDPATH**/ ?>