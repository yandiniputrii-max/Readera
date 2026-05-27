<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use App\Http\Controllers\ReviewController;
use App\Models\Book;

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    $books = Book::latest()->take(4)->get();

    return view('welcome', compact('books'));
});

/*
|--------------------------------------------------------------------------
| REDIRECT ROLE
|--------------------------------------------------------------------------
*/

Route::get('/redirect', function () {
    $user = Auth::user();

    if ($user->role === 'admin') {
        return redirect('/admin/dashboard');
    }

    if ($user->role === 'petugas') {
        return redirect('/petugas/dashboard');
    }

    return redirect('/user/dashboard');
})->middleware('auth');

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin/dashboard', function () {
    $totalBooks = \App\Models\Book::count();
    $totalUsers = \App\Models\User::where('role', 'user')->count();
    $totalPetugas = \App\Models\User::where('role', 'petugas')->count();
    $totalPeminjaman = \App\Models\Borrow::count();
    $latestBooks = \App\Models\Book::latest()->take(5)->get();
    $latestBorrows = \App\Models\Borrow::with(['book', 'user'])
    ->latest()
    ->take(8)
    ->get();

    return view('admin.dashboard', compact(
        'totalBooks',
        'totalUsers',
        'totalPetugas',
        'totalPeminjaman',
        'latestBooks',
        'latestBorrows',
    ));
})->middleware('auth');

Route::prefix('admin')->middleware(['auth'])->group(function () {

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // KELOLA BUKU
    Route::get('/books', [AdminController::class, 'books'])
        ->name('admin.books');

    // KATEGORI
    Route::get('/categories', [AdminController::class, 'categories'])
        ->name('admin.categories');

    // USER
    Route::get('/users', [AdminController::class, 'users'])
        ->name('admin.users');

    // PETUGAS
Route::get('/staff', [AdminController::class, 'staff'])
    ->name('admin.staff');

Route::get('/staff/create', [AdminController::class, 'staffCreate'])
    ->name('admin.staff.create');

Route::post('/staff', [AdminController::class, 'staffStore'])
    ->name('admin.staff.store');

Route::get('/staff/{user}/edit', [AdminController::class, 'staffEdit'])
    ->name('admin.staff.edit');

Route::put('/staff/{user}', [AdminController::class, 'staffUpdate'])
    ->name('admin.staff.update');

Route::delete('/staff/{user}', [AdminController::class, 'staffDestroy'])
    ->name('admin.staff.destroy');


    // PEMINJAMAN
    Route::get('/borrows', [AdminController::class, 'borrows'])
        ->name('admin.borrows');

    // ULASAN
    Route::get('/reviews', [AdminController::class, 'reviews'])
        ->name('admin.reviews');
        Route::delete('/reviews/{review}', [AdminController::class, 'reviewsDestroy'])
    ->name('admin.reviews.destroy');

    // LAPORAN
   Route::get('/reports', [AdminController::class, 'reports'])
    ->name('admin.reports');

        Route::get('/categories/create', [AdminController::class, 'categoriesCreate'])
    ->name('admin.categories.create');

Route::post('/categories', [AdminController::class, 'categoriesStore'])
    ->name('admin.categories.store');

Route::get('/categories/{category}/edit', [AdminController::class, 'categoriesEdit'])
    ->name('admin.categories.edit');

Route::put('/categories/{category}', [AdminController::class, 'categoriesUpdate'])
    ->name('admin.categories.update');

Route::delete('/categories/{category}', [AdminController::class, 'categoriesDestroy'])
    ->name('admin.categories.destroy');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
Route::delete('/admin/users/{user}', [AdminController::class, 'destroyUser'])->name('admin.users.delete');
Route::delete('/users/{user}', [AdminController::class, 'usersDestroy'])
    ->name('admin.users.destroy');
    

});
/*
|--------------------------------------------------------------------------
| PETUGAS
|--------------------------------------------------------------------------
*/

