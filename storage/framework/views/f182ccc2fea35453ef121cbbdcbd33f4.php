<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>
    <div class="grid gap-4 sm:grid-cols-4">
        <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card p-5"><p class="text-sm"><?php echo e($label); ?></p><p class="text-3xl font-extrabold"><?php echo e($value); ?></p></div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="card mt-6 p-5">
        <h2 class="mb-3 font-bold">Artikel terakhir ditambahkan</h2>
        <ul class="space-y-2">
            <?php $__currentLoopData = $recentPosts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="<?php echo e(route('admin.posts.edit', $post)); ?>" class="link link-primary"><?php echo e($post->title); ?></a> — <?php echo e($post->category->name); ?></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\uas-framework\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>