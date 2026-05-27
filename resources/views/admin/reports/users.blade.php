@extends('layouts.app')

@section('content')
<section class="page-header">
    <small>Admin / Laporan</small>
    <h1 class="page-title">Cetak Data User</h1>
    <p class="subtitle">Daftar seluruh anggota pengguna yang terdaftar.</p>
</section>

<section class="card" style="margin-top:2rem; overflow-x:auto;">
    <div style="display:flex; justify-content:space-between; flex-wrap:wrap; gap:1rem;">
        <h2 class="card-title">Laporan User</h2>
        <button class="button-small button" onclick="printPage()">Cetak Laporan</button>
    </div>
    <table class="table" style="margin-top:1rem;">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Telepon</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '-' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</section>
@endsection
