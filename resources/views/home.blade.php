@extends('layouts.app')

@section('title', 'Perpustakaan Digital Desa Prigi - Beranda')
@section('meta-description', 'Jelajahi koleksi buku digital terlengkap di Perpustakaan Desa Prigi. Akses gratis untuk semua kalangan.')

@push('styles')
<style>
    /* Hero Section */
    .hero {
        text-align: center;
        padding: 4rem 2rem;
        color: white;
    }

    .hero h1 {
        font-size: 3rem;
        margin-bottom: 1rem;
        background: linear-gradient(45deg, #FFD700, #FFA500);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .hero p {
        font-size: 1.2rem;
        margin-bottom: 2rem;
        opacity: 0.9;
    }

    .cta-buttons {
        display: flex;
        gap: 1rem;
        justify-content: center;
        flex-wrap: wrap;
    }

    /* Stats Section */
    .stats {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        margin: 2rem auto;
        max-width: 1200px;
        border-radius: 20px;
        padding: 2rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 2rem;
    }

    .stat-card {
        text-align: center;
        color: white;
        padding: 1rem;
        border-radius: 15px;
        background: rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.2);
    }

    .stat-icon {
        font-size: 3rem;
        margin-bottom: 1rem;
        display: block;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: bold;
        display: block;
        margin-bottom: 0.5rem;
        color: #FFD700;
    }

    .stat-label {
        font-size: 1rem;
        opacity: 0.8;
    }

    /* Content Sections */
    .content-section {
        max-width: 1200px;
        margin: 4rem auto;
        padding: 0 2rem;
    }

    .section-title {
        color: white;
        font-size: 2.5rem;
        text-align: center;
        margin-bottom: 3rem;
        background: linear-gradient(45deg, #FFD700, #FFA500);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .book-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .book-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 1.5rem;
        text-align: center;
        color: white;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .book-card:hover {
        transform: translateY(-10px);
        background: rgba(255, 255, 255, 0.2);
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
    }

    .book-cover {
        width: 120px;
        height: 160px;
        border-radius: 10px;
        margin: 0 auto 1rem;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }

    .book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .book-cover-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(45deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        color: white;
    }

    .book-title {
        font-size: 1.2rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }

    .book-author {
        opacity: 0.8;
        margin-bottom: 0.5rem;
        font-size: 0.9rem;
    }

    .book-category {
        display: inline-block;
        background: rgba(255, 215, 0, 0.2);
        color: #FFD700;
        padding: 0.2rem 0.8rem;
        border-radius: 15px;
        font-size: 0.8rem;
        margin-bottom: 1rem;
    }

    .book-stats {
        display: flex;
        justify-content: space-between;
        margin-bottom: 1rem;
        font-size: 0.9rem;
        opacity: 0.7;
    }

    .read-btn {
        background: #FFD700;
        color: #333;
        padding: 0.8rem 1.5rem;
        border: none;
        border-radius: 25px;
        cursor: pointer;
        font-weight: bold;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .read-btn:hover {
        background: #FFA500;
        transform: scale(1.05);
        color: #333;
    }

    /* Categories */
    .category-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1.5rem;
    }

    .category-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border-radius: 15px;
        padding: 2rem 1rem;
        text-align: center;
        color: white;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 1px solid rgba(255, 255, 255, 0.2);
        text-decoration: none;
    }

    .category-card:hover {
        transform: translateY(-5px);
        background: rgba(255, 255, 255, 0.2);
        color: white;
    }

    .category-icon {
        font-size: 2.5rem;
        margin-bottom: 1rem;
    }

    .category-name {
        font-size: 1.1rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }

    .category-count {
        font-size: 0.9rem;
        opacity: 0.7;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .hero h1 {
            font-size: 2rem;
        }

        .cta-buttons {
            flex-direction: column;
            align-items: center;
        }

        .stats {
            grid-template-columns: repeat(2, 1fr);
            margin: 1rem;
        }

        .content-section {
            padding: 0 1rem;
        }

        .section-title {
            font-size: 2rem;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="hero">
    <h1>Selamat Datang di Perpustakaan Desa Prigi</h1>
    <p>Jelajahi koleksi buku terlengkap untuk menambah wawasan dan pengetahuan Anda</p>
    <div class="cta-buttons">
        <a href="{{ route('search') }}" class="btn btn-primary">
            <i class="fas fa-book-open"></i> Jelajahi Koleksi
        </a>
        <a href="{{ route('about') }}" class="btn btn-secondary">
            <i class="fas fa-info-circle"></i> Tentang Kami
        </a>
    </div>
</section>

<!-- Search Bar -->
<div class="search-container">
    <form action="{{ route('search') }}" method="GET">
        <input type="text" name="q" class="search-input" placeholder="Cari judul buku, penulis, atau kategori..." value="{{ request('q') }}">
        <button type="submit" class="search-btn">
            <i class="fas fa-search"></i>
        </button>
    </form>
</div>

<!-- Statistics -->
<section class="stats">
    <div class="stat-card">
        <span class="stat-icon">📚</span>
        <span class="stat-number" data-count="{{ $stats['total_books'] }}">0</span>
        <span class="stat-label">Total Buku</span>
    </div>
    <div class="stat-card">
        <span class="stat-icon">👥</span>
        <span class="stat-number" data-count="{{ $stats['total_readers'] }}">0</span>
        <span class="stat-label">Total Pembaca</span>
    </div>
    <div class="stat-card">
        <span class="stat-icon">👁️</span>
        <span class="stat-number" data-count="{{ $stats['total_views'] }}">0</span>
        <span class="stat-label">Total Dibaca</span>
    </div>
    <div class="stat-card">
        <span class="stat-icon">🏷️</span>
        <span class="stat-number" data-count="{{ $stats['total_categories'] }}">0</span>
        <span class="stat-label">Kategori</span>
    </div>
</section>

@if($featuredBooks->count() > 0)
<!-- Featured Books -->
<section class="content-section">
    <h2 class="section-title">⭐ Buku Pilihan</h2>
    <div class="book-grid">
        @foreach($featuredBooks as $book)
        <div class="book-card">
            <div class="book-cover">
                @if($book->cover_image)
                    <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}">
                @else
                    <div class="book-cover-placeholder">📖</div>
                @endif
            </div>
            <div class="book-title">{{ $book->title }}</div>
            @if($book->author)
                <div class="book-author">Oleh: {{ $book->author }}</div>
            @endif
            <div class="book-category">{{ $book->category->name }}</div>
            <div class="book-stats">
                <span><i class="fas fa-eye"></i> {{ number_format($book->views_count) }} views</span>
                @if($book->rating > 0)
                    <span><i class="fas fa-star"></i> {{ $book->formatted_rating }}/5</span>
                @endif
            </div>
            <a href="{{ route('book', $book->slug) }}" class="read-btn">
                <i class="fas fa-book-open"></i> Baca Sekarang
            </a>
        </div>
        @endforeach
    </div>
</section>
@endif

<!-- Popular Books -->
<section class="content-section">
    <h2 class="section-title">📈 Buku Terpopuler</h2>
    <div class="book-grid">
        @forelse($popularBooks as $book)
        <div class="book-card">
            <div class="book-cover">
                @if($book->cover_image)
                    <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}">
                @else
                    <div class="book-cover-placeholder">📘</div>
                @endif
            </div>
            <div class="book-title">{{ $book->title }}</div>
            @if($book->author)
                <div class="book-author">Oleh: {{ $book->author }}</div>
            @endif
            <div class="book-category">{{ $book->category->name }}</div>
            <div class="book-stats">
                <span><i class="fas fa-eye"></i> {{ number_format($book->views_count) }} views</span>
                @if($book->rating > 0)
                    <span><i class="fas fa-star"></i> {{ $book->formatted_rating }}/5</span>
                @endif
            </div>
            <a href="{{ route('book', $book->slug) }}" class="read-btn">
                <i class="fas fa-book-open"></i> Baca Sekarang
            </a>
        </div>
        @empty
        <div style="grid-column: 1 / -1; text-align: center; color: white; opacity: 0.7;">
            <i class="fas fa-book" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <p>Belum ada buku tersedia</p>
        </div>
        @endforelse
    </div>

    @if($popularBooks->count() > 0)
    <div style="text-align: center;">
        <a href="{{ route('search', ['sort' => 'popular']) }}" class="btn btn-secondary">
            <i class="fas fa-eye"></i> Lihat Semua Buku Populer
        </a>
    </div>
    @endif
</section>

<!-- New Books -->
<section class="content-section">
    <h2 class="section-title">🆕 Buku Terbaru</h2>
    <div class="book-grid">
        @forelse($latestBooks as $book)
        <div class="book-card">
            <div class="book-cover">
                @if($book->cover_image)
                    <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}">
                @else
                    <div class="book-cover-placeholder">📗</div>
                @endif
            </div>
            <div class="book-title">{{ $book->title }}</div>
            @if($book->author)
                <div class="book-author">Oleh: {{ $book->author }}</div>
            @endif
            <div class="book-category">{{ $book->category->name }}</div>
            <div class="book-stats">
                <span><i class="fas fa-eye"></i> {{ number_format($book->views_count) }} views</span>
                <span><i class="fas fa-clock"></i> {{ $book->created_at->diffForHumans() }}</span>
            </div>
            <a href="{{ route('book', $book->slug) }}" class="read-btn">
                <i class="fas fa-book-open"></i> Baca Sekarang
            </a>
        </div>
        @empty
        <div style="grid-column: 1 / -1; text-align: center; color: white; opacity: 0.7;">
            <i class="fas fa-book" style="font-size: 3rem; margin-bottom: 1rem;"></i>
            <p>Belum ada buku tersedia</p>
        </div>
        @endforelse
    </div>

    @if($latestBooks->count() > 0)
    <div style="text-align: center;">
        <a href="{{ route('search', ['sort' => 'latest']) }}" class="btn btn-secondary">
            <i class="fas fa-clock"></i> Lihat Semua Buku Terbaru
        </a>
    </div>
    @endif
