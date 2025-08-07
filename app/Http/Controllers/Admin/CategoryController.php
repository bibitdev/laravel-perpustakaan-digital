<?php
// app/Http/Controllers/Admin/CategoryController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $query = Category::withBooksCount();

        // Search
        if ($request->has('search') && $request->search) {
            $query->where('name', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('description', 'LIKE', '%' . $request->search . '%');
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
        $sort = $request->get('sort', 'name');
        switch ($sort) {
            case 'books_count':
                $query->orderBy('books_count', 'desc');
                break;
            case 'latest':
                $query->latest();
                break;
            case 'oldest':
                $query->oldest();
                break;
            default:
                $query->orderBy('name', 'asc');
        }

        $categories = $query->paginate(15);

        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
            'icon' => 'required|string|max:10',
            'color' => 'required|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_active' => 'boolean'
        ]);

        try {
            $category = Category::create($validated);

            return redirect()
                ->route('admin.categories.show', $category)
                ->with('success', 'Kategori berhasil ditambahkan!');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan kategori: ' . $e->getMessage());
        }
    }

    public function show(Category $category)
    {
        $category->load(['books' => function($query) {
            $query->latest()->take(10);
        }]);

        $stats = [
            'total_books' => $category->books()->count(),
            'active_books' => $category->books()->where('is_active', true)->count(),
            'total_views' => $category->books()
                ->join('book_views', 'books.id', '=', 'book_views.book_id')
                ->count(),
            'featured_books' => $category->books()->where('is_featured', true)->count()
        ];

        return view('admin.categories.show', compact('category', 'stats'));
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
            'icon' => 'required|string|max:10',
            'color' => 'required|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'is_active' => 'boolean'
        ]);

        try {
            $category->update($validated);

            return redirect()
                ->route('admin.categories.show', $category)
                ->with('success', 'Kategori berhasil diperbarui!');

        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui kategori: ' . $e->getMessage());
        }
    }

    public function destroy(Category $category)
    {
        try {
            // Check if category has books
            if ($category->books()->count() > 0) {
                return back()->with('error', 'Tidak dapat menghapus kategori yang masih memiliki buku!');
            }

            $name = $category->name;
            $category->delete();

            return redirect()
                ->route('admin.categories.index')
                ->with('success', "Kategori '{$name}' berhasil dihapus!");

        } catch (\Exception $e) {
            return back()
                ->with('error', 'Gagal menghapus kategori: ' . $e->getMessage());
        }
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,activate,deactivate',
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id'
        ]);

        $categories = Category::whereIn('id', $request->category_ids);
        $count = $categories->count();

        try {
            switch ($request->action) {
                case 'delete':
                    // Check if any category has books
                    $categoriesWithBooks = $categories->withBooksCount()
                        ->having('books_count', '>', 0)
                        ->count();

                    if ($categoriesWithBooks > 0) {
                        return back()->with('error', 'Tidak dapat menghapus kategori yang masih memiliki buku!');
                    }

                    $categories->delete();
                    $message = "{$count} kategori berhasil dihapus";
                    break;

                case 'activate':
                    $categories->update(['is_active' => true]);
                    $message = "{$count} kategori berhasil diaktifkan";
                    break;

                case 'deactivate':
                    $categories->update(['is_active' => false]);
                    $message = "{$count} kategori berhasil dinonaktifkan";
                    break;
            }

            return back()->with('success', $message);

        } catch (\Exception $e) {
            return back()->with('error', 'Gagal melakukan aksi: ' . $e->getMessage());
        }
    }

    public function toggleStatus(Category $category)
    {
        $category->update(['is_active' => !$category->is_active]);

        $status = $category->is_active ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Kategori '{$category->name}' berhasil {$status}");
    }

    // API endpoint for getting categories (for AJAX)
    public function getCategories()
    {
        $categories = Category::active()
            ->orderBy('name')
            ->get(['id', 'name', 'icon', 'color']);

        return response()->json($categories);
    }
}
