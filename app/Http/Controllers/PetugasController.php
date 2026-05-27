<?php

namespace App\Http\Controllers;

use App\Models\Borrow;
use Illuminate\Http\Request;

class PetugasController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Borrow::with(['book', 'user'])->latest();

        // SEARCH
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->whereHas('book', function ($book) use ($search) {
                    $book->where('title', 'like', "%{$search}%");
                })

                ->orWhereHas('user', function ($user) use ($search) {
                    $user->where('name', 'like', "%{$search}%");
                })

                ->orWhere('status', 'like', "%{$search}%");
            });
        }

        $latestBorrows = $query->take(6)->get();

        $peminjamanAktif = Borrow::where('status', 'Dipinjam')->count();

        $menungguKonfirmasi = Borrow::where('status', 'Menunggu Konfirmasi')->count();

        $totalPeminjaman = Borrow::count();

        return view('admin.petugas-dashboard', compact(
            'latestBorrows',
            'peminjamanAktif',
            'menungguKonfirmasi',
            'totalPeminjaman'
        ));
    }

    public function peminjaman(\Illuminate\Http\Request $request)
{
    $query = \App\Models\Borrow::with(['book','user'])->latest();

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $borrows = $query->paginate(12);

    return view('admin.petugas-peminjaman', compact('borrows'));
}

    public function approve(Borrow $borrow)
    {
        $borrow->update([
            'status' => 'Dipinjam'
        ]);

        return back()->with('success','Peminjaman disetujui.');
    }

    public function reject(Borrow $borrow)
    {
        $borrow->update([
            'status' => 'Ditolak'
        ]);

        return back()->with('success','Peminjaman ditolak.');
    }

    public function returnBook(Borrow $borrow)
    {
        $borrow->update([
            'status' => 'Dikembalikan',
            'returned_at' => now()
        ]);

        return back()->with('success','Buku berhasil dikembalikan.');
    }
    public function detail(\App\Models\Borrow $borrow)
{
    $borrow->load(['book','user']);

    return view('admin.petugas-borrow-detail', compact('borrow'));
}
public function laporan()
{
    $borrows = \App\Models\Borrow::with(['book','user'])
        ->latest()
        ->get();

    $total = \App\Models\Borrow::count();
    $dipinjam = \App\Models\Borrow::where('status', 'Dipinjam')->count();
    $dikembalikan = \App\Models\Borrow::where('status', 'Dikembalikan')->count();
    $menunggu = \App\Models\Borrow::where('status', 'Menunggu Konfirmasi')->count();
    $ditolak = \App\Models\Borrow::where('status', 'Ditolak')->count();

    return view('admin.petugas-laporan', compact(
        'borrows',
        'total',
        'dipinjam',
        'dikembalikan',
        'menunggu',
        'ditolak'
    ));
}

public function books(\Illuminate\Http\Request $request)
{
    $query = \App\Models\Book::query();

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('author', 'like', "%{$search}%")
              ->orWhere('publisher', 'like', "%{$search}%");
        });
    }

    if ($request->sort === 'az') {
        $query->orderBy('title', 'asc');
    } elseif ($request->sort === 'stok_terbanyak') {
        $query->orderByDesc('stock');
    } elseif ($request->sort === 'stok_menipis') {
        $query->where('stock', '>', 0)->orderBy('stock', 'asc');
    } elseif ($request->sort === 'habis') {
        $query->where('stock', 0);
    } else {
        $query->latest();
    }

    $books = $query->get();

    $totalBuku = \App\Models\Book::count();
    $bukuTersedia = \App\Models\Book::where('stock', '>', 3)->count();
    $stokMenipis = \App\Models\Book::whereBetween('stock', [1, 3])->count();
    $bukuHabis = \App\Models\Book::where('stock', 0)->count();

    return view('admin.petugas-books', compact(
        'books',
        'totalBuku',
        'bukuTersedia',
        'stokMenipis',
        'bukuHabis'
    ));
}

}