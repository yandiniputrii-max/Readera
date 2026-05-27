@extends('layouts.app')

@section('content')
<section class="page-header">
    <small>Buku</small>
    <h1 class="page-title">{{ isset($book) ? 'Edit Buku' : 'Tambah Buku' }}</h1>
    <p class="subtitle">Kelola detail buku dengan informasi kategori, penulis, penerbit, dan cover yang menarik.</p>
</section>

<section class="form-card" style="max-width:700px; margin-top:2rem;">
    <form method="POST" action="{{ isset($book) ? route(request()->routeIs('admin.*') ? 'admin.books.update' : 'staff.books.update', $book) : route(request()->routeIs('admin.*') ? 'admin.books.store' : 'staff.books.store') }}" enctype="multipart/form-data">
        @csrf
        @if(isset($book))
            @method('PUT')
        @endif

        <label for="title">Judul Buku</label>
        <input id="title" class="input" type="text" name="title" value="{{ old('title', $book->title ?? '') }}" required>

        <label for="author" style="margin-top:1rem;">Penulis</label>
        <input id="author" class="input" type="text" name="author" value="{{ old('author', $book->author ?? '') }}" required>

        <label for="publisher" style="margin-top:1rem;">Penerbit</label>
        <input id="publisher" class="input" type="text" name="publisher" value="{{ old('publisher', $book->publisher ?? '') }}" required>

        <div class="form-row" style="grid-template-columns: 1fr 1fr; margin-top:1rem;">
            <div>
                <label for="category_id">Kategori</label>
                <select id="category_id" class="select" name="category_id" required>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $book->category_id ?? '') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="stock">Stok</label>
                <input id="stock" class="input" type="number" min="0" name="stock" value="{{ old('stock', $book->stock ?? 0) }}" required>
            </div>
        </div>

        <label for="description" style="margin-top:1rem;">Deskripsi</label>
        <textarea id="description" class="textarea" name="description" rows="6">{{ old('description', $book->description ?? '') }}</textarea>

        <label for="cover" style="margin-top:1rem;">Cover Buku</label>
        <input id="cover" class="input" type="file" name="cover" accept="image/*">
        @if(isset($book) && $book->cover)
            <p class="small-text">Cover saat ini: {{ $book->cover }}</p>
        @endif

        <button class="button" type="submit" style="margin-top:1rem;">{{ isset($book) ? 'Perbarui Buku' : 'Simpan Buku' }}</button>
    </form>
</section>
@endsection
