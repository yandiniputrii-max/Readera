@extends('layouts.app')

@section('content')
<section class="page-header">
    <small>Dashboard User</small>
    <h1 class="page-title">Hai, {{ auth()->user()->name }}</h1>
    <p class="subtitle">Lihat status pinjaman, cetak bukti, dan gunakan katalog Readera untuk menemukan buku favorit.</p>
</section>

<section class="grid grid-cols-3" style="grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap:1.25rem; margin-top:2rem;">
    <div class="card">
        <p class="small-text">Riwayat Peminjaman</p>
        <h2>{{ $stats['my_loans'] }}</h2>
    </div>
    <div class="card">
        <p class="small-text">Pinjaman Aktif</p>
        <h2>{{ $stats['active_loans'] }}</h2>
    </div>
    <div class="card">
        <p class="small-text">Telah Dikembalikan</p>
        <h2>{{ $stats['returned_loans'] }}</h2>
    </div>
</section>

<section style="margin-top:2rem; display:flex; flex-wrap:wrap; gap:1rem;">
    <a class="button-small button-secondary" href="{{ route('catalog') }}">Jelajahi Buku</a>
    <a class="button-small button-secondary" href="{{ route('user.history') }}">Lihat Riwayat</a>
</section>
@endsection
