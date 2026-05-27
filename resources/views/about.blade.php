@extends('layouts.app')

@section('content')
<section class="page-header">
    <small>Tentang Readera</small>
    <h1 class="page-title">Perpustakaan digital yang dirancang untuk masa depan</h1>
    <p class="subtitle">Readera hadir sebagai platform perpustakaan modern untuk sekolah, kampus, dan komunitas pembaca yang menginginkan pengalaman peminjaman cepat, tampilan elegan, dan sistem manajemen cerdas.</p>
</section>

<section class="grid grid-cols-2" style="grid-template-columns: repeat(auto-fit,minmax(280px,1fr)); gap:1.5rem; margin-top:2rem;">
    <div class="card">
        <h2 class="card-title">Fitur Unggulan</h2>
        <ul class="small-text" style="padding-left:1rem;">
            <li>Login multi-role (Admin, Petugas, User)</li>
            <li>Dashboard dinamis sesuai peran</li>
            <li>Manajemen buku dengan upload cover</li>
            <li>Peminjaman online & bukti cetak</li>
            <li>Desain responsive dan premium</li>
        </ul>
    </div>
    <div class="card">
        <h2 class="card-title">Visi Readera</h2>
        <p class="card-text">Membawa pengalaman perpustakaan tradisional ke dalam era digital dengan tampilan modern, navigasi intuitif, dan dukungan laporan lengkap bagi pengelola.</p>
    </div>
</section>
@endsection
