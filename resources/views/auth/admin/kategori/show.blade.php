<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kategori - Admin Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; background-color: #f3f4f6; }
        #wrapper { display: flex; width: 100%; align-items: stretch; overflow: hidden; }
        #sidebar-wrapper { min-width: 260px; max-width: 260px; background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%); color: white; min-height: 100vh; transition: margin 0.25s ease-out; }
        #wrapper.toggled #sidebar-wrapper { margin-left: -260px; }
        @media (max-width: 768px) { #sidebar-wrapper { margin-left: -260px; } #wrapper.toggled #sidebar-wrapper { margin-left: 0; } }
        #page-content-wrapper { width: 100%; flex-grow: 1; transition: all 0.25s ease-out; }

        /* Style Khusus Card Buku */
        .book-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #eee;
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
        }
        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
        }
        .book-cover-container {
            width: 100%;
            height: 280px; /* Tinggi gambar tetap agar rapi */
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-bottom: 1px solid #eee;
        }
        .book-cover {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .book-title {
            font-size: 0.95rem;
            font-weight: 600;
            color: #2d3748;
            margin: 0;
            line-height: 1.5;
            /* Membatasi judul max 2 baris */
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body>

    <div class="d-flex" id="wrapper">
        @include('layouts.sidebar')

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 py-3 border-bottom">
                <div class="d-flex align-items-center w-100">
                    <button class="btn btn-light me-3 shadow-sm border" id="menu-toggle"><i class="bi bi-list fs-5"></i></button>
                    <h5 class="mb-0 fw-bold text-secondary">Detail Kategori</h5>
                </div>
            </nav>

            <div class="container-fluid p-4">

                {{-- HEADER & TOMBOL KEMBALI --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold text-dark mb-1">{{ $kategori->nama_kategori }}</h4>
                        <small class="text-muted">Menampilkan {{ $kategori->bukus->count() }} buku dalam kategori ini.</small>
                    </div>
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-light border shadow-sm text-secondary">
                        <i class="bi bi-arrow-left me-2"></i> Kembali
                    </a>
                </div>

                {{-- GRID BUKU --}}
                <div class="row g-4">
                    @forelse($kategori->bukus as $buku)
                        {{-- Kolom Grid Responsif --}}
                        <div class="col-6 col-md-4 col-lg-3 col-xl-2">
                            <div class="book-card position-relative text-center">

                                {{-- Area Gambar --}}
                                <div class="book-cover-container">
                                    @if($buku->cover)
                                        <img src="{{ asset('storage/' . $buku->cover) }}" class="book-cover" alt="{{ $buku->judul }}">
                                    @else
                                        <div class="text-muted">
                                            <i class="bi bi-image fs-1 opacity-25"></i>
                                            <div class="small mt-1">No Cover</div>
                                        </div>
                                    @endif
                                </div>

                                {{-- Area Judul --}}
                                <div class="p-3">
                                    <h6 class="book-title" title="{{ $buku->judul }}">{{ $buku->judul }}</h6>
                                </div>

                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="alert alert-light border text-center py-5 rounded-4">
                                <i class="bi bi-journal-x fs-1 text-muted opacity-25 mb-3 d-block"></i>
                                <h5 class="text-secondary fw-bold">Belum ada buku</h5>
                                <p class="text-muted mb-0">Kategori ini belum memiliki koleksi buku.</p>
                            </div>
                        </div>
                    @endforelse
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var el = document.getElementById("wrapper");
        var toggleButton = document.getElementById("menu-toggle");
        toggleButton.onclick = function () { el.classList.toggle("toggled"); };
    </script>
</body>
</html>
