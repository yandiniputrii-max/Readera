@extends('layouts.app')

@section('content')
<section class="page-header">
    <small>Dashboard Admin</small>
    <h1 class="page-title">Hai, Admin</h1>
    <p class="subtitle">Kelola kategori, buku, petugas, user, peminjaman, dan laporan dalam satu area yang terorganisir.</p>
</section>

<section class="grid grid-cols-4" style="grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap:1.25rem; margin-top:2rem;">
    <div class="card">
        <p class="small-text">Total Buku</p>
        <h2>{{ $stats['total_books'] }}</h2>
    </div>
    <div class="card">
        <p class="small-text">Total User</p>
        <h2>{{ $stats['total_users'] }}</h2>
    </div>
    <div class="card">
        <p class="small-text">Total Peminjaman</p>
        <h2>{{ $stats['total_peminjaman'] }}</h2>
    </div>
    <div class="card">
        <p class="small-text">Pinjaman Aktif</p>
        <h2>{{ $stats['pending_returns'] }}</h2>
    </div>
</section>

<section style="margin-top:2rem; display:grid; gap:1rem;">
    <div class="card">
        <h2 class="card-title">Menu Cepat</h2>
        <div style="display:flex; flex-wrap:wrap; gap:1rem;">
            <a class="button-small button-secondary" href="{{ route('admin.categories') }}">Kelola Kategori</a>
            <a class="button-small button-secondary" href="{{ route('admin.books') }}">Kelola Buku</a>
            <a class="button-small button-secondary" href="{{ route('admin.staff') }}">Kelola Petugas</a>
            <a class="button-small button-secondary" href="{{ route('admin.users') }}">Kelola User</a>
            <a class="button-small button-secondary" href="{{ route('admin.borrows') }}">Kelola Peminjaman</a>
            <a class="button-small button-secondary" href="{{ route('admin.reports.books') }}">Laporan</a>
        </div>
    </div>
</section>
@endsection
