<?php $__env->startSection('title', $category->exists ? 'Ubah Kategori' : 'Tambah Kategori'); ?>
<?php $__env->startSection('content'); ?>
    <form method="POST" action="<?php echo e($category->exists ? route('admin.categories.update', $category) : route('admin.categories.store')); ?>" class="card gap-4 p-6">
        <?php echo csrf_field(); ?>
        <?php if($category->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
        <label class="block">Nama <input name="name" value="<?php echo e(old('name', $category->name)); ?>" class="input mt-1" required></label>
        <label class="block">Deskripsi <input name="description" value="<?php echo e(old('description', $category->description)); ?>" class="input mt-1"></label>
        <button class="btn btn-primary">Simpan</button>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\uas-framework\resources\views/admin/categories/form.blade.php ENDPATH**/ ?>