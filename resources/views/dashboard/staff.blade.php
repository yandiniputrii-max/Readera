@extends('layouts.app')

@section('content')
<section class="page-header">
    <small>Dashboard Petugas</small>
    <h1 class="page-title">Hai, Petugas</h1>
    <p class="subtitle">Pantau buku dan kelola peminjaman dengan cepat untuk pengalaman layanan perpustakaan lebih profesional.</p>
</section>

<section class="grid grid-cols-3" style="grid-template-columns: repeat(auto-fit,minmax(220px,1fr)); gap:1.25rem; margin-top:2rem;">
    <div class="card">
        <p class="small-text">Total Buku</p>
        <h2>{{ $stats['total_books'] }}</h2>
    </div>
    <div class="card">
        <p class="small-text">Total Peminjaman</p>
        <h2>{{ $stats['total_peminjaman'] }}</h2>
    </div>
    <div class="card">
        <p class="small-text">Pinjaman Aktif</p>
        <h2>{{ $stats['active_loans'] }}</h2>
    </div>
</section>

<section style="margin-top:2rem; display:flex; flex-wrap:wrap; gap:1rem;">
    <a class="button-small button-secondary" href="{{ route('staff.books') }}">Kelola Buku</a>
    <a class="button-small button-secondary" href="{{ route('staff.borrows') }}">Kelola Peminjaman</a>
    <a class="button-small button-secondary" href="{{ route('staff.reports.books') }}">Cetak Buku</a>
    <a class="button-small button-secondary" href="{{ route('staff.reports.peminjaman') }}">Cetak Peminjaman</a>
</section>
@endsection