</section>

<!-- Categories -->
@if($categories->count() > 0)
<section class="content-section">
    <h2 class="section-title">🏷️ Kategori Buku</h2>
    <div class="category-grid">
        @foreach($categories as $category)
        <a href="{{ route('category', $category->slug) }}" class="category-card">
            <div class="category-icon">{{ $category->icon }}</div>
            <div class="category-name">{{ $category->name }}</div>
            <div class="category-count">{{ $category->books_count }} Buku</div>
        </a>
        @endforeach
    </div>
</section>
@endif
@endsection

@push('scripts')
<script>
    // Animate numbers on page load
    function animateNumbers() {
        document.querySelectorAll('.stat-number').forEach(element => {
            const finalNumber = parseInt(element.getAttribute('data-count'));
            let currentNumber = 0;
            const increment = Math.ceil(finalNumber / 100);

            const timer = setInterval(() => {
                currentNumber += increment;
                if (currentNumber >= finalNumber) {
                    currentNumber = finalNumber;
                    clearInterval(timer);
                }
                element.textContent = currentNumber.toLocaleString();
            }, 20);
        });
    }

    // Run animation when page loads
    document.addEventListener('DOMContentLoaded', animateNumbers);

    // Add animation on scroll for book cards
    function animateOnScroll() {
        const elements = document.querySelectorAll('.book-card, .category-card');
        elements.forEach(element => {
            const elementTop = element.getBoundingClientRect().top;
            const elementVisible = 150;

            if (elementTop < window.innerHeight - elementVisible) {
                element.style.opacity = '1';
                element.style.transform = 'translateY(0)';
            }
        });
    }

    // Set initial styles for animation
    document.querySelectorAll('.book-card, .category-card').forEach(element => {
        element.style.opacity = '0';
        element.style.transform = 'translateY(20px)';
        element.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
    });

    window.addEventListener('scroll', animateOnScroll);
    animateOnScroll(); // Run once on load
</script>
@endpush
