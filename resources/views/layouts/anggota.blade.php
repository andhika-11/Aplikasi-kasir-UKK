<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Wijaya Kusuma')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* --- TEMA UTAMA --- */
        :root {
            --primary-gradient: linear-gradient(135deg, #8B5CF6 0%, #6D28D9 100%); /* Ungu Modern */
            --primary-color: #6D28D9;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #F3F4F6; /* Abu-abu terang sama dengan dashboard */
        }

        /* --- NAVBAR STYLE (Disesuaikan dengan Dashboard) --- */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.95); /* Putih Transparan */
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 0.8rem 0;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: var(--primary-color) !important; /* Ungu */
            display: flex; align-items: center; gap: 10px;
        }

        .nav-link {
            color: #64748B !important; /* Abu-abu */
            font-weight: 500;
            margin-right: 15px;
            transition: all 0.3s;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--primary-color) !important; /* Ungu saat aktif/hover */
            transform: translateY(-1px);
            font-weight: 600;
        }

        /* Profile Image Style */
        .profile-img {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #E5E7EB; /* Border abu tipis */
        }

        /* Dropdown Menu */
        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
        }
    </style>

    @stack('styles')
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="{{ route('member.dashboard') }}">
                Perpus<span class="text-dark">Kita</span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">

                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('member.dashboard') ? 'active' : '' }}"
                           href="{{ route('member.dashboard') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('member.buku') ? 'active' : '' }}"
                           href="{{ route('member.buku') }}">Koleksi Buku</a>
                    </li>
                    {{-- MENU FAVORIT (BARU) --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('member.favorit.index') ? 'active' : '' }}"
                           href="{{ route('member.favorit.index') }}">Favorit</a>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            @if(Auth::guard('anggota')->user()->foto)
                                <img src="{{ asset('storage/' . str_replace('public/', '', Auth::guard('anggota')->user()->foto)) }}" class="profile-img me-2">
                            @else
                                <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2 fw-bold profile-img" style="font-size: 0.8rem;">
                                    {{ substr(Auth::guard('anggota')->user()->nama_anggota, 0, 1) }}
                                </div>
                            @endif
                            <span class="d-none d-lg-block">{{ explode(' ', Auth::guard('anggota')->user()->nama_anggota)[0] }}</span>
                        </a>

                        <ul class="dropdown-menu dropdown-menu-end mt-2 p-0 overflow-hidden">
                            <li class="px-4 py-3 text-center bg-light border-bottom">
                                <div class="fw-bold text-dark text-truncate" style="max-width: 150px; margin: 0 auto;">
                                    {{ Auth::guard('anggota')->user()->nama_anggota }}
                                </div>
                                <small class="text-muted d-block mt-1">{{ Auth::guard('anggota')->user()->nis }}</small>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill mt-2 px-3">Kelas {{ Auth::guard('anggota')->user()->kelas }}</span>
                            </li>

                            <div class="p-2">
                                <li>
                                    <a class="dropdown-item py-2 rounded-3" href="{{ route('member.profil') }}">
                                        <i class="bi bi-person-gear me-2 text-primary"></i> Edit Profil
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2 rounded-3" href="{{ route('member.riwayat') }}">
                                        <i class="bi bi-clock-history me-2 text-success"></i> Riwayat Pinjam
                                    </a>
                                </li>
                                {{-- MENU FAVORIT DI DROPDOWN (BARU) --}}
                                <li>
                                    <a class="dropdown-item py-2 rounded-3" href="{{ route('member.favorit.index') }}">
                                        <i class="bi bi-heart-fill me-2 text-danger"></i> Buku Favorit
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-2"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger py-2 rounded-3 fw-semibold">
                                            <i class="bi bi-box-arrow-right me-2"></i> Keluar Aplikasi
                                        </button>
                                    </form>
                                </li>
                            </div>
                        </ul>
                    </li>
                </ul>

            </div>
        </div>
    </nav>

    <div class="container mb-5">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>
</html>
