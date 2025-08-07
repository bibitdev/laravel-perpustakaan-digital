<?php
// routes/web.php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Frontend Routes (Public)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/cari', [HomeController::class, 'search'])->name('search');
Route::get('/tentang', [HomeController::class, 'about'])->name('about');

// Category Routes
Route::get('/kategori/{slug}', [HomeController::class, 'category'])->name('category');

// Book Routes
Route::get('/buku/{slug}', [HomeController::class, 'book'])->name('book');
Route::get('/baca/{slug}', [HomeController::class, 'readBook'])->name('book.read');
Route::get('/download/{slug}', [HomeController::class, 'downloadBook'])->name('book.download');

// API Routes for Frontend
Route::prefix('api')->group(function () {
    Route::get('/stats', [HomeController::class, 'getStats'])->name('api.stats');
    Route::get('/popular-books/{limit?}', [HomeController::class, 'getPopularBooks'])->name('api.popular-books');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

// Admin Authentication
Route::prefix('admin')->name('admin.')->group(function () {

    // Login Routes
    Route::get('/login', function () {
        return view('admin.auth.login');
    })->name('login')->middleware('guest');

    Route::post('/login', function (\Illuminate\Http\Request $request) {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    })->name('login.post')->middleware('guest');

    Route::post('/logout', function (\Illuminate\Http\Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login');
    })->name('logout');

    // Protected Admin Routes
    Route::middleware('auth')->group(function () {

        // Dashboard
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

        // Export & Reports
        Route::get('/export-stats', [AdminController::class, 'exportStats'])->name('export.stats');
        Route::get('/chart-data', [AdminController::class, 'getChartData'])->name('chart.data');

        // Books Management
        Route::resource('books', AdminBookController::class);
        Route::patch('/books/{book}/toggle-status', [AdminBookController::class, 'toggleStatus'])->name('books.toggle-status');
        Route::patch('/books/{book}/toggle-feature', [AdminBookController::class, 'toggleFeature'])->name('books.toggle-feature');
        Route::post('/books/bulk-action', [AdminBookController::class, 'bulkAction'])->name('books.bulk-action');
        Route::get('/books/{book}/pdf', [AdminBookController::class, 'viewPdf'])->name('books.view-pdf');

        // Categories Management
        Route::resource('categories', AdminCategoryController::class);
        Route::patch('/categories/{category}/toggle-status', [AdminCategoryController::class, 'toggleStatus'])->name('categories.toggle-status');
        Route::post('/categories/bulk-action', [AdminCategoryController::class, 'bulkAction'])->name('categories.bulk-action');

        // API Routes for Admin
        Route::prefix('api')->name('api.')->group(function () {
            Route::get('/categories', [AdminCategoryController::class, 'getCategories'])->name('categories');
        });
    });
});


Route::fallback(function () {
    return view('errors.404');
});
