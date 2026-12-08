<?php $__env->startSection('title', 'Artikel'); ?>
<?php $__env->startSection('content'); ?>
    <a href="<?php echo e(route('admin.posts.create')); ?>" class="btn btn-primary mb-4">Tambah Artikel</a>
    <div class="card overflow-x-auto">
        <table class="table">
            <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Slider</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php $__currentLoopData = $posts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $post): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($post->title); ?></td>
                        <td><?php echo e($post->category->name); ?></td>
                        <td><?php echo e($post->is_published ? 'Terbit' : 'Draft'); ?></td>
                        <td><?php echo e($post->is_featured ? 'Ya' : '-'); ?></td>
                        <td class="flex gap-2">
                            <a href="<?php echo e(route('admin.posts.edit', $post)); ?>" class="btn btn-soft btn-sm">Ubah</a>
                            <form method="POST" action="<?php echo e(route('admin.posts.destroy', $post)); ?>" onsubmit="return confirm('Hapus artikel ini?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-error btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?php echo e($posts->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\uas-framework\resources\views/admin/posts/index.blade.php ENDPATH**/ ?>