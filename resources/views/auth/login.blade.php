<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-base-200 p-4">
    <form method="POST" action="{{ route('login') }}" class="card w-full max-w-sm">
        @csrf
        <div class="card-body gap-4">
            <h1 class="text-2xl font-extrabold">Masuk Admin</h1>
            @error('email') <div class="alert alert-error">{{ $message }}</div> @enderror
            <label class="block text-sm">Email
                <input type="email" name="email" value="{{ old('email') }}" class="input mt-1" required autofocus>
            </label>
            <label class="block text-sm">Kata sandi
                <input type="password" name="password" class="input mt-1" required>
            </label>
            <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" class="checkbox checkbox-primary"> Ingat saya</label>
            <button class="btn btn-primary">Masuk</button>
            <a href="{{ route('home') }}" class="text-center text-sm">Kembali ke beranda</a>
        </div>
    </form>
</body>
</html>
