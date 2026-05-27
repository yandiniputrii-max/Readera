@extends('layouts.app')

@section('content')
<section class="page-header">
    <small>Katalog Buku</small>
    <h1 class="page-title">Temukan buku favoritmu</h1>
    <p class="subtitle">Cari berdasarkan judul atau kategori. Sistem Readera memudahkan browsing koleksi buku modern dengan tampilan Netflix-style.</p>
</section>

<section style="margin-top:2rem; display:flex; flex-wrap:wrap; gap:1rem; align-items:center; justify-content:space-between;">
    <form action="{{ route('catalog') }}" method="GET" style="flex:1; min-width:220px; display:flex; gap:0.75rem;">
        <input class="input" type="search" name="search" placeholder="Cari judul buku..." value="{{ request('search') }}">
        <button class="button" type="submit">Cari</button>
    </form>
    <form action="{{ route('catalog') }}" method="GET" style="min-width:220px;">
        <select class="select" name="category" onchange="this.form.submit()">
            <option value="">Semua Kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
            @endforeach
        </select>
    </form>
</section>

<section style="margin-top:1.5rem;">
    <div class="grid grid-cols-4" style="grid-template-columns: repeat(auto-fit,minmax(240px,1fr));">
        @forelse($books as $book)
            <article class="card book-card">
                <img class="cover" src="{{ $book->cover ? asset('covers/' . $book->cover) : 'https://via.placeholder.com/400x300?text=Book' }}" alt="{{ $book->title }}">
                <div class="book-body">
                    <h3 class="card-title">{{ $book->title }}</h3>
                    <p class="small-text">{{ $book->author }} • {{ $book->category->name }}</p>
                    <p class="small-text" style="margin-top:0.8rem;">Stok: {{ $book->stock }} | Status: {{ $book->status }}</p>
                    <div style="margin-top:1rem; display:flex; justify-content:space-between; align-items:center; gap:0.75rem; flex-wrap:wrap;">
                        <span class="badge {{ $book->stock > 0 ? 'badge-success' : 'badge-danger' }}">{{ $book->availability }}</span>
                        <a class="button-small button-secondary" href="{{ route('book.show', $book) }}">Lihat</a>
                    </div>
                </div>
            </article>
        @empty
            <p>Tidak ada buku yang sesuai pencarian.</p>
        @endforelse
    </div>

    <div style="margin-top:1.5rem;">
        {{ $books->withQueryString()->links() }}
    </div>
</section>
@endsection
