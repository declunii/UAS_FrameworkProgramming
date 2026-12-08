@extends('layouts.admin')
@section('title', 'Artikel')
@section('content')
    <a href="{{ route('admin.posts.create') }}" class="btn btn-primary mb-4">Tambah Artikel</a>
    <div class="card overflow-x-auto">
        <table class="table">
            <thead><tr><th>Judul</th><th>Kategori</th><th>Status</th><th>Slider</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach ($posts as $post)
                    <tr>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->category->name }}</td>
                        <td>{{ $post->is_published ? 'Terbit' : 'Draft' }}</td>
                        <td>{{ $post->is_featured ? 'Ya' : '-' }}</td>
                        <td class="flex gap-2">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-soft btn-sm">Ubah</a>
                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Hapus artikel ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-error btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $posts->links() }}</div>
@endsection
