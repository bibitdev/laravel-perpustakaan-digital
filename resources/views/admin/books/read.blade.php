<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Baca: {{ $book->title }} - Perpustakaan Digital</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #1a1a1a;
            color: white;
            overflow-x: hidden;
        }

        /* Header */
        .reader-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(0, 0, 0, 0.9);
            backdrop-filter: blur(20px);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .book-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .back-btn {
            background: rgba(255, 215, 0, 0.2);
            color: #FFD700;
            border: 1px solid rgba(255, 215, 0, 0.3);
            padding: 0.8rem 1.2rem;
            border-radius: 25px;
            text-decoration: none;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .back-btn:hover {
            background: rgba(255, 215, 0, 0.3);
            color: #FFD700;
            transform: translateY(-2px);
        }

        .book-title {
            font-size: 1.2rem;
            font-weight: bold;
            color: #FFD700;
        }

        .book-author {
            opacity: 0.7;
            font-size: 0.9rem;
        }

        .reader-controls {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .control-btn {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.8rem 1rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .control-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .control-btn.active {
            background: rgba(255, 215, 0, 0.2);
            border-color: #FFD700;
            color: #FFD700;
        }

        /* PDF Container */
        .pdf-container {
            margin-top: 80px;
            height: calc(100vh - 80px);
            position: relative;
            background: #2a2a2a;
        }

        .pdf-viewer {
            width: 100%;
            height: 100%;
            border: none;
            background: white;
        }

        /* Loading */
        .loading-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            z-index: 10;
        }

        .loading-spinner {
            width: 50px;
            height: 50px;
            border: 4px solid rgba(255, 215, 0, 0.3);
            border-top: 4px solid #FFD700;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Error State */
        .error-container {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            text-align: center;
            z-index: 10;
            max-width: 500px;
            padding: 2rem;
        }

        .error-icon {
            font-size: 4rem;
            color: #f44336;
            margin-bottom: 1rem;
        }

        .error-message {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.8;
        }

        /* Toolbar */
        .pdf-toolbar {
            position: fixed;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(0, 0, 0, 0.8);
            backdrop-filter: blur(20px);
            padding: 1rem;
            border-radius: 25px;
            display: flex;
            align-items: center;
            gap: 1rem;
            z-index: 1000;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .zoom-controls {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .zoom-btn {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .zoom-btn:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .zoom-level {
            padding: 0.5rem 1rem;
            background: rgba(255, 215, 0, 0.1);
            border: 1px solid rgba(255, 215, 0, 0.3);
            border-radius: 15px;
            color: #FFD700;
            font-weight: bold;
            min-width: 80px;
            text-align: center;
        }

        /* Fullscreen */
        .fullscreen-btn {
            background: rgba(255, 215, 0, 0.2);
            border: 1px solid rgba(255, 215, 0, 0.3);
            color: #FFD700;
            padding: 0.8rem 1.2rem;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .fullscreen-btn:hover {
            background: rgba(255, 215, 0, 0.3);
        }

        /* Mobile Responsiveness */
        @media (max-width: 768px) {
            .reader-header {
                padding: 1rem;
                flex-wrap: wrap;
                gap: 1rem;
            }

            .book-info {
                flex: 1;
                min-width: 0;
            }

            .book-title {
                font-size: 1rem;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .reader-controls {
                gap: 0.5rem;
            }

            .control-btn {
                padding: 0.6rem 0.8rem;
                font-size: 0.9rem;
            }

            .pdf-toolbar {
                left: 1rem;
                right: 1rem;
                transform: none;
                justify-content: center;
                flex-wrap: wrap;
                gap: 0.5rem;
            }
        }

        /* Dark mode toggle */
        .theme-toggle {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.8rem;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* PDF.js custom styling */
        .pdfViewer {
            padding: 2rem 0;
        }

        .page {
            margin: 1rem auto;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            border-radius: 8px;
            overflow: hidden;
        }

        /* Hide default PDF.js toolbar */
        #toolbarContainer {
            display: none !important;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="reader-header">
        <div class="book-info">
            <a href="{{ route('book', $book->slug) }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Kembali
            </a>
            <div>
                <div class="book-title">{{ $book->title }}</div>
                @if($book->author)
                    <div class="book-author">oleh {{ $book->author }}</div>
                @endif
            </div>
        </div>

        <div class="reader-controls">
            <button class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark/Light Mode">
                <i class="fas fa-adjust"></i>
            </button>

            <button class="control-btn" onclick="toggleFullscreen()" title="Fullscreen">
                <i class="fas fa-expand"></i>
                <span class="desktop-only">Fullscreen</span>
            </button>

            <a href="{{ route('book.download', $book->slug) }}" class="control-btn" title="Download PDF">
                <i class="fas fa-download"></i>
                <span class="desktop-only">Download</span>
            </a>
        </div>
    </div>

    <!-- PDF Container -->
    <div class="pdf-container" id="pdfContainer">
        <!-- Loading State -->
        <div class="loading-container" id="loadingContainer">
            <div class="loading-spinner"></div>
            <p>Memuat buku...</p>
        </div>

        <!-- Error State -->
        <div class="error-container" id="errorContainer" style="display: none;">
            <div class="error-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="error-message">
                Maaf, terjadi kesalahan saat memuat buku. Silakan coba lagi.
            </div>
            <a href="{{ route('book', $book->slug) }}" class="back-btn">
                <i class="fas fa-arrow-left"></i>
                Kembali ke Detail Buku
            </a>
        </div>

        <!-- PDF Viewer -->
        <iframe
            id="pdfViewer"
            class="pdf-viewer"
            src="{{ $book->pdf_file_url }}#toolbar=0&navpanes=0&scrollbar=0"
            style="display: none;"
            onload="onPdfLoad()"
            onerror="onPdfError()">
        </iframe>
    </div>

    <!-- PDF Toolbar -->
    <div class="pdf-toolbar" id="pdfToolbar" style="display: none;">
        <div class="zoom-controls">
            <button class="zoom-btn" onclick="zoomOut()" title="Zoom Out">
                <i class="fas fa-minus"></i>
            </button>
            <div class="zoom-level" id="zoomLevel">100%</div>
            <button class="zoom-btn" onclick="zoomIn()" title="Zoom In">
                <i class="fas fa-plus"></i>
            </button>
        </div>

        <button class="fullscreen-btn" onclick="toggleFullscreen()">
            <i class="fas fa-expand-arrows-alt"></i>
            Fullscreen
        </button>
    </div>

    <script>
        let currentZoom = 100;
        let isFullscreen = false;
        let isDarkMode = true;

        // PDF Load Success
        function onPdfLoad() {
            document.getElementById('loadingContainer').style.display = 'none';
            document.getElementById('pdfViewer').style.display = 'block';
            document.getElementById('pdfToolbar').style.display = 'flex';

            console.log('PDF loaded successfully');
        }

        // PDF Load Error
        function onPdfError() {
            document.getElementById('loadingContainer').style.display = 'none';
            document.getElementById('errorContainer').style.display = 'block';

            console.error('Failed to load PDF');
        }

        // Zoom Functions
        function zoomIn() {
            if (currentZoom < 200) {
                currentZoom += 25;
                applyZoom();
            }
        }

        function zoomOut() {
            if (currentZoom > 50) {
                currentZoom -= 25;
                applyZoom();
            }
        }

        function applyZoom() {
            const iframe = document.getElementById('pdfViewer');
            iframe.style.transform = `scale(${currentZoom / 100})`;
            iframe.style.transformOrigin = 'top center';

            document.getElementById('zoomLevel').textContent = currentZoom + '%';
        }

        // Fullscreen Toggle
        function toggleFullscreen() {
            const container = document.getElementById('pdfContainer');

            if (!isFullscreen) {
                if (container.requestFullscreen) {
                    container.requestFullscreen();
                } else if (container.mozRequestFullScreen) {
                    container.mozRequestFullScreen();
                } else if (container.webkitRequestFullscreen) {
                    container.webkitRequestFullscreen();
                } else if (container.msRequestFullscreen) {
                    container.msRequestFullscreen();
                }
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.mozCancelFullScreen) {
                    document.mozCancelFullScreen();
                } else if (document.webkitExitFullscreen) {
                    document.webkitExitFullscreen();
                } else if (document.msExitFullscreen) {
                    document.msExitFullscreen();
                }
            }
        }

        // Listen for fullscreen changes
        document.addEventListener('fullscreenchange', function() {
            isFullscreen = !!document.fullscreenElement;
            updateFullscreenButton();
        });

        document.addEventListener('webkitfullscreenchange', function() {
            isFullscreen = !!document.webkitFullscreenElement;
            updateFullscreenButton();
        });

        document.addEventListener('mozfullscreenchange', function() {
            isFullscreen = !!document.mozFullScreenElement;
            updateFullscreenButton();
        });

        function updateFullscreenButton() {
            const btn = document.querySelector('.fullscreen-btn');
            const icon = btn.querySelector('i');

            if (isFullscreen) {
                icon.className = 'fas fa-compress-arrows-alt';
                btn.innerHTML = '<i class="fas fa-compress-arrows-alt"></i> Exit Fullscreen';
            } else {
                icon.className = 'fas fa-expand-arrows-alt';
                btn.innerHTML = '<i class="fas fa-expand-arrows-alt"></i> Fullscreen';
            }
        }

        // Theme Toggle
        function toggleTheme() {
            isDarkMode = !isDarkMode;
            const body = document.body;

            if (isDarkMode) {
                body.style.background = '#1a1a1a';
                body.style.color = 'white';
            } else {
                body.style.background = '#f5f5f5';
                body.style.color = '#333';
            }
        }

        // Keyboard Shortcuts
        document.addEventListener('keydown', function(e) {
            switch(e.key) {
                case 'Escape':
                    if (isFullscreen) {
                        toggleFullscreen();
                    }
                    break;
                case 'f':
                case 'F':
                    if (e.ctrlKey || e.metaKey) {
                        e.preventDefault();
                        toggleFullscreen();
                    }
                    break;
                case '+':
                case '=':
                    if (e.ctrlKey || e.metaKey) {
                        e.preventDefault();
                        zoomIn();
                    }
                    break;
                case '-':
                    if (e.ctrlKey || e.metaKey) {
                        e.preventDefault();
                        zoomOut();
                    }
                    break;
                case '0':
                    if (e.ctrlKey || e.metaKey) {
                        e.preventDefault();
                        currentZoom = 100;
                        applyZoom();
                    }
                    break;
            }
        });

        // Auto-hide toolbar on inactivity
        let toolbarTimeout;
        let isToolbarVisible = true;

        function showToolbar() {
            const toolbar = document.getElementById('pdfToolbar');
            const header = document.querySelector('.reader-header');

            toolbar.style.opacity = '1';
            header.style.opacity = '1';
            isToolbarVisible = true;

            clearTimeout(toolbarTimeout);
            toolbarTimeout = setTimeout(hideToolbar, 3000);
        }

        function hideToolbar() {
            if (!isFullscreen) return;

            const toolbar = document.getElementById('pdfToolbar');
            const header = document.querySelector('.reader-header');

            toolbar.style.opacity = '0';
            header.style.opacity = '0';
            isToolbarVisible = false;
        }

        // Show toolbar on mouse move
        document.addEventListener('mousemove', showToolbar);
        document.addEventListener('click', showToolbar);

        // Touch gestures for mobile
        let touchStartX = 0;
        let touchStartY = 0;

        document.addEventListener('touchstart', function(e) {
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
        });

        document.addEventListener('touchend', function(e) {
            const touchEndX = e.changedTouches[0].clientX;
            const touchEndY = e.changedTouches[0].clientY;

            const deltaX = touchEndX - touchStartX;
            const deltaY = touchEndY - touchStartY;

            // Swipe gestures
            if (Math.abs(deltaX) > Math.abs(deltaY) && Math.abs(deltaX) > 50) {
                if (deltaX > 0) {
                    // Swipe right - could implement page navigation
                    console.log('Swipe right');
                } else {
                    // Swipe left - could implement page navigation
                    console.log('Swipe left');
                }
            }
        });

        // Prevent context menu on PDF
        document.getElementById('pdfViewer').addEventListener('contextmenu', function(e) {
            e.preventDefault();
        });

        // Track reading time
        let startTime = Date.now();
        let readingTime = 0;

        function trackReadingTime() {
            readingTime = Math.floor((Date.now() - startTime) / 1000);

            // Send reading time to server every 30 seconds
            if (readingTime % 30 === 0 && readingTime > 0) {
                // You could implement an AJAX call here to track reading analytics
                console.log('Reading time:', readingTime, 'seconds');
            }
        }

        setInterval(trackReadingTime, 1000);

        // Page visibility API to pause tracking when tab is not active
        document.addEventListener('visibilitychange', function() {
            if (document.visibilityState === 'visible') {
                startTime = Date.now() - (readingTime * 1000);
            }
        });

        // Fallback error handling
        setTimeout(function() {
            const iframe = document.getElementById('pdfViewer');
            const loading = document.getElementById('loadingContainer');

            if (loading.style.display !== 'none' && iframe.style.display === 'none') {
                console.warn('PDF loading timeout, showing error');
                onPdfError();
            }
        }, 15000); // 15 second timeout

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            console.log('PDF Reader initialized');
            console.log('Book:', '{{ $book->title }}');
            console.log('PDF URL:', '{{ $book->pdf_file_url }}');
        });
    </script>

    <style>
        /* Hide desktop-only elements on mobile */
        @media (max-width: 768px) {
            .desktop-only {
                display: none;
            }
        }

        /* Smooth transitions for toolbar */
        .reader-header,
        .pdf-toolbar {
            transition: opacity 0.3s ease;
        }

        /* Custom scrollbar for webkit browsers */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }

        ::-webkit-scrollbar-thumb {
            background: rgba(255, 215, 0, 0.5);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 215, 0, 0.7);
        }
    </style>
</body>
</html>
