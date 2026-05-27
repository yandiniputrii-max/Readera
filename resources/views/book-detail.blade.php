@extends('layouts.app')

@section('content')

<section class="page-header">
    <small>Detail Buku</small>

    <h1 class="page-title">
        {{ $book->title }}
    </h1>

    <p class="subtitle">
        {{ $book->author }}
        •
        {{ $book->publisher }}
        •
        {{ $book->category->name }}
    </p>
</section>

<section class="detail-layout">

    {{-- COVER --}}
    <div class="card">

        <div class="book-cover">

            @if($book->cover)

                {{-- COVER DARI STORAGE --}}
                <img
                    src="{{ asset('storage/' . $book->cover) }}"
                    alt="{{ $book->title }}"
                >

            @else

                <div class="cover-empty">
                    📚
                </div>

            @endif

        </div>

        <div class="book-body">

            <p class="badge {{ $book->stock > 0 ? 'badge-success' : 'badge-danger' }}">
                {{ $book->availability }}
            </p>

            <p class="small-text stock-text">
                Stok tersedia:
                <strong>{{ $book->stock }}</strong>
            </p>

            @auth

                @if(auth()->user()->role === 'user')

                    <form
                        action="{{ route('user.borrow', $book) }}"
                        method="POST"
                        style="margin-top:1.5rem;"
                    >
                        @csrf

                        <button
                            class="button"
                            type="submit"
                            {{ $book->stock < 1 ? 'disabled' : '' }}
                        >
                            Ajukan Peminjaman
                        </button>

                    </form>

                @endif

            @else

                <div style="margin-top:1.5rem;">

                    <a
                        class="button"
                        href="{{ route('login') }}"
                    >
                        Login untuk Pinjam
                    </a>

                </div>

            @endauth

        </div>

    </div>

    {{-- DETAIL --}}
    <div class="card detail-card">

        <div class="badge badge-success">
            ● Tersedia
        </div>

        <h2 class="book-title">
            {{ $book->title }}
        </h2>

        <p class="book-author">
            {{ $book->author }}
        </p>

        <div class="info-grid">

            <div class="info-box">
                <span>Penerbit</span>
                <strong>{{ $book->publisher }}</strong>
            </div>

            <div class="info-box">
                <span>Stok Buku</span>
                <strong>{{ $book->stock }}</strong>
            </div>

            <div class="info-box">
                <span>Rating</span>
                <strong>⭐ {{ number_format($book->reviews->avg('rating') ?? 0,1) }}</strong>
            </div>

            <div class="info-box">
                <span>Total Ulasan</span>
                <strong>{{ $book->reviews->count() }} Review</strong>
            </div>

        </div>

        <div class="description-box">

            <h3>Deskripsi Buku</h3>

            <p>
                {{ $book->description ?? 'Belum ada deskripsi buku.' }}
            </p>

        </div>

    </div>

</section>

{{-- ULASAN --}}
<section class="review-section">

    <h2 class="card-title">
        Ulasan Pembaca
    </h2>

    <div class="review-grid">

        @forelse($reviews as $review)

            <div class="review-card">

                <p class="review-user">
                    {{ $review->user->name }}
                </p>

                <p class="small-text">
                    ⭐ {{ $review->rating }}/5
                </p>

                <p class="review-text">
                    {{ $review->comment }}
                </p>

            </div>

        @empty

            <p class="small-text">
                Belum ada ulasan untuk buku ini.
            </p>

        @endforelse

    </div>

</section>

<style>

.detail-layout{
    display:grid;
    grid-template-columns:340px 1fr;
    gap:2rem;
    margin-top:2rem;
}

.book-cover{
    width:100%;
    height:520px;
    border-radius:28px;
    overflow:hidden;
    background:linear-gradient(135deg,#7c3aed,#ec4899);
}

.book-cover img{
    width:100%;
    height:100%;
    object-fit:cover;
    display:block;
}

.cover-empty{
    width:100%;
    height:100%;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:90px;
}

.book-body{
    margin-top:1.5rem;
}

.stock-text{
    margin-top:1rem;
}

.detail-card{
    padding:3rem;
}

.book-title{
    font-size:5rem;
    font-weight:800;
    margin:1.5rem 0 .5rem;
    line-height:1;
}

.book-author{
    font-size:2rem;
    color:#d8b4fe;
    font-weight:600;
    margin-bottom:2rem;
}

.info-grid{
    display:grid;
    grid-template-columns:repeat(2,1fr);
    gap:1.25rem;
}

.info-box{
    background:rgba(255,255,255,.04);
    border:1px solid rgba(255,255,255,.05);
    border-radius:24px;
    padding:1.5rem;
}

.info-box span{
    display:block;
    color:#9ca3af;
    margin-bottom:.6rem;
}

.info-box strong{
    font-size:1.8rem;
    color:white;
}

.description-box{
    margin-top:2rem;
}

.description-box h3{
    font-size:1.5rem;
    margin-bottom:1rem;
}

.description-box p{
    color:#d1d5db;
    line-height:1.9;
}

.review-section{
    margin-top:3rem;
}

.review-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:1rem;
    margin-top:1.5rem;
}

.review-card{
    background:rgba(255,255,255,.04);
    border:1px solid rgba(255,255,255,.05);
    border-radius:24px;
    padding:1.5rem;
}

.review-user{
    font-weight:700;
    margin-bottom:.5rem;
}

.review-text{
    margin-top:1rem;
    color:#d1d5db;
}

@media(max-width:900px){

    .detail-layout{
        grid-template-columns:1fr;
    }

    .book-title{
        font-size:3.5rem;
    }

}

</style>

@endsection