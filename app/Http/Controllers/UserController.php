<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Review;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function dashboard()
    {
        $books = Book::with('reviews')
            ->latest()
            ->take(6)
            ->get();

        return view('admin.user-dashboard', compact('books'));
    }

    public function catalog(Request $request)
{
    $query = Book::with(['reviews', 'category']);

    // SEARCH
    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->where('title', 'like', "%{$search}%")
              ->orWhere('author', 'like', "%{$search}%")
              ->orWhere('publisher', 'like', "%{$search}%");
        });
    }

    // FILTER KATEGORI
    if ($request->filled('category')) {
        $query->whereHas('category', function ($q) use ($request) {
            $q->where('name', $request->category);
        });
    }

    // SORT
    if ($request->sort === 'az') {
        $query->orderBy('title');
    } elseif ($request->sort === 'stok') {
        $query->orderByDesc('stock');
    } else {
        $query->latest();
    }

    $books = $query->get();

$categories = Category::all();


    return view('admin.user-catalog', compact('books', 'categories'));
}

    public function showBook(Book $book)
    {
        $book->load('reviews.user');

        $relatedBooks = Book::with('reviews')
            ->where('id', '!=', $book->id)
            ->latest()
            ->take(4)
            ->get();

        return view('admin.user-book-detail', compact('book', 'relatedBooks'));
    }

    public function borrow(Book $book)
    {
        if ($book->stock < 1) {
            return back()->with('error', 'Maaf, stok buku tidak mencukupi.');
        }

        Borrow::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'borrow_date' => now(),
            'due_date' => now()->addDays(7),
            'status' => 'Menunggu Konfirmasi',
        ]);

        return redirect('/user/borrows')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim.');
    }

    public function borrows()
    {
        $borrows = Borrow::with('book')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('admin.user-borrows', compact('borrows'));
    }

    public function history()
    {
        $borrows = Borrow::with('book')
            ->where('user_id', Auth::id())
            ->where('status', 'Dikembalikan')
            ->latest()
            ->get();

        return view('admin.user-history', compact('borrows'));
    }

    public function returnBook(Borrow $borrow)
    {
        if ($borrow->user_id !== Auth::id()) {
            abort(403);
        }

        if ($borrow->status !== 'Dipinjam') {
            return back()->with('error', 'Buku sudah dikembalikan.');
        }

        $borrow->update([
            'status' => 'Dikembalikan',
            'return_date' => now(),
        ]);

        $borrow->book->increment('stock');

        return redirect('/user/history')
            ->with('success', 'Pengembalian berhasil dicatat.');
    }

    public function favorites()
    {
        $favorites = Auth::user()
            ->favorites()
            ->with('book.reviews')
            ->latest()
            ->get();

        return view('admin.user-favorites', compact('favorites'));
    }

    public function storeReview(Request $request, Book $book)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1200',
        ]);

        Review::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Ulasan berhasil ditambahkan.');
    }

    public function updateReview(Request $request, Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1200',
        ]);

        $review->update([
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return back()->with('success', 'Ulasan berhasil diperbarui.');
    }

    public function destroyReview(Review $review)
    {
        if ($review->user_id !== Auth::id()) {
            abort(403);
        }

        $review->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }

    public function printBorrow(Borrow $borrow)
    {
        if ($borrow->user_id !== Auth::id()) {
            abort(403);
        }

        return view('admin.user-borrow-detail', compact('borrow'));
    }

    public function printReturn(Borrow $borrow)
    {
        if ($borrow->user_id !== Auth::id()) {
            abort(403);
        }

        return view('admin.user-return-detail', compact('borrow'));
    }

    public function toggleFavorite(Book $book)
{
    $user = auth()->user();

    if ($user->favorites()->where('book_id', $book->id)->exists()) {

        $user->favorites()->detach($book->id);

    } else {

        $user->favorites()->attach($book->id);
    }

    return back();
}
}