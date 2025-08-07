@extends('layouts.app')

@section('title', 'Edit Buku: ' . $book->title)

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Edit Buku: {{ $book->title }}</h3>
    </div>

    <div class="card-body">
        <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label class="form-label">Judul Buku*</label>
                        <input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Deskripsi*</label>
                        <textarea name="description" class="form-control" rows="5" required>{{ old('description', $book->description) }}</textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Penulis</label>
                                <input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Penerbit</label>
                                <input type="text" name="publisher" class="form-control" value="{{ old('publisher', $book->publisher) }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Tahun Terbit</label>
                                <input type="number" name="publication_year" class="form-control" value="{{ old('publication_year', $book->publication_year) }}" min="1500" max="{{ date('Y') }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">ISBN</label>
                                <input type="text" name="isbn" class="form-control" value="{{ old('isbn', $book->isbn) }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class="form-label">Jumlah Halaman</label>
                                <input type="number" name="pages" class="form-control" value="{{ old('pages', $book->pages) }}" min="1">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Bahasa*</label>
                        <input type="text" name="language" class="form-control" value="{{ old('language', $book->language) }}" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Kategori*</label>
                        <select name="category_id" class="form-control" required>
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (old('category_id', $book->category_id) == $category->id) ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label class="form-label">Cover Buku Saat Ini</label>
                        @if($book->cover_image)
                            <img src="{{ $book->cover_image_url }}" alt="Current Cover" class="img-fluid mb-2" style="max-height: 200px; border-radius: 5px;">
                        @else
                            <div class="text-muted">Tidak ada cover</div>
                        @endif

                        <div class="custom-file mt-2">
                            <input type="file" name="cover_image" class="custom-file-input" id="coverImageInput" accept="image/*">
                            <label class="custom-file-label" for="coverImageInput">Ganti cover</label>
                        </div>
                        <small class="form-text text-muted">Format: JPEG/PNG, Maks: 2MB</small>
                        <div class="mt-2" id="coverPreview" style="display: none;">
                            <img id="coverPreviewImage" src="#" alt="Preview" style="max-width: 100%; max-height: 200px; border-radius: 5px;">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">File PDF Saat Ini</label>
                        <div class="mb-2">
                            <a href="{{ $book->pdf_file_url }}" target="_blank" class="btn btn-sm btn-secondary">
                                <i class="fas fa-file-pdf"></i> Lihat PDF
                            </a>
                        </div>

                        <div class="custom-file">
                            <input type="file" name="pdf_file" class="custom-file-input" id="pdfFileInput" accept=".pdf">
                            <label class="custom-file-label" for="pdfFileInput">Ganti PDF</label>
                        </div>
                        <small class="form-text text-muted">Format: PDF, Maks: 50MB</small>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="is_featured" class="custom-control-input" id="isFeatured" {{ old('is_featured', $book->is_featured) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="isFeatured">Featured Book</label>
                        </div>
                    </div>

                    <div class="form-group" id="featuredUntilGroup" style="{{ old('is_featured', $book->is_featured) ? '' : 'display: none;' }}">
                        <label class="form-label">Featured Until</label>
                        <input type="date" name="featured_until" class="form-control" value="{{ old('featured_until', $book->featured_until ? $book->featured_until->format('Y-m-d') : '') }}" min="{{ date('Y-m-d') }}">
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" name="is_active" class="custom-control-input" id="isActive" {{ old('is_active', $book->is_active) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="isActive">Aktif</label>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Buku
                </button>
                <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Cover image preview
    document.getElementById('coverImageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('coverPreview').style.display = 'block';
                document.getElementById('coverPreviewImage').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });

    // Show/hide featured until date
    document.getElementById('isFeatured').addEventListener('change', function() {
        document.getElementById('featuredUntilGroup').style.display = this.checked ? 'block' : 'none';
    });

    // Custom file input label
    document.querySelectorAll('.custom-file-input').forEach(input => {
        input.addEventListener('change', function() {
            const fileName = this.files[0]?.name || 'Pilih file';
            this.nextElementSibling.textContent = fileName;
        });
    });
</script>
@endpush
