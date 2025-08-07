@extends('admin.layouts.app')

@section('page-title', 'Tambah Buku Baru')
@section('page-subtitle', 'Menambahkan buku ke koleksi perpustakaan')

@push('styles')
<style>
    .form-container {
        max-width: 900px;
        margin: 0 auto;
    }

    .form-card {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(20px);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .form-section {
        margin-bottom: 2rem;
    }

    .section-title {
        font-size: 1.3rem;
        color: #FFD700;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 1px solid rgba(255, 215, 0, 0.3);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .form-row.single {
        grid-template-columns: 1fr;
    }

    .file-upload-area {
        border: 2px dashed rgba(255, 215, 0, 0.5);
        border-radius: 10px;
        padding: 2rem;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s ease;
        background: rgba(255, 215, 0, 0.05);
    }

    .file-upload-area:hover {
        border-color: #FFD700;
        background: rgba(255, 215, 0, 0.1);
    }

    .file-upload-area.dragover {
        border-color: #FFD700;
        background: rgba(255, 215, 0, 0.2);
    }

    .file-upload-icon {
        font-size: 3rem;
        color: #FFD700;
        margin-bottom: 1rem;
    }

    .file-info {
        margin-top: 1rem;
        padding: 1rem;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 8px;
        display: none;
    }

    .file-info.show {
        display: block;
    }

    .preview-container {
        margin-top: 1rem;
        text-align: center;
    }

    .image-preview {
        max-width: 200px;
        max-height: 250px;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
    }

    .form-actions {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        padding-top: 2rem;
        border-top: 1px solid rgba(255, 255, 255, 0.2);
    }

    .required-indicator {
        color: #f44336;
        margin-left: 0.2rem;
    }

    .help-text {
        font-size: 0.9rem;
        opacity: 0.7;
        margin-top: 0.3rem;
    }

    .checkbox-container {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }

    .checkbox-container input[type="checkbox"] {
        width: auto;
        margin: 0;
    }

    .datetime-input {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.3);
        color: white;
        border-radius: 10px;
        padding: 1rem;
    }

    .datetime-input:focus {
        border-color: #FFD700;
        box-shadow: 0 0 0 2px rgba(255, 215, 0, 0.2);
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column;
        }
    }
</style>
@endpush

