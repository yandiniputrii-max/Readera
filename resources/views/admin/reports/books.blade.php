@extends('layouts.app')

@section('content')
<section class="page-header">
    <small>Admin / Laporan</small>
    <h1 class="page-title">Cetak Data Buku</h1>
    <p class="subtitle">Laporan lengkap semua buku dalam sistem, siap dicetak untuk arsip dan evaluasi.</p>
</section>

<section class="card" style="margin-top:2rem; overflow-x:auto;">
    <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
        <h2 class="card-title">Laporan Buku</h2>
        <button class="button-small button" onclick="printPage()">Cetak Laporan</button>
    </div>
    <table class="table" style="margin-top:1rem;">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Penulis</th>
                <th>Kategori</th>
                <th>Stok</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
                <tr>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->category->name }}</td>
                    <td>{{ $book->stock }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</section>
@endsection
