@extends('layouts.admin')
@section('title', $category->exists ? 'Ubah Kategori' : 'Tambah Kategori')
@section('content')
    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="card gap-4 p-6">
        @csrf
        @if ($category->exists) @method('PUT') @endif
        <label class="block">Nama <input name="name" value="{{ old('name', $category->name) }}" class="input mt-1" required></label>
        <label class="block">Deskripsi <input name="description" value="{{ old('description', $category->description) }}" class="input mt-1"></label>
        <button class="btn btn-primary">Simpan</button>
    </form>
@endsection