@section('content')
<div class="form-container">
    <!-- Back Button -->
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Buku
        </a>
    </div>

    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data" id="bookForm">
        @csrf

        <!-- Basic Information -->
        <div class="form-card">
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-info-circle"></i> Informasi Dasar
                </h3>

                <div class="form-row single">
                    <div class="form-group">
                        <label class="form-label">
                            Judul Buku <span class="required-indicator">*</span>
                        </label>
                        <input type="text" name="title" class="form-control"
                               placeholder="Masukkan judul buku"
                               value="{{ old('title') }}" required>
                        <div class="help-text">Judul akan otomatis menjadi URL (slug)</div>
                    </div>
                </div>

                <div class="form-row single">
                    <div class="form-group">
                        <label class="form-label">
                            Deskripsi <span class="required-indicator">*</span>
                        </label>
                        <textarea name="description" class="form-control" rows="4"
                                  placeholder="Berikan deskripsi singkat tentang buku" required>{{ old('description') }}</textarea>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Penulis</label>
                        <input type="text" name="author" class="form-control"
                               placeholder="Nama penulis"
                               value="{{ old('author') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Penerbit</label>
                        <input type="text" name="publisher" class="form-control"
                               placeholder="Nama penerbit"
                               value="{{ old('publisher') }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Tahun Terbit</label>
                        <input type="number" name="publication_year" class="form-control"
                               placeholder="2024"
                               min="1500" max="{{ date('Y') }}"
                               value="{{ old('publication_year') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">ISBN</label>
                        <input type="text" name="isbn" class="form-control"
                               placeholder="978-3-16-148410-0"
                               value="{{ old('isbn') }}">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Jumlah Halaman</label>
                        <input type="number" name="pages" class="form-control"
                               placeholder="250" min="1"
                               value="{{ old('pages') }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">
                            Bahasa <span class="required-indicator">*</span>
                        </label>
                        <select name="language" class="form-control" required>
                            <option value="Bahasa Indonesia" {{ old('language') == 'Bahasa Indonesia' ? 'selected' : '' }}>Bahasa Indonesia</option>
                            <option value="English" {{ old('language') == 'English' ? 'selected' : '' }}>English</option>
                            <option value="Jawa" {{ old('language') == 'Jawa' ? 'selected' : '' }}>Bahasa Jawa</option>
                            <option value="Sunda" {{ old('language') == 'Sunda' ? 'selected' : '' }}>Bahasa Sunda</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Category -->
        <div class="form-card">
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-tags"></i> Kategori
                </h3>

                <div class="form-group">
                    <label class="form-label">
                        Pilih Kategori <span class="required-indicator">*</span>
                    </label>
                    <select name="category_id" class="form-control" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->icon }} {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @if($categories->count() == 0)
                        <div class="help-text" style="color: #f44336;">
                            Belum ada kategori. <a href="{{ route('admin.categories.create') }}" style="color: #FFD700;">Buat kategori baru</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Files Upload -->
        <div class="form-card">
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-file-upload"></i> Upload File
                </h3>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Cover Buku</label>
                        <div class="file-upload-area" onclick="document.getElementById('cover_image').click()">
                            <i class="fas fa-image file-upload-icon"></i>
                            <div>
                                <strong>Klik untuk upload cover</strong><br>
                                <small>atau drag & drop file di sini</small>
                            </div>
                            <div class="help-text">Format: JPG, PNG (Max: 2MB)</div>
                        </div>
                        <input type="file" id="cover_image" name="cover_image" accept="image/*" style="display: none;">
                        <div class="file-info" id="coverInfo">
                            <div>📄 <span id="coverFileName"></span></div>
                            <div>📏 <span id="coverFileSize"></span></div>
                        </div>
                        <div class="preview-container">
                            <img id="coverPreview" class="image-preview" style="display: none;">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            File PDF <span class="required-indicator">*</span>
                        </label>
                        <div class="file-upload-area" onclick="document.getElementById('pdf_file').click()">
                            <i class="fas fa-file-pdf file-upload-icon"></i>
                            <div>
                                <strong>Klik untuk upload PDF</strong><br>
                                <small>atau drag & drop file di sini</small>
                            </div>
                            <div class="help-text">Format: PDF (Max: 50MB)</div>
                        </div>
                        <input type="file" id="pdf_file" name="pdf_file" accept=".pdf" required style="display: none;">
                        <div class="file-info" id="pdfInfo">
                            <div>📄 <span id="pdfFileName"></span></div>
                            <div>📏 <span id="pdfFileSize"></span></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Settings -->
        <div class="form-card">
            <div class="form-section">
                <h3 class="section-title">
                    <i class="fas fa-cog"></i> Pengaturan
                </h3>

                <div class="form-row">
                    <div class="form-group">
                        <div class="checkbox-container">
                            <input type="checkbox" name="is_active" id="is_active" value="1"
                                   {{ old('is_active', true) ? 'checked' : '' }}>
                            <label for="is_active" class="form-label" style="margin-bottom: 0;">Aktifkan Buku</label>
                        </div>
                        <div class="help-text">Buku yang aktif akan tampil di website</div>
                    </div>

                    <div class="form-group">
                        <div class="checkbox-container">
                            <input type="checkbox" name="is_featured" id="is_featured" value="1"
                                   {{ old('is_featured') ? 'checked' : '' }}>
                            <label for="is_featured" class="form-label" style="margin-bottom: 0;">Jadikan Featured</label>
                        </div>
                        <div class="help-text">Buku featured akan ditampilkan di beranda</div>
                    </div>
                </div>

                <div class="form-group" id="featuredUntilGroup" style="display: none;">
                    <label class="form-label">Featured Sampai</label>
                    <input type="datetime-local" name="featured_until" class="datetime-input"
                           value="{{ old('featured_until') }}">
                    <div class="help-text">Kosongkan jika ingin featured permanen</div>
                </div>
            </div>
        </div>

        <!-- Form Actions -->
        <div class="form-actions">
            <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">
                <i class="fas fa-times"></i> Batal
            </a>
            <button type="button" class="btn btn-info" onclick="previewBook()">
                <i class="fas fa-eye"></i> Preview
            </button>
            <button type="submit" class="btn btn-primary" id="submitBtn">
                <i class="fas fa-save"></i> Simpan Buku
            </button>
        </div>
    </form>
</div>

<!-- Preview Modal -->
<div id="previewModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 9999; overflow-y: auto;">
    <div style="max-width: 800px; margin: 2rem auto; background: rgba(255,255,255,0.1); backdrop-filter: blur(20px); border-radius: 20px; padding: 2rem; color: white;">
        <div style="display: flex; justify-content: between; align-items: center; margin-bottom: 2rem;">
            <h3 style="color: #FFD700;">📖 Preview Buku</h3>
            <button onclick="closePreview()" style="background: none; border: none; color: white; font-size: 1.5rem; cursor: pointer;">✕</button>
        </div>
        <div id="previewContent"></div>
        <div style="text-align: center; margin-top: 2rem;">
            <button onclick="closePreview()" class="btn btn-secondary">Tutup</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // File upload handling
    function setupFileUpload(inputId, infoId, previewId = null) {
        const input = document.getElementById(inputId);
        const info = document.getElementById(infoId);
        const preview = previewId ? document.getElementById(previewId) : null;

        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Show file info
                document.getElementById(infoId.replace('Info', 'FileName')).textContent = file.name;
                document.getElementById(infoId.replace('Info', 'FileSize')).textContent = formatFileSize(file.size);
                info.classList.add('show');

                // Show preview for images
                if (preview && file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        preview.src = e.target.result;
                        preview.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                }

                // Validate file size
                const maxSize = inputId === 'pdf_file' ? 50 * 1024 * 1024 : 2 * 1024 * 1024; // 50MB for PDF, 2MB for images
                if (file.size > maxSize) {
                    alert(`File terlalu besar! Maksimal ${formatFileSize(maxSize)}`);
                    input.value = '';
                    info.classList.remove('show');
                    if (preview) preview.style.display = 'none';
                }
            }
        });

        // Drag and drop
        const uploadArea = input.parentElement.querySelector('.file-upload-area');
        uploadArea.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('dragover');
        });

        uploadArea.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
        });

        uploadArea.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('dragover');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                input.files = files;
                input.dispatchEvent(new Event('change'));
            }
        });
    }

    // Setup file uploads
    setupFileUpload('cover_image', 'coverInfo', 'coverPreview');
    setupFileUpload('pdf_file', 'pdfInfo');

    // Format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Featured checkbox handler
    document.getElementById('is_featured').addEventListener('change', function() {
        const featuredUntilGroup = document.getElementById('featuredUntilGroup');
        if (this.checked) {
            featuredUntilGroup.style.display = 'block';
        } else {
            featuredUntilGroup.style.display = 'none';
        }
    });

    // Form validation
    document.getElementById('bookForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        const pdfFile = document.getElementById('pdf_file').files[0];

        if (!pdfFile) {
            e.preventDefault();
            alert('File PDF wajib diupload!');
            return;
        }

        // Show loading state
        submitBtn.innerHTML = '<span class="loading"></span> Menyimpan...';
        submitBtn.disabled = true;
    });

    // Auto-generate slug preview
    document.querySelector('input[name="title"]').addEventListener('input', function() {
        const title = this.value;
        const slug = title.toLowerCase()
            .replace(/[^a-z0-9\s-]/g, '')
            .replace(/\s+/g, '-')
            .replace(/-+/g, '-')
            .trim('-');

        // Show slug preview (you can add a preview element if needed)
        console.log('Generated slug:', slug);
    });

    // Preview function
    function previewBook() {
        const formData = new FormData(document.getElementById('bookForm'));
        const previewContent = document.getElementById('previewContent');

        let html = '<div style="display: grid; grid-template-columns: auto 1fr; gap: 2rem; align-items: start;">';

        // Cover preview
        const coverFile = document.getElementById('cover_image').files[0];
        if (coverFile) {
            const reader = new FileReader();
            reader.onload = function(e) {
                html += `<img src="${e.target.result}" style="width: 200px; height: 250px; object-fit: cover; border-radius: 10px;">`;
                showPreviewContent(html, formData);
            };
            reader.readAsDataURL(coverFile);
        } else {
            html += '<div style="width: 200px; height: 250px; background: linear-gradient(45deg, #667eea, #764ba2); border-radius: 10px; display: flex; align-items: center; justify-content: center; font-size: 3rem;">📖</div>';
            showPreviewContent(html, formData);
        }
    }

    function showPreviewContent(html, formData) {
        html += '<div>';
        html += `<h2 style="color: #FFD700; margin-bottom: 1rem;">${formData.get('title') || 'Judul Buku'}</h2>`;

        if (formData.get('author')) {
            html += `<p><i class="fas fa-user"></i> <strong>Penulis:</strong> ${formData.get('author')}</p>`;
        }

        if (formData.get('publisher')) {
            html += `<p><i class="fas fa-building"></i> <strong>Penerbit:</strong> ${formData.get('publisher')}</p>`;
        }

        if (formData.get('publication_year')) {
            html += `<p><i class="fas fa-calendar"></i> <strong>Tahun:</strong> ${formData.get('publication_year')}</p>`;
        }

        if (formData.get('pages')) {
            html += `<p><i class="fas fa-file-alt"></i> <strong>Halaman:</strong> ${formData.get('pages')}</p>`;
        }

        html += `<p><i class="fas fa-language"></i> <strong>Bahasa:</strong> ${formData.get('language')}</p>`;

        const categorySelect = document.querySelector('select[name="category_id"]');
        const selectedCategory = categorySelect.options[categorySelect.selectedIndex];
        if (selectedCategory.value) {
            html += `<p><i class="fas fa-tag"></i> <strong>Kategori:</strong> ${selectedCategory.text}</p>`;
        }

        if (formData.get('description')) {
            html += `<div style="margin-top: 1rem;"><strong>Deskripsi:</strong><br>${formData.get('description').replace(/\n/g, '<br>')}</div>`;
        }

        // Status badges
        html += '<div style="margin-top: 1rem;">';
        if (formData.get('is_active')) {
            html += '<span style="background: rgba(76, 175, 80, 0.2); color: #4CAF50; padding: 0.2rem 0.8rem; border-radius: 15px; font-size: 0.8rem; margin-right: 0.5rem;">Aktif</span>';
        }
        if (formData.get('is_featured')) {
            html += '<span style="background: rgba(255, 193, 7, 0.2); color: #FFC107; padding: 0.2rem 0.8rem; border-radius: 15px; font-size: 0.8rem;"><i class="fas fa-star"></i> Featured</span>';
        }
        html += '</div>';

        html += '</div></div>';

        document.getElementById('previewContent').innerHTML = html;
        document.getElementById('previewModal').style.display = 'block';
    }

    function closePreview() {
        document.getElementById('previewModal').style.display = 'none';
    }

    // Close modal when clicking outside
    document.getElementById('previewModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closePreview();
        }
    });
</script>
@endpush
