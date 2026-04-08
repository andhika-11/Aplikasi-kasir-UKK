<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpuskita</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* --- PALET STRICTLY MINIMALIST --- */
        :root {
            --bg-body: #F7FAFC;          /* Background halaman (sangat muda) */
            --bg-surface: #FFFFFF;       /* Background kartu (putih bersih) */
            --primary-navy: #1A202C;     /* Warna Dominan Gelap (Hero/Text) */
            --accent-indigo: #667EEA;    /* Warna Aksen (Tombol/Link) */
            --border-color: #E2E8F0;     /* Garis tipis */
            --text-muted: #718096;       /* Teks sekunder */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-body);
            color: var(--primary-navy);
            overflow-x: hidden;
        }

        a { text-decoration: none; }

        /* --- NAVBAR TAMU (KHUSUS LANDING PAGE) --- */
        .navbar-custom {
            background: var(--bg-surface);
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 0;
        }
        .navbar-brand {
            font-weight: 800;
            color: var(--primary-navy) !important;
            font-size: 1.5rem;
            display: flex; align-items: center; gap: 10px;
            letter-spacing: -0.5px;
        }

        /* Tombol Navbar */
        .btn-nav-login {
            color: var(--primary-navy);
            font-weight: 600;
            margin-right: 10px;
            transition: color 0.2s;
        }
        .btn-nav-login:hover { color: var(--accent-indigo); }

        .btn-nav-register {
            background-color: var(--primary-navy);
            color: white;
            font-weight: 600;
            padding: 8px 24px;
            border-radius: 50px;
            transition: background 0.2s;
        }
        .btn-nav-register:hover {
            background-color: #2D3748;
            color: white;
        }

        /* --- HERO BANNER --- */
        .hero-section {
            background-color: var(--primary-navy); /* Deep Navy */
            border-radius: 20px;
            padding: 4rem 3rem;
            color: white;
            position: relative;
            overflow: hidden;
            margin-bottom: 3rem;
        }

        /* Dekorasi Geometris Minimalis */
        .hero-circle {
            position: absolute;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }
        .c-1 { width: 400px; height: 400px; top: -100px; right: -100px; }
        .c-2 { width: 250px; height: 250px; bottom: -50px; right: 20%; border-color: rgba(102, 126, 234, 0.2); }

        .hero-title { font-weight: 700; font-size: 2.5rem; margin-bottom: 0.5rem; letter-spacing: -1px; }
        .hero-subtitle { font-weight: 300; font-size: 1rem; opacity: 0.8; max-width: 600px; color: #CBD5E0; }

        /* --- CARD BUKU --- */
        .book-card {
            background: var(--bg-surface);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 1.2rem;
            height: 100%;
            transition: all 0.2s ease;
            position: relative;
        }
        .book-card:hover {
            border-color: var(--accent-indigo);
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .book-cover-wrapper {
            height: 220px;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 1rem;
            position: relative;
            background: #F7FAFC;
            border: 1px solid var(--border-color);
        }
        .book-cover {
            width: 100%; height: 100%; object-fit: cover;
            transition: transform 0.3s;
        }

        .tag-badge {
            font-size: 0.7rem;
            padding: 4px 10px;
            border-radius: 4px;
            font-weight: 600;
            background-color: #F7FAFC;
            color: var(--primary-navy);
            border: 1px solid var(--border-color);
            display: inline-block;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .book-title {
            font-weight: 700; font-size: 1rem; color: var(--primary-navy);
            margin-bottom: 0.2rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
        }
        .book-author {
            color: var(--text-muted); font-size: 0.85rem; display: flex; align-items: center; gap: 5px; margin-bottom: 1rem;
        }

        /* Tombol Detail */
        .btn-detail {
            border: 1px solid var(--primary-navy);
            color: var(--primary-navy);
            border-radius: 6px;
            padding: 8px 0; width: 100%; font-weight: 500; font-size: 0.85rem;
            transition: all 0.2s; background: transparent; display: block; text-align: center;
        }
        .btn-detail:hover {
            background: var(--primary-navy);
            color: white;
        }

        /* --- INFO SECTIONS --- */
        .section-header {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;
            border-bottom: 1px solid var(--border-color);
            padding-bottom: 1rem;
        }
        .section-title {
            font-weight: 700; font-size: 1.25rem; color: var(--primary-navy); margin: 0;
            letter-spacing: -0.5px;
        }

        .info-box {
            background: var(--bg-surface);
            border-radius: 12px;
            padding: 2rem;
            height: 100%;
            border: 1px solid var(--border-color);
            transition: 0.2s;
        }
        .info-box:hover { border-color: var(--accent-indigo); }

        .icon-circle {
            width: 45px; height: 45px; border-radius: 8px; display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; margin-bottom: 1rem;
            background: #F7FAFC;
            color: var(--primary-navy);
            border: 1px solid var(--border-color);
        }

        /* Badge Populer */
        .badge-popular {
            position: absolute; top: 10px; right: 10px; z-index: 5;
            background: var(--primary-navy);
            color: #fff; font-weight: 600; font-size: 0.7rem;
            padding: 4px 10px; border-radius: 4px;
            display: flex; align-items: center; gap: 5px;
        }

        /* DESKRIPSI PERPUSKITA */
        .desc-box {
            background: #fff;
            border: 1px solid var(--border-color);
            border-left: 4px solid var(--accent-indigo);
            border-radius: 8px;
            padding: 2rem;
            margin-bottom: 3rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
        }
        .desc-text {
            color: var(--text-muted);
            line-height: 1.8;
            font-size: 0.95rem;
            text-align: justify;
        }

        /* --- FOOTER STYLES --- */
        .footer-section {
            background-color: var(--primary-navy);
            color: #CBD5E0;
        }
        .footer-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: #FFFFFF;
            margin-bottom: 1rem;
            letter-spacing: -0.5px;
        }
        .footer-text {
            font-size: 0.9rem;
            line-height: 1.7;
            color: #A0AEC0;
        }
        .footer-title {
            color: #FFFFFF;
            font-weight: 600;
            margin-bottom: 1.2rem;
            font-size: 1.1rem;
        }
        .footer-link {
            color: #A0AEC0;
            text-decoration: none;
            transition: all 0.2s ease;
            display: block;
            margin-bottom: 0.6rem;
            font-size: 0.9rem;
        }
        .footer-link:hover {
            color: var(--accent-indigo);
            transform: translateX(5px);
        }
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            margin-top: 3rem;
            padding-top: 1.5rem;
            font-size: 0.85rem;
            text-align: center;
            color: #718096;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ url('/') }}">
                <span class="d-sm-block">Perpus<span style="color: var(--accent-indigo)">Kita</span></span>
            </a>

            <button class="navbar-toggler border shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    </ul>

                <div class="d-flex">
                    <a href="{{ route('login') }}" class="btn btn-nav-login nav-link d-flex align-items-center">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-nav-register nav-link">
                        Daftar
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-4">

        <div class="hero-section">
            <div class="hero-circle c-1"></div>
            <div class="hero-circle c-2"></div>

            <div class="row align-items-center position-relative z-1">
                <div class="col-lg-7">
                    <h1 class="hero-title">Selamat Datang di Perpuskita.</h1>
                    <p class="hero-subtitle">Akses pengetahuan tanpa batas menuju ilmu yang tak terbatas. Temukan ribuan koleksi buku digital untuk menunjang wawasan Anda.</p>

                    <div class="mt-4">
                        <a href="{{ route('register') }}" class="btn btn-light fw-bold px-4 py-2 rounded-pill me-2">
                            Mulai Membaca
                        </a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                    <i class="bi bi-book" style="font-size: 8rem; opacity: 0.1;"></i>
                </div>
            </div>
        </div>

        <div class="mt-5">
            <div class="section-header">
                <h4 class="section-title">Paling Sering Dipinjam</h4>
            </div>

            <div class="row g-4">
                @forelse($bukus->take(4) as $buku) {{-- Mengambil 4 buku contoh --}}
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="book-card">
                        <div class="badge-popular">
                            <i class="bi bi-star-fill text-warning"></i> Populer
                        </div>

                        <div class="book-cover-wrapper">
                            @if($buku->cover)
                                <img src="{{ asset('storage/' . $buku->cover) }}" class="book-cover" alt="{{ $buku->judul }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                    <i class="bi bi-image fs-1 opacity-25"></i>
                                </div>
                            @endif
                        </div>

                        @foreach($buku->kategoris->take(1) as $kat)
                            <span class="tag-badge">{{ $kat->nama_kategori }}</span>
                        @endforeach

                        <h5 class="book-title" title="{{ $buku->judul }}">{{ $buku->judul }}</h5>
                        <div class="book-author">
                            <i class="bi bi-person"></i> <span>{{ $buku->penulis }}</span>
                        </div>

                        <div class="mt-auto">
                            <a href="#" onclick="askToLogin(event)" class="btn btn-detail">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-4 text-muted">
                    <small>Belum ada data buku.</small>
                </div>
                @endforelse
            </div>
        </div>

        <div class="mt-5">
            <div class="section-header">
                <h4 class="section-title">Koleksi Terbaru</h4>
            </div>

            <div class="row g-4">
                @forelse($bukus->skip(4)->take(4) as $buku) {{-- Mengambil buku urutan berikutnya --}}
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="book-card">
                        <div class="book-cover-wrapper">
                            @if($buku->cover)
                                <img src="{{ asset('storage/' . $buku->cover) }}" class="book-cover" alt="{{ $buku->judul }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted">
                                    <i class="bi bi-image fs-1 opacity-25"></i>
                                </div>
                            @endif
                        </div>

                        @foreach($buku->kategoris->take(1) as $kat)
                            <span class="tag-badge">{{ $kat->nama_kategori }}</span>
                        @endforeach

                        <h5 class="book-title" title="{{ $buku->judul }}">{{ $buku->judul }}</h5>
                        <div class="book-author">
                            <i class="bi bi-person"></i> <span>{{ $buku->penulis }}</span>
                        </div>

                        <div class="mt-4">
                            <a href="#" onclick="askToLogin(event)" class="btn btn-detail">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5 text-muted">
                    <small>Belum ada buku terbaru saat ini.</small>
                </div>
                @endforelse
            </div>
        </div>

        <div class="mt-5 mb-5">
            <div class="section-header border-0">
                <h4 class="section-title">Tentang Kami</h4>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="info-box">
                        <div class="icon-circle">
                            <i class="bi bi-building"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Profil</h5>
                        <p class="text-secondary small mb-0 lh-base">
                            Pusat literasi sekolah yang menyediakan koleksi buku berkualitas untuk menunjang pembelajaran.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box">
                        <div class="icon-circle">
                            <i class="bi bi-clock"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Layanan</h5>
                        <p class="text-secondary small mb-0 lh-base">
                            Buka Senin - Jumat (08.00 - 15.00 WIB). Kembalikan buku tepat waktu untuk kenyamanan bersama.
                        </p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-box">
                        <div class="icon-circle">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h5 class="fw-bold text-dark mb-2">Visi</h5>
                        <p class="text-secondary small mb-0 lh-base">
                            Menjadi pusat sumber belajar yang inspiratif, inovatif, dan berbasis teknologi digital.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <div class="desc-box">
            <div class="d-flex align-items-center mb-3">
                <i class="bi bi-info-circle-fill text-primary fs-4 me-2" style="color: var(--accent-indigo) !important;"></i>
                <h5 class="fw-bold mb-0 text-dark">Tentang Perpuskita</h5>
            </div>
            <p class="desc-text mb-0">
                Perpuskita adalah platform digital yang menyediakan akses ke berbagai koleksi buku dan materi bacaan lainnya secara online. Dengan tujuan untuk mempromosikan budaya membaca dan mempermudah akses ke literatur berkualitas, Perpuskita menawarkan berbagai genre buku, mulai dari fiksi, non-fiksi, hingga literatur akademis. Pengguna dapat membaca buku langsung dari perangkat mereka tanpa perlu mengunjungi perpustakaan fisik. Dengan fitur pencarian yang canggih, rekomendasi buku yang dipersonalisasi, dan kemampuan untuk menyimpan buku favorit, Perpuskita menjadi solusi ideal bagi para pecinta buku di era digital ini. Melalui platform ini, diharapkan literasi dan minat baca masyarakat dapat terus meningkat.
            </p>
        </div>

        {{-- FOOTER SECTION --}}
        <footer class="footer-section rounded-4 p-4 p-md-5 mt-5">
            <div class="row g-4">
                {{-- Brand & Deskripsi --}}
                <div class="col-lg-5 pe-lg-5">
                    <h4 class="footer-brand">Perpus<span style="color: var(--accent-indigo);">Kita</span></h4>
                    <p class="footer-text text-justify">
                        Platform perpustakaan digital interaktif yang didedikasikan untuk memajukan literasi dan memudahkan civitas akademika dalam mengeksplorasi ilmu pengetahuan kapan saja dan di mana saja.
                    </p>
                    <div class="d-flex gap-3 mt-4">
                        <a href="#" class="text-light opacity-75 fs-5 hover-opacity-100 transition"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-light opacity-75 fs-5 hover-opacity-100 transition"><i class="bi bi-twitter"></i></a>
                        <a href="https://www.instagram.com/andh1ka_07?igsh=bDMyNXZ1dzhkbXA0" target="_blank" class="text-light opacity-75 fs-5 hover-opacity-100 transition"><i class="bi bi-instagram"></i></a>
                    </div>
                </div>

                {{-- Link Tautan (Diarahkan agar login/register dulu) --}}
                <div class="col-lg-3 col-md-6 mt-5 mt-lg-0">
                    <h5 class="footer-title">Tautan Cepat</h5>
                    <ul class="list-unstyled mb-0">
                        <li><a href="#" onclick="askToLogin(event)" class="footer-link"><i class="bi bi-chevron-right me-1 small" style="color: var(--accent-indigo);"></i> Dashboard Utama</a></li>
                        <li><a href="#" onclick="askToLogin(event)" class="footer-link"><i class="bi bi-chevron-right me-1 small" style="color: var(--accent-indigo);"></i> Jelajah Katalog Buku</a></li>
                        <li><a href="#" onclick="askToLogin(event)" class="footer-link"><i class="bi bi-chevron-right me-1 small" style="color: var(--accent-indigo);"></i> Koleksi Favorit</a></li>
                        <li><a href="#" onclick="askToLogin(event)" class="footer-link"><i class="bi bi-chevron-right me-1 small" style="color: var(--accent-indigo);"></i> Riwayat Peminjaman</a></li>
                    </ul>
                </div>

                {{-- Kontak --}}
                <div class="col-lg-4 col-md-6 mt-5 mt-lg-0">
                    <h5 class="footer-title">Hubungi Kami</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex align-items-start mb-3">
                            <i class="bi bi-geo-alt-fill fs-5 me-3" style="color: var(--accent-indigo);"></i>
                            <span class="footer-text mb-0">Jl. Literasi Bangsa No. 123, Kompleks Pendidikan, Jakarta</span>
                        </li>
                        <li class="d-flex align-items-center mb-3">
                            <i class="bi bi-envelope-fill fs-5 me-3" style="color: var(--accent-indigo);"></i>
                            <span class="footer-text mb-0">support@perpuskita.sch.id</span>
                        </li>
                        <li class="d-flex align-items-center">
                            <i class="bi bi-telephone-fill fs-5 me-3" style="color: var(--accent-indigo);"></i>
                            <span class="footer-text mb-0">+62 811 2233 4455</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                &copy; {{ date('Y') }} <strong>Perpuskita</strong>. Hak Cipta Dilindungi Undang-Undang. 
            </div>
        </footer>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        // Fungsi Pop-up Login jika tamu ingin melihat detail/meminjam
        function askToLogin(event) {
            event.preventDefault();
            Swal.fire({
                title: 'Akses Dibatasi',
                text: "Silakan Login atau Daftar terlebih dahulu untuk melihat detail atau meminjam buku.",
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#1A202C',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Login Sekarang',
                cancelButtonText: 'Nanti Saja',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('login') }}";
                }
            });
        }
    </script>
</body>
</html>
