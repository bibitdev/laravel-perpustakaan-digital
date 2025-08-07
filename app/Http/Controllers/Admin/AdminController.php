<?php
// app/Http/Controllers/Admin/AdminController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Models\BookView;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        // Basic statistics
        $stats = [
            'total_books' => Book::count(),
            'active_books' => Book::active()->count(),
            'total_categories' => Category::count(),
            'total_views' => BookView::count(),
            'total_readers' => BookView::distinct('ip_address')->count(),
            'today_views' => BookView::today()->count(),
            'this_week_views' => BookView::thisWeek()->count(),
            'this_month_views' => BookView::thisMonth()->count(),
        ];

        // Popular books this month
        $popularBooks = Book::with('category')
            ->select('books.*')
            ->join('book_views', 'books.id', '=', 'book_views.book_id')
            ->whereBetween('book_views.viewed_at', [
                now()->startOfMonth(),
                now()->endOfMonth()
            ])
            ->groupBy('books.id')
            ->orderByRaw('COUNT(book_views.id) DESC')
            ->take(10)
            ->get();

        // Recent books
        $recentBooks = Book::with('category')
            ->latest()
            ->take(5)
            ->get();

        // Recent activities
        $recentActivities = $this->getRecentActivities();

        // Chart data - Views per day (last 30 days)
        $viewsChart = $this->getViewsChartData();

        // Categories with book counts
        $categoriesStats = Category::withBooksCount()
            ->orderBy('books_count', 'desc')
            ->get();

        return view('admin.dashboard', compact(
            'stats',
            'popularBooks',
            'recentBooks',
            'recentActivities',
            'viewsChart',
            'categoriesStats'
        ));
    }

    private function getRecentActivities()
    {
        $activities = collect();

        // Recent books
        $recentBooks = Book::latest()->take(3)->get();
        foreach ($recentBooks as $book) {
            $activities->push([
                'type' => 'book_added',
                'title' => 'Buku baru ditambahkan',
                'description' => $book->title,
                'time' => $book->created_at,
                'icon' => '📚'
            ]);
        }

        // Recent categories
        $recentCategories = Category::latest()->take(2)->get();
        foreach ($recentCategories as $category) {
            $activities->push([
                'type' => 'category_added',
                'title' => 'Kategori baru ditambahkan',
                'description' => $category->name,
                'time' => $category->created_at,
                'icon' => '🏷️'
            ]);
        }

        // High view counts today
        if (BookView::today()->count() > 50) {
            $activities->push([
                'type' => 'high_views',
                'title' => 'Views tinggi hari ini',
                'description' => BookView::today()->count() . ' views',
                'time' => now(),
                'icon' => '👁️'
            ]);
        }

        return $activities->sortByDesc('time')->take(10);
    }

    private function getViewsChartData()
    {
        $days = collect();
        $views = collect();

        for ($i = 29; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $dayViews = BookView::whereDate('viewed_at', $date)->count();

            $days->push($date->format('M d'));
            $views->push($dayViews);
        }

        return [
            'labels' => $days->toArray(),
            'data' => $views->toArray()
        ];
    }

    public function exportStats(Request $request)
    {
        $format = $request->get('format', 'excel'); // excel or pdf
        $period = $request->get('period', 'month'); // day, week, month, year

        // Get date range based on period
        switch ($period) {
            case 'day':
                $startDate = now()->startOfDay();
                $endDate = now()->endOfDay();
                break;
            case 'week':
                $startDate = now()->startOfWeek();
                $endDate = now()->endOfWeek();
                break;
            case 'month':
                $startDate = now()->startOfMonth();
                $endDate = now()->endOfMonth();
                break;
            case 'year':
                $startDate = now()->startOfYear();
                $endDate = now()->endOfYear();
                break;
        }

        // Get statistics data
        $data = [
            'period' => $period,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'total_books' => Book::count(),
            'total_views' => BookView::whereBetween('viewed_at', [$startDate, $endDate])->count(),
            'total_readers' => BookView::whereBetween('viewed_at', [$startDate, $endDate])
                ->distinct('ip_address')->count(),
            'popular_books' => Book::with('category')
                ->select('books.*')
                ->join('book_views', 'books.id', '=', 'book_views.book_id')
                ->whereBetween('book_views.viewed_at', [$startDate, $endDate])
                ->groupBy('books.id')
                ->orderByRaw('COUNT(book_views.id) DESC')
                ->take(10)
                ->get(),
            'categories_stats' => Category::withBooksCount()->get()
        ];

        if ($format === 'pdf') {
            return $this->exportToPDF($data);
        } else {
            return $this->exportToExcel($data);
        }
    }

    private function exportToPDF($data)
    {
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('admin.reports.pdf', $data);

        return $pdf->download('statistik-perpustakaan-' . $data['period'] . '.pdf');
    }

    private function exportToExcel($data)
    {
        // Implementation with maatwebsite/excel
        // This would require creating an Excel export class
        return response()->json(['message' => 'Excel export feature coming soon']);
    }

    public function getChartData(Request $request)
    {
        $type = $request->get('type', 'views'); // views, books, categories
        $period = $request->get('period', '30'); // days

        switch ($type) {
            case 'views':
                return response()->json($this->getViewsChartData());
            case 'books':
                return response()->json($this->getBooksChartData($period));
            case 'categories':
                return response()->json($this->getCategoriesChartData());
        }
    }

    private function getBooksChartData($days = 30)
    {
        $labels = collect();
        $data = collect();

        for ($i = $days - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $bookCount = Book::whereDate('created_at', $date)->count();

            $labels->push($date->format('M d'));
            $data->push($bookCount);
        }

        return [
            'labels' => $labels->toArray(),
            'data' => $data->toArray()
        ];
    }

    private function getCategoriesChartData()
    {
        $categories = Category::withBooksCount()
            ->orderBy('books_count', 'desc')
            ->take(10)
            ->get();

        return [
            'labels' => $categories->pluck('name')->toArray(),
            'data' => $categories->pluck('books_count')->toArray()
        ];
    }
}
