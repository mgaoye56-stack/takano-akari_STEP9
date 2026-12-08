<?php $__env->startSection('content'); ?>

    <div class="container mt-5">
        <h1 class="text-start mb-5">アカウント情報編集</h1>

        <form action="/mypage/account/update" method="POST">
            <?php echo csrf_field(); ?> 

            <div class="mb-3">
                <label class="form-label">ユーザ名</label>
                <input type="text" name="username" class="form-control" value="<?php echo e(old('username', $user->username)); ?>">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Eメール</label>
                <input type="email" name="email" id="email" class="form-control" value="<?php echo e(old('email', $user->email)); ?>">
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">名前</label>
                <input type="text" name="name" id="name" class="form-control" value="<?php echo e(old('name', $user->name)); ?>">
            </div>
            
            <div class="mb-3">
                <label class="form-label">カナ</label>
                <input type="text" name="kana" class="form-control" value="<?php echo e(old('kana', $user->kana)); ?>">
            </div>
            
            <a href="/mypage" class="btn btn-secondary">戻る</a>

            <button type="submit" class="btn btn-primary">更新</button>

        </form> 
    </div>
    
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /app/resources/views/account_edit.blade.php ENDPATH**/ ?>