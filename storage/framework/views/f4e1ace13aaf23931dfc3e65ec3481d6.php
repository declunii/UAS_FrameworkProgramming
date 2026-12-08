<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin - <?php echo e(config('app.name')); ?></title>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="flex min-h-screen items-center justify-center bg-base-200 p-4">
    <form method="POST" action="<?php echo e(route('login')); ?>" class="card w-full max-w-sm">
        <?php echo csrf_field(); ?>
        <div class="card-body gap-4">
            <h1 class="text-2xl font-extrabold">Masuk Admin</h1>
            <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="alert alert-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <label class="block text-sm">Email
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" class="input mt-1" required autofocus>
            </label>
            <label class="block text-sm">Kata sandi
                <input type="password" name="password" class="input mt-1" required>
            </label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="checkbox checkbox-primary"> Ingat saya</label>
            <button class="btn btn-primary">Masuk</button>
            <a href="<?php echo e(route('home')); ?>" class="text-center text-sm">Kembali ke beranda</a>
        </div>
    </form>
</body>
</html>
<?php /**PATH E:\uas-framework\resources\views/auth/login.blade.php ENDPATH**/ ?>