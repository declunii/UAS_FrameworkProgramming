<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') - Admin {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-base-200">
    <header class="bg-slate-900 text-white">
        <nav class="mx-auto flex max-w-6xl flex-wrap items-center gap-4 px-4 py-3 text-sm font-semibold">
            <span class="mr-auto text-lg font-extrabold">Admin WisataSulut</span>
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.categories.index') }}">Kategori</a>
            <a href="{{ route('admin.posts.index') }}">Artikel</a>
            <a href="{{ route('home') }}">Lihat Situs</a>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-primary btn-sm">Keluar</button></form>
        </nav>
    </header>
    <main class="mx-auto max-w-6xl px-4 py-8">
        <h1 class="mb-6 text-2xl font-extrabold">@yield('title')</h1>
        @if (session('success')) <div class="alert alert-success mb-4">{{ session('success') }}</div> @endif
        @if (session('error')) <div class="alert alert-error mb-4">{{ session('error') }}</div> @endif
        @if ($errors->any())
            <div class="alert alert-error mb-4"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        @yield('content')
    </main>
</body>
</html>
