<style>
    /* --- PALET STRICTLY MINIMALIST (SIDEBAR) --- */
    :root {
        --sidebar-bg: #1A202C;       /* Deep Navy */
        --sidebar-text: #CBD5E0;     /* Light Gray (Text) */
        --accent-indigo: #667EEA;    /* Soft Indigo (Active/Focus) */
        --danger-soft: #FC8181;      /* Soft Red (Logout) */
    }

    /* 1. Container Utama Sidebar */
    #sidebar-wrapper {
        min-width: 260px;
        max-width: 260px;
        background: var(--sidebar-bg); /* Solid Deep Navy */
        color: white;
        transition: margin 0.25s ease-out;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        border-right: 1px solid rgba(255, 255, 255, 0.05); /* Separator sangat halus */
    }

    /* 2. Profil Admin */
    .sidebar-profile {
        padding: 2rem 1.5rem;
        text-align: center;
        background-color: rgba(255, 255, 255, 0.02); /* Sangat transparan */
        border-bottom: 1px solid rgba(255, 255, 255, 0.05);
    }

    .avatar-circle {
        width: 70px;
        height: 70px;
        background-color: rgba(255, 255, 255, 0.1);
        border-radius: 50%;
        margin: 0 auto 0.8rem;
        display: flex;
        justify-content: center;
        align-items: center;
        font-size: 2rem;
        color: white;
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    /* 3. Link Menu Utama */
    .list-group-item {
        background-color: transparent;
        color: var(--sidebar-text); /* Teks abu muda */
        border: none;
        padding: 12px 25px;
        font-weight: 500;
        font-size: 0.95rem;
        transition: all 0.2s;
        display: flex;
        justify-content: space-between;
        align-items: center;
        text-decoration: none;
        cursor: pointer;
    }

    /* Efek Hover */
    .list-group-item:hover {
        background-color: rgba(255, 255, 255, 0.05);
        color: white;
    }

    /* Status Aktif (Menu yang sedang dibuka) */
    .list-group-item.active {
        background-color: rgba(102, 126, 234, 0.15); /* Tint Indigo Transparan */
        color: var(--accent-indigo); /* Teks menjadi Ungu Muda */
        font-weight: 600;
        border-left: 3px solid var(--accent-indigo); /* Garis Ungu di kiri */
    }

    /* 4. Submenu (Dropdown) */
    .submenu-link {
        padding-left: 3.5rem;
        font-size: 0.9rem;
        background-color: rgba(0, 0, 0, 0.2); /* Background lebih gelap */
        color: #718096 !important; /* Teks lebih gelap */
        transition: all 0.2s;
    }

    .submenu-link:hover {
        color: white !important;
        background-color: rgba(0, 0, 0, 0.3);
    }

    /* Highlight submenu yang aktif */
    .list-group-item.submenu-link.fw-bold {
        color: var(--accent-indigo) !important;
    }

    /* Animasi Panah Dropdown */
    .list-group-item i.bi-chevron-down {
        font-size: 0.75rem;
        transition: transform 0.3s ease;
    }
    .list-group-item.collapsed .bi-chevron-down { transform: rotate(0deg); }
    .list-group-item:not(.collapsed) .bi-chevron-down { transform: rotate(180deg); }

    /* 5. Tombol Logout (Minimalist Danger) */
    .logout-container {
        margin-top: auto;
        padding: 1.5rem;
    }

    .btn-logout {
        width: 100%;
        background-color: transparent;
        color: var(--danger-soft);
        border: 1px solid var(--danger-soft);
        padding: 10px;
        border-radius: 6px;
        transition: all 0.2s;
        text-align: left;
        display: flex;
        gap: 10px;
        align-items: center;
        font-size: 0.9rem;
    }

    .btn-logout:hover {
        background-color: var(--danger-soft);
        color: white;
        border-color: var(--danger-soft);
    }

    /* 6. Responsif Mobile */
    @media (max-width: 768px) {
        #sidebar-wrapper { margin-left: -260px; }
        #wrapper.toggled #sidebar-wrapper { margin-left: 0; }
    }
</style>

<div id="sidebar-wrapper">
    <div class="sidebar-profile">
        <div class="avatar-circle">
            <i class="bi bi-person-fill"></i>
        </div>
        <h5 class="fw-medium mb-0" style="font-size: 1rem;">{{ Auth::guard('admin')->user()->nama_lengkap ?? 'Admin' }}</h5>
        <small style="color: #A0AEC0;">Administrator</small>
    </div>

    <div class="list-group list-group-flush my-3">
        {{-- 1. DASHBOARD --}}
        <a href="{{ route('admin.dashboard') }}" class="list-group-item {{ Request::routeIs('admin.dashboard') ? 'active' : '' }}">
            <div><i class="bi bi-speedometer2 me-2"></i> Dashboard</div>
        </a>

        {{-- 2. KATEGORI (MENU BARU) --}}
        {{-- Menggunakan icon tags-fill untuk representasi kategori --}}
        <a href="{{ route('admin.kategori.index') }}" class="list-group-item {{ Request::routeIs('admin.kategori.*') ? 'active' : '' }}">
            <div><i class="bi bi-tags-fill me-2"></i> Kategori</div>
        </a>

        {{-- 3. DATA BUKU --}}
        @php $isBukuActive = Request::is('admin/buku*'); @endphp
        <a class="list-group-item {{ $isBukuActive ? 'active' : 'collapsed' }}" data-bs-toggle="collapse" href="#submenuBuku" role="button" aria-expanded="{{ $isBukuActive ? 'true' : 'false' }}">
            <div><i class="bi bi-book-half me-2"></i> Data Buku</div>
            <i class="bi bi-chevron-down"></i>
        </a>
        <div class="collapse {{ $isBukuActive ? 'show' : '' }}" id="submenuBuku">
            <a href="{{ route('admin.buku.index') }}" class="list-group-item submenu-link {{ Request::routeIs('admin.buku.index') ? 'fw-bold' : '' }}">Daftar Buku</a>
            <a href="#" class="list-group-item submenu-link" data-bs-toggle="modal" data-bs-target="#modalTambahBuku">Tambah Buku Baru</a>
        </div>

        {{-- 4. ANGGOTA --}}
        @php $isAnggotaActive = Request::is('admin/anggota*'); @endphp
        <a class="list-group-item {{ $isAnggotaActive ? 'active' : 'collapsed' }}" data-bs-toggle="collapse" href="#submenuAnggota" role="button" aria-expanded="{{ $isAnggotaActive ? 'true' : 'false' }}">
            <div><i class="bi bi-people-fill me-2"></i> Anggota</div>
            <i class="bi bi-chevron-down"></i>
        </a>
        <div class="collapse {{ $isAnggotaActive ? 'show' : '' }}" id="submenuAnggota">
            <a href="{{ route('admin.anggota.index') }}" class="list-group-item submenu-link {{ Request::routeIs('admin.anggota.index') ? 'fw-bold' : '' }}">Daftar Anggota</a>
        </div>

        {{-- 5. TRANSAKSI --}}
        @php
            $isTransaksiActive = Request::is('admin/peminjaman*') || Request::is('admin/pengembalian*');
        @endphp
        <a class="list-group-item {{ $isTransaksiActive ? 'active' : 'collapsed' }}" data-bs-toggle="collapse" href="#submenuTransaksi" role="button" aria-expanded="{{ $isTransaksiActive ? 'true' : 'false' }}">
            <div><i class="bi bi-arrow-left-right me-2"></i> Transaksi</div>
            <i class="bi bi-chevron-down"></i>
        </a>
        <div class="collapse {{ $isTransaksiActive ? 'show' : '' }}" id="submenuTransaksi">
            <a href="{{ route('admin.peminjaman.index') }}"
               class="list-group-item submenu-link {{ Request::routeIs('admin.peminjaman.index') || Request::routeIs('admin.peminjaman.create') || Request::routeIs('admin.peminjaman.edit') ? 'fw-bold' : '' }}">
                Peminjaman
            </a>
            <a href="{{ route('admin.peminjaman.pengembalian') }}"
               class="list-group-item submenu-link {{ Request::routeIs('admin.peminjaman.pengembalian') ? 'fw-bold' : '' }}">
                Pengembalian
            </a>
        </div>
    </div>

    <div class="logout-container">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn-logout" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                <i class="bi bi-box-arrow-right"></i> Log out
            </button>
        </form>
    </div>
</div>
