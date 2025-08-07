<?php
// app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\BookView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
        // Get popular books (most viewed)
        $popularBooks = Book::with('category')
            ->active()
            ->popular(6)
            ->get();

        // Get latest books
        $latestBooks = Book::with('category')
            ->active()
            ->latest()->take(6)
            ->get();

        // Get categories with books count
        $categories = Category::active()
            ->withBooksCount()
            ->having('books_count', '>', 0)
            ->orderBy('books_count', 'desc')
            ->get();

        // Get statistics
        $stats = [
            'total_books' => Book::active()->count(),
            'total_views' => BookView::count(),
            'total_readers' => BookView::distinct('ip_address')->count(),
            'total_categories' => Category::active()->count()
        ];

        // Get featured books
        $featuredBooks = Book::with('category')
            ->active()
            ->featured()
            ->take(3)
            ->get();

        return view('home', compact(
            'popularBooks',
            'latestBooks',
            'categories',
            'stats',
            'featuredBooks'
        ));
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        $categoryId = $request->get('category');
        $sort = $request->get('sort', 'latest'); // latest, popular, title

        $books = Book::with('category')
            ->active()
            ->when($query, function($q) use ($query) {
                return $q->search($query);
            })
            ->when($categoryId, function($q) use ($categoryId) {
                return $q->byCategory($categoryId);
            })
            ->when($sort === 'popular', function($q) {
                return $q->orderBy('views_count', 'desc');
            })
            ->when($sort === 'title', function($q) {
                return $q->orderBy('title', 'asc');
            })
            ->when($sort === 'latest', function($q) {
                return $q->latest();
            })
            ->paginate(12);

        $categories = Category::active()->withBooksCount()->get();

        return view('search', compact('books', 'categories', 'query', 'categoryId', 'sort'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)
            ->active()
            ->firstOrFail();

        $books = Book::with('category')
            ->active()
            ->byCategory($category->id)
            ->latest()
            ->paginate(12);

        return view('category', compact('category', 'books'));
    }

    public function book($slug)
    {
        $book = Book::with('category')
            ->where('slug', $slug)
            ->active()
            ->firstOrFail();

        // Increment views
        $book->incrementViews();

        // Get related books (same category)
        $relatedBooks = Book::with('category')
            ->active()
            ->byCategory($book->category_id)
            ->where('id', '!=', $book->id)
            ->popular(4)
            ->get();

        return view('admin.books.show', compact('book', 'relatedBooks')); // Changed to books.book
    }

    public function readBook($slug)
    {
        $book = Book::with('category')
            ->where('slug', $slug)
            ->active()
            ->firstOrFail();

        // Check if PDF file exists
        if (!$book->pdf_file_url) {
            abort(404, 'File PDF tidak ditemukan');
        }

        return view('books.read', compact('book')); // Changed to books.read
    }

    // ... rest of the methods remain the same ...
}
