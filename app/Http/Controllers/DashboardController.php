<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $stats = [
                'total_books' => Book::count(),
                'total_users' => User::where('role', 'user')->count(),
                'total_peminjaman' => Borrow::count(),
                'pending_returns' => Borrow::where('status', 'Dipinjam')->count(),
            ];

            return view('dashboard.admin', compact('stats'));
        }

        if ($user->role === 'petugas') {
            $stats = [
                'total_books' => Book::count(),
                'total_peminjaman' => Borrow::count(),
                'active_loans' => Borrow::where('status', 'Dipinjam')->count(),
            ];

            return view('dashboard.staff', compact('stats'));
        }

        $stats = [
            'my_loans' => $user->borrows()->count(),
            'active_loans' => $user->borrows()->where('status', 'Dipinjam')->count(),
            'returned_loans' => $user->borrows()->where('status', 'Dikembalikan')->count(),
        ];

        return view('dashboard.user', compact('stats'));
    }
}
