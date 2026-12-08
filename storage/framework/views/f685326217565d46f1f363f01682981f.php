<?php $__env->startSection('content'); ?>

    <div class="container mt-5">
        <h1 class="mb-4">商品一覧</h1>

        <form action="/" method="GET" class="mb-4">
            <div class="d-flex align-items-center gap-2">

                <!-- 商品名　-->
                <input
                type="text"
                name="keyword"
                class="form-control"
                placeholder="商品名で検索"
                value="<?php echo e($keyword ?? ''); ?>"
                >

                <!--最低金額　-->
                <input
                    type="number"
                    name="min_price"
                    class="form-control"
                    placeholder="最低金額"
                    value="<?php echo e($minPrice ?? ''); ?>"
                    min="0"
                >

                <span>~</span>

                <!-- 最高金額 -->
                <input
                    type="number"
                    name="max_price"
                    class="form-control"
                    placeholder="最高金額"
                    value="<?php echo e($maxPrice ?? ''); ?>"
                    min="0"
                    >

                <!-- 検索ボタン -->    
                <button type="submit" class="btn btn-primary text-nowrap">
                    検索
                </button>
            </div>
        </form>

        <?php if(session('success')): ?>
            <div class="alert alert-success">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>商品番号</th>
                        <th>商品名</th>
                        <th>商品説明</th>
                        <th>画像</th>
                        <th>料金 (¥) </th>
                        <th>詳細</th>
                    </tr>
                </thead>

            <!-- 商品カードをここに追加 -->
                <tbody>
                    <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td> <?php echo e($product->id); ?></td>
                            <td> <?php echo e($product->name); ?></td>
                            <td> <?php echo e($product->description); ?></td>
                            <td>
                                <img src="<?php echo e(asset($product->image)); ?>"
                                    alt="<?php echo e($product->name); ?>"
                                    width="80">
                            </td>
                            <td><?php echo e(number_format($product->price)); ?>円</td>
                            <td>
                                <a href="<?php echo e(url('/product/' . $product->id)); ?>"
                                class="btn btn-primary">
                                詳細
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/resources/views/home.blade.php ENDPATH**/ ?>