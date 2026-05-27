<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $featured = Book::with('category')->orderByDesc('id')->take(6)->get();

        return view('home', compact('featured'));
    }

    public function catalog(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $books = Book::with('category')
            ->when($request->filled('search'), fn ($query) => $query->where('title', 'like', '%' . $request->search . '%'))
            ->when($request->filled('category'), fn ($query) => $query->where('category_id', $request->category))
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('catalog', compact('books', 'categories'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function bookDetail(Book $book)
    {
        $reviews = $book->reviews()->with('user')->latest()->get();

        return view('book-detail', compact('book', 'reviews'));
    }
}