Route::get('/petugas/dashboard', function () {
    $totalPeminjaman = \App\Models\Borrow::count();
    $peminjamanAktif = \App\Models\Borrow::where('status', 'Dipinjam')->count();
    $menungguKonfirmasi = \App\Models\Borrow::where('status', 'Menunggu Konfirmasi')->count();

    $latestBorrows = \App\Models\Borrow::with(['book', 'user'])
        ->latest()
        ->take(8)
        ->get();

    return view('admin.petugas-dashboard', compact(
        'totalPeminjaman',
        'peminjamanAktif',
        'menungguKonfirmasi',
        'latestBorrows'
    ));
})->middleware('auth');

Route::post('/petugas/return/{borrow}', function (\App\Models\Borrow $borrow) {
    $borrow->status = 'Dikembalikan';
    $borrow->return_date = now();
    $borrow->save();

    return redirect('/petugas/dashboard');
})->middleware(['auth'])->name('petugas.return');

Route::post('/petugas/approve/{borrow}', function (\App\Models\Borrow $borrow) {
    $borrow->status = 'Dipinjam';
    $borrow->save();

    return redirect('/petugas/dashboard');
})->middleware('auth')->name('petugas.approve');

Route::post('/petugas/reject/{borrow}', function (\App\Models\Borrow $borrow) {
    $borrow->status = 'Ditolak';
    $borrow->save();

    return redirect('/petugas/dashboard');
})->middleware('auth')->name('petugas.reject');

Route::middleware(['auth'])->prefix('petugas')->group(function () {

    Route::get('/dashboard', [App\Http\Controllers\PetugasController::class, 'dashboard'])
        ->name('petugas.dashboard');

    Route::get('/peminjaman', [App\Http\Controllers\PetugasController::class, 'peminjaman'])
        ->name('petugas.peminjaman');

    Route::post('/approve/{borrow}', [App\Http\Controllers\PetugasController::class, 'approve'])
        ->name('petugas.approve');

    Route::post('/reject/{borrow}', [App\Http\Controllers\PetugasController::class, 'reject'])
        ->name('petugas.reject');

    Route::post('/return/{borrow}', [App\Http\Controllers\PetugasController::class, 'returnBook'])
        ->name('petugas.return');

        Route::get('/peminjaman/{borrow}', [App\Http\Controllers\PetugasController::class, 'detail'])
    ->name('petugas.peminjaman.detail');

    Route::get('/laporan', [App\Http\Controllers\PetugasController::class, 'laporan'])
    ->name('petugas.laporan');

   Route::get('/books', [App\Http\Controllers\PetugasController::class, 'books'])
    ->name('petugas.books');
});

/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::get('/user/dashboard', function () {
    return view('admin.user-dashboard');
})->middleware('auth');

Route::get('/user/catalog', [UserController::class, 'catalog'])
    ->middleware('auth')
    ->name('user.catalog');

/*
|--------------------------------------------------------------------------
| DETAIL BUKU
|--------------------------------------------------------------------------
*/

Route::get('/user/books/{book}', function (\App\Models\Book $book) {
    $book->load('reviews.user');

    $relatedBooks = \App\Models\Book::with('reviews')
        ->where('id', '!=', $book->id)
        ->latest()
        ->take(4)
        ->get();

    return view('admin.user-book-detail', compact('book', 'relatedBooks'));
})->middleware(['auth'])->name('user.book.detail');

/*
|--------------------------------------------------------------------------
| FORM PENGAJUAN PEMINJAMAN
|--------------------------------------------------------------------------
*/

Route::get('/user/books/{book}/borrow', function (\App\Models\Book $book) {

    return view('admin.user-borrow-form', compact('book'));

})->middleware('auth')->name('user.borrow.form');


/*
|--------------------------------------------------------------------------
| SUBMIT PENGAJUAN
|--------------------------------------------------------------------------
*/

Route::post('/user/books/{book}/borrow-submit', function (
    Request $request,
    \App\Models\Book $book
) {

    \App\Models\Borrow::create([
        'user_id' => auth()->id(),
        'book_id' => $book->id,

        'borrow_date' => $request->borrow_date,
        'due_date' => $request->due_date,

        'status' => 'Menunggu Konfirmasi',

        'notes' => $request->notes,
    ]);

    return redirect('/user/borrows');

})->middleware('auth')->name('user.borrow.submit');

/*
|--------------------------------------------------------------------------
| PEMINJAMAN USER
|--------------------------------------------------------------------------
*/

