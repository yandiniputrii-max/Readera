<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Category;
use App\Models\User;
use App\Models\Review;
use Illuminate\Http\Request;


class AdminController extends Controller
{
    public function categories()
{
    $categories = \App\Models\Category::withCount('books')->latest()->get();

    return view('admin.categories', compact('categories'));
}

    public function categoriesCreate()
    {
        return view('admin.category-form');
    }

    public function categoriesStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'description' => 'nullable|string|max:600',
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => str()->slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil disimpan');
    }

    public function categoriesEdit(Category $category)
    {
        return view('admin.category-form', compact('category'));
    }

    public function categoriesUpdate(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:191',
            'description' => 'nullable|string|max:600',
        ]);

        $category->update([
            'name' => $request->name,
            'slug' => str()->slug($request->name),
            'description' => $request->description,
        ]);

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil diperbarui');
    }

    public function categoriesDestroy(Category $category)
    {
        $category->delete();

        return redirect()->route('admin.categories')->with('success', 'Kategori berhasil dihapus');
    }

    public function books()
    {
        $books = Book::with('category')->orderByDesc('created_at')->paginate(12);
        $categories = Category::orderBy('name')->get();
        return view('admin.books', compact('books', 'categories'));
    }

    public function booksCreate()
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.book-form', compact('categories'));
    }

    public function booksStore(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1200',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            $filename = time() . '_' . $request->file('cover')->getClientOriginalName();
            $request->file('cover')->move(public_path('covers'), $filename);
            $data['cover'] = $filename;
        }

        $data['status'] = $request->stock > 0 ? 'Tersedia' : 'Habis';
        $data['published_at'] = now();

        Book::create($data);

        return redirect()->route('admin.books')->with('success', 'Data buku tersimpan.');
    }

    public function booksEdit(Book $book)
    {
        $categories = Category::orderBy('name')->get();
        return view('admin.book-form', compact('book', 'categories'));
    }

    public function booksUpdate(Request $request, Book $book)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string|max:1200',
            'cover' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('cover')) {
            $filename = time() . '_' . $request->file('cover')->getClientOriginalName();
            $request->file('cover')->move(public_path('covers'), $filename);
            $data['cover'] = $filename;
        }

        $data['status'] = $request->stock > 0 ? 'Tersedia' : 'Habis';

        $book->update($data);

        return redirect()->route('admin.books')->with('success', 'Data buku diperbarui.');
    }

    public function booksDestroy(Book $book)
    {
        $book->delete();

        return redirect()->route('admin.books')->with('success', 'Buku berhasil dihapus.');
    }

    public function staff()
    {
        $staff = User::where('role', 'petugas')->orderByDesc('created_at')->get();
        return view('admin.staff', compact('staff'));
    }

    public function staffCreate()
    {
        return view('admin.staff-form');
    }

    public function staffStore(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:30',
            'password' => 'required|string|min:6|confirmed',
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'role' => 'petugas',
            'password' => bcrypt($data['password']),
        ]);

        return redirect()->route('admin.staff')->with('success', 'Data petugas tersimpan.');
    }

    public function staffEdit(User $user)
    {
        return view('admin.staff-form', compact('user'));
    }

    public function staffUpdate(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ]);

        if (! empty($data['password'])) {
            $user->update(['password' => bcrypt($data['password'])]);
        }

        return redirect()->route('admin.staff')->with('success', 'Data petugas diperbarui.');
    }

    public function staffDestroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.staff')->with('success', 'Petugas berhasil dihapus.');
    }

    public function users(Request $request)
{
    $search = $request->search;

    $users = User::where('role', 'user')
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->paginate(12);

    return view('admin.users', compact('users'));
}

