@extends('layouts.app')

@section('content')
<section class="page-header">
    <small>Admin / Buku</small>
    <h1 class="page-title">Kelola Data Buku</h1>
    <p class="subtitle">Tambah cover, atur kategori, dan kelola stok buku secara profesional.</p>
</section>

<section class="card" style="margin-top:2rem;">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem;">
        <h2 class="card-title">Daftar Buku</h2>
        <a class="button-small button" href="{{ route(request()->routeIs('admin.*') ? 'admin.books.create' : 'staff.books.create') }}">Tambah Buku</a>
    </div>
    <div style="overflow-x:auto; margin-top:1rem;">
        <table class="table">
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->category->name }}</td>
                        <td>{{ $book->author }}</td>
                        <td>{{ $book->stock }}</td>
                        <td>
                            <a class="button-small button-secondary" href="{{ route(request()->routeIs('admin.*') ? 'admin.books.edit' : 'staff.books.edit', $book) }}">Edit</a>
                            <form action="{{ route(request()->routeIs('admin.*') ? 'admin.books.destroy' : 'staff.books.destroy', $book) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button class="button-small button-ghost" type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</section>
@endsection
