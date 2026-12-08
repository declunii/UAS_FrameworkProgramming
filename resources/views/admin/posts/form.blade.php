@extends('layouts.admin')
@section('title', $post->exists ? 'Ubah Artikel' : 'Tambah Artikel')
@section('content')
    <form method="POST" enctype="multipart/form-data" action="{{ $post->exists ? route('admin.posts.update', $post) : route('admin.posts.store') }}" class="card gap-4 p-6">
        @csrf
        @if ($post->exists) @method('PUT') @endif
        <label class="block">Judul <input name="title" value="{{ old('title', $post->title) }}" class="input mt-1" required></label>
        <label class="block">Kategori
            <select name="category_id" class="select mt-1" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $post->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </label>
        <label class="block">Ringkasan <textarea name="excerpt" class="textarea mt-1" rows="2">{{ old('excerpt', $post->excerpt) }}</textarea></label>
        <label class="block">Isi (pisahkan paragraf dengan baris kosong) <textarea name="body" class="textarea mt-1" rows="10" required>{{ old('body', $post->body) }}</textarea></label>
        <label class="block">Gambar (maks. 2 MB) <input type="file" name="image" accept="image/*" class="input mt-1"></label>
        @if ($post->image) <img src="{{ $post->image_url }}" alt="" class="w-48 rounded-lg"> @endif
        <label class="flex items-center gap-2"><input type="checkbox" name="is_published" value="1" class="checkbox checkbox-primary" @checked(old('_token') ? old('is_published') : $post->is_published)> Terbitkan</label>
        <label class="flex items-center gap-2"><input type="checkbox" name="is_featured" value="1" class="checkbox checkbox-primary" @checked(old('_token') ? old('is_featured') : $post->is_featured)> Tampilkan di Slider</label>
        <button class="btn btn-primary">Simpan</button>
    </form>
@endsection
