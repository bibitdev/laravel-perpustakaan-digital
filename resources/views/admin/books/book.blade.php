@extends('layouts.app')

@section('title', $book->title . ' - Perpustakaan Digital Desa Prigi')
@section('meta-description', 'Baca buku ' . $book->title . ' oleh ' . ($book->author ?? 'Penulis') . ' di Perpustakaan Digital Desa Prigi')

@push('styles')
<style>
    .book-detail {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 2rem;
    }

    .book-header {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 3rem;
        margin-bottom: 2rem;
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 3rem;
        align-items: start;
        color: white;
    }

    .book-cover-large {
        width: 100%;
        max-width: 300px;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
    }

    .book-cover-large img {
        width: 100%;
        height: auto;
        display: block;
    }

    .book-cover-placeholder-large {
        width: 100%;
        height: 400px;
        background: linear-gradient(45deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        color: white;
    }

    .book-info h1 {
        font-size: 2.5rem;
        color: #FFD700;
        margin-bottom: 1rem;
        line-height: 1.2;
    }

    .book-meta {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin: 2rem 0;
        padding: 2rem;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 15px;
    }

    .meta-item {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .meta-label {
        font-size: 0.9rem;
        opacity: 0.7;
        text-transform: uppercase;
        font-weight: bold;
    }

    .meta-value {
        font-size: 1.1rem;
        color: #FFD700;
    }

    .book-stats {
        display: flex;
        gap: 2rem;
        margin: 1.5rem 0;
        flex-wrap: wrap;
    }

    .stat-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.8rem 1.5rem;
        background: rgba(255, 215, 0, 0.1);
        border-radius: 25px;
        color: #FFD700;
        font-weight: bold;
    }

    .book-description {
        font-size: 1.1rem;
        line-height: 1.6;
        opacity: 0.9;
        margin: 1.5rem 0;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
        flex-wrap: wrap;
    }

    .btn-read {
        background: #FFD700;
        color: #333;
        padding: 1rem 2rem;
        border: none;
        border-radius: 30px;
        font-size: 1.2rem;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.8rem;
    }

    .btn-read:hover {
        background: #FFA500;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        color: #333;
    }

    .btn-download {
        background: rgba(255, 255, 255, 0.2);
        color: white;
        padding: 1rem 2rem;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 30px;
        font-size: 1.2rem;
        font-weight: bold;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.8rem;
    }

    .btn-download:hover {
        background: rgba(255, 255, 255, 0.3);
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        color: white;
    }

    .related-books {
        max-width: 1200px;
        margin: 4rem auto;
        padding: 0 2rem;
    }

    .section-title {
        color: white;
        font-size: 2rem;
        text-align: center;
        margin-bottom: 2rem;
        background: linear-gradient(45deg, #FFD700, #FFA500);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .books-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 2rem;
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

    .book-card-cover {
        width: 120px;
        height: 160px;
        border-radius: 10px;
        margin: 0 auto 1rem;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.3);
    }

    .book-card-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .book-card-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(45deg, #667eea, #764ba2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: white;
    }

    .book-card-title {
        font-size: 1.1rem;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }

    .book-card-author {
        opacity: 0.8;
        margin-bottom: 1rem;
        font-size: 0.9rem;
    }

    .breadcrumb {
        max-width: 1200px;
        margin: 0 auto 2rem auto;
        padding: 0 2rem;
    }

    .breadcrumb-list {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: white;
        opacity: 0.8;
    }

    .breadcrumb-list a {
        color: #FFD700;
        text-decoration: none;
        transition: opacity 0.3s ease;
    }

    .breadcrumb-list a:hover {
        opacity: 0.8;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .book-header {
            grid-template-columns: 1fr;
            text-align: center;
            gap: 2rem;
            padding: 2rem;
        }

        .book-cover-large {
            max-width: 250px;
            margin: 0 auto;
        }

        .book-info h1 {
            font-size: 2rem;
        }

        .book-meta {
            grid-template-columns: 1fr;
        }

        .book-stats {
            justify-content: center;
        }

        .action-buttons {
            justify-content: center;
        }

        .btn-read,
        .btn-download {
            flex: 1;
            justify-content: center;
            min-width: 200px;
        }
    }

    /* Rating stars */
    .rating {
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .star {
        color: #FFD700;
        font-size: 1.2rem;
    }

    .star.empty {
        opacity: 0.3;
    }

    /* Category badge */
    .category-badge {
        display: inline-block;
        background: rgba(255, 215, 0, 0.2);
        color: #FFD700;
        padding: 0.5rem 1rem;
        border-radius: 15px;
        font-size: 0.9rem;
        margin-bottom: 1rem;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .category-badge:hover {
        background: rgba(255, 215, 0, 0.3);
        color: #FFD700;
    }
</style>
@endpush

@section('content')
<!-- Breadcrumb -->
<div class="breadcrumb">
    <div class="breadcrumb-list">
        <a href="{{ route('home') }}"><i class="fas fa-home"></i> Beranda</a>
        <span><i class="fas fa-chevron-right"></i></span>
        <a href="{{ route('category', $book->category->slug) }}">{{ $book->category->name }}</a>
        <span><i class="fas fa-chevron-right"></i></span>
        <span>{{ $book->title }}</span>
    </div>
</div>

<!-- Book Detail -->
<div class="book-detail">
    <div class="book-header">
        <div class="book-cover-large">
            @if($book->cover_image)
                <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}">
            @else
                <div class="book-cover-placeholder-large">📖</div>
            @endif
        </div>

        <div class="book-info">
            <a href="{{ route('category', $book->category->slug) }}" class="category-badge">
                {{ $book->category->icon }} {{ $book->category->name }}
            </a>

            <h1>{{ $book->title }}</h1>

            @if($book->author)
                <p style="font-size: 1.3rem; opacity: 0.8; margin-bottom: 1rem;">
                    <i class="fas fa-user"></i> {{ $book->author }}
                </p>
            @endif

            <div class="book-stats">
                <div class="stat-item">
                    <i class="fas fa-eye"></i>
                    <span>{{ number_format($book->views_count) }} views</span>
                </div>

                @if($book->rating > 0)
                    <div class="stat-item">
                        <div class="rating">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fas fa-star star {{ $i <= $book->rating ? '' : 'empty' }}"></i>
                            @endfor
                            <span style="margin-left: 0.5rem;">{{ $book->formatted_rating }}/5 ({{ $book->rating_count }})</span>
                        </div>
                    </div>
                @endif

                @if($book->pages)
                    <div class="stat-item">
                        <i class="fas fa-file-alt"></i>
                        <span>{{ $book->pages }} halaman</span>
                    </div>
                @endif

                @if($book->reading_time)
                    <div class="stat-item">
                        <i class="fas fa-clock"></i>
                        <span>{{ $book->reading_time }}</span>
                    </div>
                @endif
            </div>

            <div class="book-description">
                {{ $book->description }}
            </div>

            <div class="book-meta">
                @if($book->publisher)
                    <div class="meta-item">
                        <div class="meta-label">Penerbit</div>
                        <div class="meta-value">{{ $book->publisher }}</div>
                    </div>
                @endif

                @if($book->publication_year)
                    <div class="meta-item">
                        <div class="meta-label">Tahun Terbit</div>
                        <div class="meta-value">{{ $book->publication_year }}</div>
                    </div>
                @endif

                <div class="meta-item">
                    <div class="meta-label">Bahasa</div>
                    <div class="meta-value">{{ $book->language }}</div>
                </div>

                @if($book->isbn)
                    <div class="meta-item">
                        <div class="meta-label">ISBN</div>
                        <div class="meta-value">{{ $book->isbn }}</div>
                    </div>
                @endif

                <div class="meta-item">
                    <div class="meta-label">Ditambahkan</div>
                    <div class="meta-value">{{ $book->created_at->format('d M Y') }}</div>
                </div>
            </div>

            <div class="action-buttons">
                @if($book->pdf_file_url)
                    <a href="{{ route('book.read', $book->slug) }}" class="btn-read">
                        <i class="fas fa-book-open"></i>
                        Baca Online
                    </a>

                    <a href="{{ route('book.download', $book->slug) }}" class="btn-download">
                        <i class="fas fa-download"></i>
                        Download PDF
                    </a>
                @else
                    <div style="color: #f44336; font-weight: bold;">
                        <i class="fas fa-exclamation-triangle"></i>
                        File PDF tidak tersedia
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Related Books -->
@if($relatedBooks->count() > 0)
<div class="related-books">
    <h2 class="section-title">📚 Buku Terkait</h2>
    <div class="books-grid">
        @foreach($relatedBooks as $relatedBook)
            <div class="book-card">
                <div class="book-card-cover">
                    @if($relatedBook->cover_image)
                        <img src="{{ $relatedBook->cover_image_url }}" alt="{{ $relatedBook->title }}">
                    @else
                        <div class="book-card-placeholder">📘</div>
                    @endif
                </div>
                <div class="book-card-title">{{ $relatedBook->title }}</div>
                @if($relatedBook->author)
                    <div class="book-card-author">{{ $relatedBook->author }}</div>
                @endif
                <a href="{{ route('book', $relatedBook->slug) }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-eye"></i> Lihat Detail
                </a>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    // Track page view
    document.addEventListener('DOMContentLoaded', function() {
        // Simple analytics - you can expand this
        console.log('Book viewed: {{ $book->title }}');

        // You could also send this to Google Analytics or other analytics service
        // gtag('event', 'book_view', {
        //     'book_title': '{{ $book->title }}',
        //     'book_category': '{{ $book->category->name }}'
        // });
    });

    // Share functionality (if you want to add social sharing)
    function shareBook() {
        if (navigator.share) {
            navigator.share({
                title: '{{ $book->title }}',
                text: 'Baca buku {{ $book->title }} di Perpustakaan Digital Desa Prigi',
                url: window.location.href
            });
        } else {
            // Fallback - copy to clipboard
            navigator.clipboard.writeText(window.location.href).then(function() {
                alert('Link berhasil disalin ke clipboard!');
            });
        }
    }

    // Smooth scroll to sections
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth'
                });
            }
        });
    });
</script>
@endpush
