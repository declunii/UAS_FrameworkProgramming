<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Jelajahi Sulawesi Utara') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-base-200 font-sans antialiased">
    <div class="bg-slate-900 text-xs text-slate-300">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2">
            <span class="flex items-center gap-1.5"><x-icon name="calendar" class="size-4" /> {{ now()->translatedFormat('l, d F Y') }}</span>
            <a href="{{ route('login') }}" class="flex items-center gap-1.5 hover:text-white"><x-icon name="user" class="size-4" /> Admin</a>
        </div>
    </div>

    <header x-data="{ menuOpen: false }" class="sticky top-0 z-30 bg-base-100 shadow-sm">
        <div class="navbar mx-auto max-w-7xl px-4 py-3">
            <div class="navbar-start">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-primary text-white"><x-icon name="newspaper" class="size-6" /></span>
                    <span class="text-2xl font-extrabold tracking-tight">Wisata<span class="text-primary">Sulut</span></span>
                </a>
            </div>
            <div class="navbar-end gap-2">
                <a href="{{ route('login') }}" class="btn btn-primary btn-soft btn-sm hidden md:inline-flex"><x-icon name="user" class="size-4" /> Masuk Admin</a>
                <button @click="menuOpen = !menuOpen" class="btn btn-text btn-square md:hidden" aria-label="Menu">
                    <x-icon name="menu" class="size-6" x-show="!menuOpen" />
                    <x-icon name="x-mark" class="size-6" x-show="menuOpen" x-cloak />
                </button>
            </div>
        </div>
        <nav class="bg-primary">
            <div :class="menuOpen ? 'block' : 'hidden'" class="mx-auto hidden max-w-7xl px-4 md:block">
                <ul class="flex flex-col py-2 text-sm font-semibold text-primary-content md:flex-row md:items-center md:gap-1 md:py-0">
                    <li>
                        <a href="{{ route('home') }}" class="flex items-center gap-1.5 px-3 py-3 hover:bg-black/15 {{ request()->routeIs('home') ? 'bg-black/20' : '' }}">
                            <x-icon name="home" class="size-4" /> Beranda
                        </a>
                    </li>
                    @foreach ($navCategories as $navCategory)
                        <li>
                            <a href="{{ route('news.category', $navCategory) }}" class="block px-3 py-3 hover:bg-black/15 {{ request()->is('kategori/'.$navCategory->slug) ? 'bg-black/20' : '' }}">{{ $navCategory->name }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-7xl px-4 py-8">
        @yield('content')
    </main>

    <footer class="mt-12 bg-slate-900 text-slate-400">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-12 md:grid-cols-3">
            <div>
                <p class="text-xl font-extrabold text-white">Wisata<span class="text-primary">Sulut</span></p>
                <p class="mt-3 max-w-xs text-sm leading-relaxed">Portal informasi wisata Sulawesi Utara untuk mata kuliah Framework Programming, memakai Laravel, Tailwind CSS, dan Alpine.js.</p>
            </div>
            <div>
                <p class="font-bold text-white">Kategori</p>
                <ul class="mt-3 grid grid-cols-2 gap-2 text-sm">
                    @foreach ($navCategories as $navCategory)
                        <li><a href="{{ route('news.category', $navCategory) }}" class="hover:text-white">{{ $navCategory->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div>
                <p class="font-bold text-white">Redaksi</p>
                <p class="mt-3 text-sm">Program Studi Ilmu Komputer<br>Mata Kuliah Framework Programming</p>
            </div>
        </div>
        <div class="border-t border-white/10 py-4 text-center text-xs">&copy; {{ date('Y') }} WisataSulut. Dibuat dengan Laravel.</div>
    </footer>
</body>
</html>
