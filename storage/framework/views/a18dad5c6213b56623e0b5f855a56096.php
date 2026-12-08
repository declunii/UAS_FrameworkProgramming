<?php $__env->startSection('title', 'Kategori'); ?>
<?php $__env->startSection('content'); ?>
    <a href="<?php echo e(route('admin.categories.create')); ?>" class="btn btn-primary mb-4">Tambah Kategori</a>
    <div class="card overflow-x-auto">
        <table class="table">
            <thead><tr><th>Nama</th><th>Jumlah Artikel</th><th>Aksi</th></tr></thead>
            <tbody>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><?php echo e($category->name); ?></td>
                        <td><?php echo e($category->posts_count); ?></td>
                        <td class="flex gap-2">
                            <a href="<?php echo e(route('admin.categories.edit', $category)); ?>" class="btn btn-soft btn-sm">Ubah</a>
                            <form method="POST" action="<?php echo e(route('admin.categories.destroy', $category)); ?>" onsubmit="return confirm('Hapus kategori ini?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-error btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
    <div class="mt-4"><?php echo e($categories->links()); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\uas-framework\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>