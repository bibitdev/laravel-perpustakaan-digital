<?php
// app/Http/Controllers/Admin/BookController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;

class BookController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Book::with('category');

        // Search
        if ($request->has('search') && $request->search) {
            $query->search($request->search);
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->byCategory($request->category);
        }

        // Filter by status
        if ($request->has('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'popular':
                $query->orderBy('views_count', 'desc');
                break;
            case 'title':
                $query->orderBy('title', 'asc');
                break;
            case 'oldest':
                $query->oldest();
                break;
            default:
                $query->latest();
        }

        $books = $query->paginate(15);
        $categories = Category::active()->orderBy('name')->get();

        return view('admin.books.index', compact('books', 'categories'));
    }

    public function create()
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('admin.books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'author' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1500|max:' . date('Y'),
            'isbn' => 'nullable|string|max:20',
            'pages' => 'nullable|integer|min:1',
            'language' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'pdf_file' => 'required|file|mimes:pdf|max:50000', // 50MB max
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'featured_until' => 'nullable|date|after:today'
        ]);

        try {
            // Handle PDF upload
            if ($request->hasFile('pdf_file')) {
                $pdfFile = $request->file('pdf_file');
                $pdfFileName = Str::slug($validated['title']) . '-' . time() . '.pdf';
                $pdfPath = $pdfFile->storeAs('books/pdfs', $pdfFileName, 'public');
                $validated['pdf_file'] = $pdfPath;
            }

            // Handle cover image upload
            if ($request->hasFile('cover_image')) {
                $coverImage = $request->file('cover_image');
                $coverFileName = Str::slug($validated['title']) . '-cover-' . time() . '.jpg';

                // Resize and optimize image
                $image = Image::make($coverImage);
                $image->resize(400, 600, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });

                $coverPath = 'books/covers/' . $coverFileName;
                Storage::disk('public')->put($coverPath, $image->encode('jpg', 85));
                $validated['cover_image'] = $coverPath;
            }

            // Create book
            $book = Book::create($validated);

            return redirect()
                ->route('admin.books.show', $book)
                ->with('success', 'Buku berhasil ditambahkan!');

        } catch (\Exception $e) {
            // Clean up uploaded files if error occurs
            if (isset($pdfPath) && Storage::disk('public')->exists($pdfPath)) {
                Storage::disk('public')->delete($pdfPath);
            }
            if (isset($coverPath) && Storage::disk('public')->exists($coverPath)) {
                Storage::disk('public')->delete($coverPath);
            }

            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan buku: ' . $e->getMessage());
        }
    }

    public function show(Book $book)
    {
        $book->load('category');

        // Get view statistics
        $viewStats = [
            'today' => $book->views()->today()->count(),
            'this_week' => $book->views()->thisWeek()->count(),
            'this_month' => $book->views()->thisMonth()->count(),
            'total' => $book->views_count
        ];

        return view('admin.books.show', compact('book', 'viewStats'));
    }

    public function edit(Book $book)
    {
        $categories = Category::active()->orderBy('name')->get();
        return view('admin.books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'author' => 'nullable|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1500|max:' . date('Y'),
            'isbn' => 'nullable|string|max:20',
            'pages' => 'nullable|integer|min:1',
            'language' => 'required|string|max:100',
            'category_id' => 'required|exists:categories,id',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'pdf_file' => 'nullable|file|mimes:pdf|max:50000',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'featured_until' => 'nullable|date|after:today'
        ]);

        try {
            $oldPdfPath = $book->pdf_file;
            $oldCoverPath = $book->cover_image;

            // Handle new PDF upload
            if ($request->hasFile('pdf_file')) {
                $pdfFile = $request->file('pdf_file');
                $pdfFileName = Str::slug($validated['title']) . '-' . time() . '.pdf';
                $pdfPath = $pdfFile->storeAs('books/pdfs', $pdfFileName, 'public');
                $validated['pdf_file'] = $pdfPath;
            }

            // Handle new cover image upload
            if ($request->hasFile('cover_image')) {
                $coverImage = $request->file('cover_image');
                $coverFileName = Str::slug($validated['title']) . '-cover-' . time() . '.jpg';

                $image = Image::make($coverImage);
                $image->resize(400, 600, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });

                $coverPath = 'books/covers/' . $coverFileName;
                Storage::disk('public')->put($coverPath, $image->encode('jpg', 85));
                $validated['cover_image'] = $coverPath;
            }

            // Update book
            $book->update($validated);

            // Delete old files if new ones were uploaded
            if (isset($pdfPath) && $oldPdfPath && $oldPdfPath !== $pdfPath) {
                Storage::disk('public')->delete($oldPdfPath);
            }
            if (isset($coverPath) && $oldCoverPath && $oldCoverPath !== $coverPath) {
                Storage::disk('public')->delete($oldCoverPath);
            }

            return redirect()
                ->route('admin.books.show', $book)
                ->with('success', 'Buku berhasil diperbarui!');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui buku: ' . $e->getMessage());
        }
    }

    public function destroy(Book $book)
    {
        try {
            // Delete associated files
            if ($book->pdf_file && Storage::disk('public')->exists($book->pdf_file)) {
                Storage::disk('public')->delete($book->pdf_file);
            }
            if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
                Storage::disk('public')->delete($book->cover_image);
            }

            $title = $book->title;
            $book->delete();

            return redirect()
                ->route('admin.books.index')
                ->with('success', "Buku '{$title}' berhasil dihapus!");

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Gagal menghapus buku: ' . $e->getMessage());
        }
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,activate,deactivate,feature,unfeature',
            'book_ids' => 'required|array',
            'book_ids.*' => 'exists:books,id'
        ]);

        $books = Book::whereIn('id', $request->book_ids);
        $count = $books->count();

        try {
            switch ($request->action) {
                case 'delete':
                    $booksToDelete = $books->get();
                    foreach ($booksToDelete as $book) {
                        // Delete files
                        if ($book->pdf_file && Storage::disk('public')->exists($book->pdf_file)) {
                            Storage::disk('public')->delete($book->pdf_file);
                        }
                        if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
                            Storage::disk('public')->delete($book->cover_image);
                        }
                    }
                    $books->delete();
                    $message = "{$count} buku berhasil dihapus";
                    break;

                case 'activate':
                    $books->update(['is_active' => true]);
                    $message = "{$count} buku berhasil diaktifkan";
                    break;

                case 'deactivate':
                    $books->update(['is_active' => false]);
                    $message = "{$count} buku berhasil dinonaktifkan";
                    break;

                case 'feature':
                    $books->update(['is_featured' => true]);
                    $message = "{$count} buku berhasil difeatured";
                    break;

                case 'unfeature':
                    $books->update(['is_featured' => false]);
                    $message = "{$count} buku berhasil diunfeatured";
                    break;
            }

            return back()->with('success', $message);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal melakukan aksi: ' . $e->getMessage());
        }
    }

    public function toggleStatus(Book $book)
    {
        $book->update(['is_active' => !$book->is_active]);

        $status = $book->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Buku '{$book->title}' berhasil {$status}");
    }

    public function toggleFeature(Book $book)
    {
        $book->update(['is_featured' => !$book->is_featured]);

        $status = $book->is_featured ? 'difeatured' : 'diunfeatured';
        return back()->with('success', "Buku '{$book->title}' berhasil {$status}");
    }

    public function viewPdf(Book $book)
    {
        if (!$book->pdf_file_url) {
            abort(404, 'File PDF tidak ditemukan');
        }

        $pathToFile = storage_path('app/public/' . $book->pdf_file);

        if (!file_exists($pathToFile)) {
            abort(404, 'File tidak ditemukan');
        }

        return response()->file($pathToFile);
    }
}
