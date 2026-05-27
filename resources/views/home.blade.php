@extends('layouts.app')

@section('content')
<section class="hero-card">
    <small>Perpustakaan Digital Modern</small>
    <h1 class="page-title">Selamat datang di Readera</h1>
    <p class="subtitle">Sistem perpustakaan digital premium dengan katalog buku modern, peminjaman online, dan dashboard multi-role untuk Admin, Petugas, dan User.</p>
    <div style="margin-top:2rem; display:flex; flex-wrap:wrap; gap:1rem;">
        <a class="button" href="{{ route('catalog') }}">Lihat Katalog</a>
        <a class="button-secondary" href="{{ route('about') }}">Tentang Kami</a>
    </div>
</section>

<section style="margin-top:2rem;">
    <div class="grid grid-cols-3" style="grid-template-columns: repeat(auto-fit,minmax(220px,1fr));">
        @foreach($featured as $book)
            <article class="card book-card">
                <img class="cover" src="{{ $book->cover ? asset('covers/' . $book->cover) : 'https://via.placeholder.com/400x300?text=Book' }}" alt="{{ $book->title }}">
                <div class="book-body">
                    <h3 class="card-title">{{ $book->title }}</h3>
                    <p class="small-text">{{ $book->author }} • {{ $book->category->name }}</p>
                    <p class="small-text" style="margin:0.8rem 0 0;">{{ Str::limit($book->description, 100) }}</p>
                    <div style="margin-top:1rem; display:flex; justify-content:space-between; align-items:center; gap:0.75rem; flex-wrap:wrap;">
                        <span class="badge {{ $book->stock > 0 ? 'badge-success' : 'badge-danger' }}">{{ $book->availability }}</span>
                        <a class="button-small button-secondary" href="{{ route('book.show', $book) }}">Detail</a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
@endsection