public function destroyUser(User $user)
{
    if ($user->role === 'admin') {
        return back()->with('error', 'Admin tidak dapat dihapus.');
    }

    $user->delete();

    return back()->with('success', 'User berhasil dihapus.');
}

    public function usersEdit(User $user)
    {
        return view('admin.user-form', compact('user'));
    }

    public function usersUpdate(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'password' => 'nullable|string|min:6|confirmed',
        ]);

        $user->update([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
        ]);

        if (! empty($data['password'])) {
            $user->update(['password' => bcrypt($data['password'])]);
        }

        return redirect()->route('admin.users')->with('success', 'Data user diperbarui.');
    }

    public function usersDestroy(User $user)
    {
        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus.');
    }

    public function borrows(Request $request)
{
   $query = Borrow::with(['user', 'book'])
    ->whereHas('user', function ($q) {
        $q->where('role', 'user');
    })
    ->latest();

    if ($request->filled('search')) {
        $search = $request->search;

        $query->where(function ($q) use ($search) {
            $q->whereHas('user', function ($userQuery) use ($search) {
                $userQuery->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
            })
            ->orWhereHas('book', function ($bookQuery) use ($search) {
                $bookQuery->where('title', 'like', "%{$search}%")
                          ->orWhere('author', 'like', "%{$search}%");
            });
        });
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $borrows = $query->paginate(12);

    $totalTransaksi = Borrow::count();
    $menunggu = Borrow::where('status', 'Menunggu Konfirmasi')->count();
    $dipinjam = Borrow::where('status', 'Dipinjam')->count();
    $dikembalikan = Borrow::where('status', 'Dikembalikan')->count();
    $ditolak = Borrow::where('status', 'Ditolak')->count();

    return view('admin.borrows', compact(
        'borrows',
        'totalTransaksi',
        'menunggu',
        'dipinjam',
        'dikembalikan',
        'ditolak'
    ));
}

    public function borrowUpdateStatus(Request $request, Borrow $borrow)
    {
        $request->validate(['status' => 'required|in:Dipinjam,Dikembalikan']);

        if ($request->status === 'Dikembalikan' && $borrow->status === 'Dipinjam') {
            $borrow->update([
                'status' => 'Dikembalikan',
                'return_date' => now(),
            ]);
            $borrow->book->increment('stock');
        }

        if ($request->status === 'Dipinjam') {
            $borrow->update(['status' => 'Dipinjam']);
        }

        return redirect()->route('admin.borrows')->with('success', 'Status peminjaman diperbarui.');
    }

    public function reviews()
    {
        $reviews = Review::with(['user', 'book'])->orderByDesc('created_at')->paginate(15);
        return view('admin.reviews', compact('reviews'));
    }

    public function reportsBooks()
    {
        $books = Book::with('category')->orderBy('title')->get();
        return view('admin.reports.books', compact('books'));
    }

    public function reportsUsers()
    {
        $users = User::where('role', 'user')->orderBy('name')->get();
        return view('admin.reports.users', compact('users'));
    }

    public function reportsStaff()
    {
        $staff = User::where('role', 'petugas')->orderBy('name')->get();
        return view('admin.reports.staff', compact('staff'));
    }

    public function reportsBorrows()
    {
        $borrows = Borrow::with(['user', 'book'])->orderByDesc('created_at')->get();
        return view('admin.reports.borrows', compact('borrows'));
    }

    public function dashboard()
{
    $totalBooks = Book::count();

    $totalUsers = User::where('role', 'user')->count();

    $totalPetugas = User::where('role', 'petugas')->count();

    $totalPeminjaman = Borrow::count();

    $totalReviews = Review::count();

    $latestBorrows = Borrow::with(['book','user'])
        ->latest()
        ->take(8)
        ->get();

    $latestBooks = Book::latest()
        ->take(8)
        ->get();

    $popularBooks = Book::withCount('borrows')
        ->orderByDesc('borrows_count')
        ->take(5)
        ->get();

    $activeUsers = User::withCount('borrows')
        ->where('role', 'user')
        ->orderByDesc('borrows_count')
        ->take(5)
        ->get();

    return view('admin.dashboard', compact(
        'totalBooks',
        'totalUsers',
        'totalPetugas',
        'totalPeminjaman',
        'totalReviews',
        'latestBorrows',
        'latestBooks',
        'popularBooks',
        'activeUsers'
    ));

    
}

public function petugas(Request $request)
{
    $search = $request->search;

    $petugas = User::where('role', 'petugas')
        ->when($search, function ($query) use ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        })
        ->latest()
        ->paginate(12);

    return view('admin.petugas', compact('petugas'));
}

public function reviewsDestroy(Review $review)
{
    $review->delete();

    return redirect()->route('admin.reviews')->with('success', 'Ulasan berhasil dihapus.');
}

public function reports()
{
    $totalBooks = Book::count();
    $totalUsers = User::where('role', 'user')->count();
    $totalStaff = User::where('role', 'petugas')->count();
    $totalBorrows = Borrow::count();

   $latestBorrows = Borrow::with(['user', 'book'])
    ->whereHas('user', function ($q) {
        $q->where('role', 'user');
    })
    ->latest()
    ->take(12)
    ->get();

    $dipinjam = Borrow::where('status', 'Dipinjam')->count();
$dikembalikan = Borrow::where('status', 'Dikembalikan')->count();
$menunggu = Borrow::where('status', 'Menunggu Konfirmasi')->count();
$ditolak = Borrow::where('status', 'Ditolak')->count();

$popularBooks = Book::withCount('borrows')
    ->orderByDesc('borrows_count')
    ->take(5)
    ->get();

    return view('admin.reports', compact(
    'totalBooks',
    'totalUsers',
    'totalStaff',
    'totalBorrows',
    'latestBorrows',
    'dipinjam',
    'dikembalikan',
    'menunggu',
    'ditolak',
    'popularBooks'
));
    
}

}
