<?php $__env->startSection('title', $post->exists ? 'Ubah Artikel' : 'Tambah Artikel'); ?>
<?php $__env->startSection('content'); ?>
    <form method="POST" enctype="multipart/form-data" action="<?php echo e($post->exists ? route('admin.posts.update', $post) : route('admin.posts.store')); ?>" class="card gap-4 p-6">
        <?php echo csrf_field(); ?>
        <?php if($post->exists): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
        <label class="block">Judul <input name="title" value="<?php echo e(old('title', $post->title)); ?>" class="input mt-1" required></label>
        <label class="block">Kategori
            <select name="category_id" class="select mt-1" required>
                <option value="">Pilih kategori</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($category->id); ?>" <?php if(old('category_id', $post->category_id) == $category->id): echo 'selected'; endif; ?>><?php echo e($category->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </label>
        <label class="block">Ringkasan <textarea name="excerpt" class="textarea mt-1" rows="2"><?php echo e(old('excerpt', $post->excerpt)); ?></textarea></label>
        <label class="block">Isi (pisahkan paragraf dengan baris kosong) <textarea name="body" class="textarea mt-1" rows="10" required><?php echo e(old('body', $post->body)); ?></textarea></label>
        <label class="block">Gambar (maks. 2 MB) <input type="file" name="image" accept="image/*" class="input mt-1"></label>
        <?php if($post->image): ?> <img src="<?php echo e($post->image_url); ?>" alt="" class="w-48 rounded-lg"> <?php endif; ?>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_published" value="1" class="checkbox checkbox-primary" <?php if(old('_token') ? old('is_published') : $post->is_published): echo 'checked'; endif; ?>> Terbitkan</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" class="checkbox checkbox-primary" <?php if(old('_token') ? old('is_featured') : $post->is_featured): echo 'checked'; endif; ?>> Tampilkan di Slider</label>
        <button class="btn btn-primary">Simpan</button>
    </form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH E:\uas-framework\resources\views/admin/posts/form.blade.php ENDPATH**/ ?>