Route::post('/user/borrow/{book}', function (\App\Models\Book $book) {
    \App\Models\Borrow::create([
        'user_id' => auth()->id(),
        'book_id' => $book->id,
        'borrow_date' => now(),
        'due_date' => now()->addDays(7),
        'status' => 'Dipinjam',
    ]);

    return redirect('/user/borrows');
})->middleware('auth')->name('user.borrow');

Route::get('/user/borrows', function () {
    $borrows = \App\Models\Borrow::with('book')
        ->where('user_id', auth()->id())
        ->whereIn('status', ['Menunggu Konfirmasi', 'Dipinjam'])
        ->latest()
        ->get();

    return view('admin.user-borrows', compact('borrows'));
})->middleware('auth');

Route::get('/user/borrows/{borrow}', function (\App\Models\Borrow $borrow) {
    abort_if($borrow->user_id !== auth()->id(), 403);

    $borrow->load('book', 'user');

    return view('admin.user-borrow-detail', compact('borrow'));
})->middleware(['auth'])->name('user.borrow.detail');

/*
|--------------------------------------------------------------------------
| RIWAYAT USER
|--------------------------------------------------------------------------
*/

Route::get('/user/history', function () {
    $borrows = \App\Models\Borrow::with('book', 'user')
        ->where('user_id', auth()->id())
        ->where('status', 'Dikembalikan')
        ->latest()
        ->get();

    return view('admin.user-history', compact('borrows'));
})->middleware('auth');

Route::get('/user/returns/{borrow}', function (\App\Models\Borrow $borrow) {
    abort_if($borrow->user_id !== auth()->id(), 403);

    $borrow->load('book', 'user');

    return view('admin.user-return-detail', compact('borrow'));
})->middleware(['auth'])->name('user.return.detail');

/*
|--------------------------------------------------------------------------
| FAVORIT USER
|--------------------------------------------------------------------------
*/

Route::post('/user/favorite/{book}', function (\App\Models\Book $book) {
    \App\Models\Favorite::firstOrCreate([
        'user_id' => auth()->id(),
        'book_id' => $book->id,
    ]);

    return redirect('/user/favorites');
})->middleware('auth')->name('user.favorite');

Route::get('/user/favorites', function () {
    $favorites = \App\Models\Favorite::with('book')
        ->where('user_id', auth()->id())
        ->latest()
        ->get();

    return view('admin.user-favorites', compact('favorites'));
})->middleware('auth');

Route::delete('/user/favorite/{favorite}', function (\App\Models\Favorite $favorite) {
    if ($favorite->user_id === auth()->id()) {
        $favorite->delete();
    }

    return redirect('/user/favorites');
})->middleware('auth')->name('user.favorite.delete');

Route::post('/favorite/{book}', [UserController::class, 'toggleFavorite'])
    ->name('favorite.toggle');

/*
|--------------------------------------------------------------------------
| PROFILE USER
|--------------------------------------------------------------------------
*/

Route::get('/user/profile', function () {
    return view('admin.user-profile');
})->middleware('auth');

Route::post('/user/profile/update', function (Request $request) {
    $user = auth()->user();

    $user->name = $request->name ?? $user->name;
    $user->phone = $request->phone ?? $user->phone;

    if (Schema::hasColumn('users', 'bio')) {
        $user->bio = $request->bio ?? $user->bio;
    }

    if (Schema::hasColumn('users', 'address')) {
        $user->address = $request->address ?? $user->address;
    }

    if ($request->hasFile('avatar') && $request->file('avatar')->isValid()) {
        $path = $request->file('avatar')->store('profile', 'public');

        if (Schema::hasColumn('users', 'avatar')) {
            $user->avatar = $path;
        }
    }

    $user->save();

    return redirect('/user/profile');
})->middleware('auth')->name('user.profile.update');

/*
|--------------------------------------------------------------------------
| CRUD BUKU
|--------------------------------------------------------------------------
*/

Route::resource('books', BookController::class)->middleware('auth');

/*
|--------------------------------------------------------------------------
| DEFAULT BREEZE
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return redirect('/redirect');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::post('/user/review/{book}', [ReviewController::class, 'store'])
    ->middleware(['auth'])
    ->name('user.review.store');

require __DIR__.'/auth.php';