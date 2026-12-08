@extends('layouts.admin')
@section('title', 'Kategori')
@section('content')
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary mb-4">Tambah Kategori</a>
    <div class="card overflow-x-auto">
        <table class="table">
            <thead><tr><th>Nama</th><th>Jumlah Artikel</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category->name }}</td>
                        <td>{{ $category->posts_count }}</td>
                        <td class="flex gap-2">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-soft btn-sm">Ubah</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-error btn-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $categories->links() }}</div>
@endsection
