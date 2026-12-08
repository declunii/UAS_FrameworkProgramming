<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $__env->yieldContent('title'); ?> - Admin <?php echo e(config('app.name')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="min-h-screen bg-base-200">
    <header class="bg-slate-900 text-white">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center gap-4 px-4 py-3 text-sm font-semibold">
            <span class="mr-auto text-lg font-extrabold">Admin WisataSulut</span>
            <a href="<?php echo e(route('admin.dashboard')); ?>">Dashboard</a>
            <a href="<?php echo e(route('admin.categories.index')); ?>">Kategori</a>
            <a href="<?php echo e(route('admin.posts.index')); ?>">Artikel</a>
            <a href="<?php echo e(route('home')); ?>">Lihat Situs</a>
            <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="btn btn-primary btn-sm">Keluar</button></form>
        </nav>
    </header>
    <main class="mx-auto max-w-6xl px-4 py-8">
        <h1 class="mb-6 text-2xl font-extrabold"><?php echo $__env->yieldContent('title'); ?></h1>
        <?php if(session('success')): ?> <div class="alert alert-success mb-4"><?php echo e(session('success')); ?></div> <?php endif; ?>
        <?php if(session('error')): ?> <div class="alert alert-error mb-4"><?php echo e(session('error')); ?></div> <?php endif; ?>
        <?php if($errors->any()): ?>
            <div class="alert alert-error mb-4"><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div>
        <?php endif; ?>
        <?php echo $__env->yieldContent('content'); ?>
    </main>
</body>
</html>
<?php /**PATH E:\uas-framework\resources\views/layouts/admin.blade.php ENDPATH**/ ?>