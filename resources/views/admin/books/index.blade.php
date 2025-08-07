@extends('layouts.app')

@section('title', 'Manajemen Buku')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Daftar Buku</h3>
        <a href="{{ route('admin.books.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Buku
        </a>
    </div>

    <div class="card-body">
        <!-- Search and Filter Form -->
        <form action="{{ route('admin.books.index') }}" method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <input type="text" name="search" class="form-control" placeholder="Cari judul/penulis..." value="{{ request('search') }}">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <select name="category" class="form-control">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <select name="status" class="form-control">
                            <option value="">Semua Status</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                </div>
            </div>
        </form>

        <!-- Books Table -->
        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="50px">No</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Penulis</th>
                        <th>Status</th>
                        <th>Views</th>
                        <th width="150px">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($books as $book)
                    <tr>
                        <td>{{ $loop->iteration + $books->firstItem() - 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="mr-3" style="width: 50px; height: 70px; overflow: hidden;">
                                    <img src="{{ $book->cover_image_url }}" alt="{{ $book->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <div>
                                    <strong>{{ $book->title }}</strong><br>
                                    <small class="text-muted">{{ $book->created_at->format('d M Y') }}</small>
                                </div>
                            </div>
                        </td>
                        <td>{{ $book->category->name }}</td>
                        <td>{{ $book->author ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $book->is_active ? 'badge-success' : 'badge-secondary' }}">
                                {{ $book->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                            @if($book->is_featured)
                                <span class="badge badge-warning">Featured</span>
                            @endif
                        </td>
                        <td>{{ number_format($book->views_count) }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.books.show', $book) }}" class="btn btn-sm btn-secondary" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-primary" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $books->appends(request()->query())->links() }}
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

    .text-muted {
        color: rgba(255, 255, 255, 0.6) !important;
    }
</style>
@endpush
