@extends('layouts.admin')
@section('title', 'Dashboard')
@section('content')
    <div class="grid gap-4 sm:grid-cols-4">
        @foreach ($stats as $label => $value)
            <div class="card p-5"><p class="text-sm">{{ $label }}</p><p class="text-3xl font-extrabold">{{ $value }}</p></div>
        @endforeach
    </div>
    <div class="card mt-6 p-5">
        <h2 class="mb-3 font-bold">Artikel terakhir ditambahkan</h2>
        <ul class="space-y-2">
            @foreach ($recentPosts as $post)
                <li><a href="{{ route('admin.posts.edit', $post) }}" class="link link-primary">{{ $post->title }}</a> — {{ $post->category->name }}</li>
            @endforeach
        </ul>
    </div>
@endsection
