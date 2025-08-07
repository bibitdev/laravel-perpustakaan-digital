@extends('layouts.app')

@section('title', 'Detail Buku: ' . $book->title)

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Detail Buku: {{ $book->title }}</h3>
        <div class="card-actions">
            <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <div class="text-center mb-4">
                    @if($book->cover_image)
                        <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" class="img-fluid rounded" style="max-height: 400px;">
                    @else
                        <div class="bg-secondary text-white p-5 rounded">
                            <i class="fas fa-book fa-5x"></i>
                            <p class="mt-3">Tidak ada cover</p>
                        </div>
                    @endif
                </div>

                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title">Informasi File</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong>File PDF:</strong>
                            @if($book->pdf_file)
                                <a href="{{ $book->pdf_file_url }}" target="_blank" class="btn btn-sm btn-secondary mt-2">
                                    <i class="fas fa-file-pdf"></i> Lihat PDF
                                </a>
                            @else
                                <span class="text-danger">Tidak ada file</span>
                            @endif
                        </div>
                        <div class="mb-3">
                            <strong>Ukuran File:</strong>
                            <span>{{ $book->pdf_file ? Storage::disk('public')->size($book->pdf_file) / 1024 / 1024 | number_format(2) . ' MB' : '-' }}</span>
                        </div>
                        <div>
                            <strong>Diunggah:</strong>
                            <span>{{ $book->created_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Status</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <strong>Status:</strong>
                            <span class="badge {{ $book->is_active ? 'badge-success' : 'badge-secondary' }}">
                                {{ $book->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                        <div class="mb-3">
                            <strong>Featured:</strong>
                            <span class="badge {{ $book->is_featured ? 'badge-warning' : 'badge-secondary' }}">
                                {{ $book->is_featured ? 'Ya' : 'Tidak' }}
                            </span>
                            @if($book->is_featured && $book->featured_until)
                                <div class="mt-2">
                                    <strong>Featured Until:</strong>
                                    <span>{{ $book->featured_until->format('d M Y') }}</span>
                                </div>
                            @endif
                        </div>
                        <div>
                            <strong>Total Views:</strong>
                            <span>{{ number_format($book->views_count) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="card-title">Informasi Buku</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="30%">Judul</th>
                                    <td>{{ $book->title }}</td>
                                </tr>
                                <tr>
                                    <th>Kategori</th>
                                    <td>{{ $book->category->name }}</td>
                                </tr>
                                <tr>
                                    <th>Penulis</th>
                                    <td>{{ $book->author ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Penerbit</th>
                                    <td>{{ $book->publisher ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Tahun Terbit</th>
                                    <td>{{ $book->publication_year ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>ISBN</th>
                                    <td>{{ $book->isbn ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah Halaman</th>
                                    <td>{{ $book->pages ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>Bahasa</th>
                                    <td>{{ $book->language }}</td>
                                </tr>
                                <tr>
                                    <th>Deskripsi</th>
                                    <td>{{ $book->description }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">Statistik Pembaca</h5>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <div class="stat-card">
                                    <div class="stat-icon"><i class="fas fa-eye"></i></div>
                                    <div class="stat-number">{{ number_format($viewStats['today']) }}</div>
                                    <div class="stat-label">Hari Ini</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-card">
                                    <div class="stat-icon"><i class="fas fa-calendar-week"></i></div>
                                    <div class="stat-number">{{ number_format($viewStats['this_week']) }}</div>
                                    <div class="stat-label">Minggu Ini</div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="stat-card">
                                    <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
                                    <div class="stat-number">{{ number_format($viewStats['this_month']) }}</div>
                                    <div class="stat-label">Bulan Ini</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .badge {
        display: inline-block;
        padding: 0.35em 0.65em;
        font-size: 0.75em;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        border-radius: 0.25rem;
    }

    .badge-success {
        color: #fff;
        background-color: #28a745;
    }

    .badge-secondary {
        color: #fff;
        background-color: #6c757d;
    }

    .badge-warning {
        color: #212529;
        background-color: #ffc107;
    }

    .table th {
        background-color: rgba(255, 215, 0, 0.1);
        color: #FFD700;
    }

    .table td, .table th {
        border-color: rgba(255, 255, 255, 0.1);
    }
</style>
@endpush
