@extends('layouts.app')

@section('content')
<section class="page-header">
    <small>Kontak Kami</small>
    <h1 class="page-title">Hubungi tim Readera</h1>
    <p class="subtitle">Butuh informasi lebih lanjut? Silakan kirim pesan dan tim kami akan membantu Anda dalam waktu singkat.</p>
</section>

<section class="grid grid-cols-2" style="grid-template-columns: repeat(auto-fit,minmax(280px,1fr)); gap:1.5rem; margin-top:2rem;">
    <div class="card">
        <h2 class="card-title">Alamat</h2>
        <p class="card-text">Jl. Startup No. 10, Jakarta, Indonesia</p>
        <p class="card-text">Email: support@readera.test</p>
        <p class="card-text">Telepon: 0812-3456-7890</p>
    </div>
    <div class="form-card">
        <h2 class="card-title">Kirim Pesan</h2>
        <form>
            <label for="name">Nama</label>
            <input id="name" class="input" type="text" placeholder="Nama lengkap">
            <label for="email" style="margin-top:1rem;">Email</label>
            <input id="email" class="input" type="email" placeholder="Email Anda">
            <label for="message" style="margin-top:1rem;">Pesan</label>
            <textarea id="message" class="textarea" rows="5" placeholder="Tulis pesan Anda di sini..."></textarea>
            <button type="button" class="button" style="margin-top:1rem;">Kirim Pesan</button>
        </form>
    </div>
</section>
@endsection
