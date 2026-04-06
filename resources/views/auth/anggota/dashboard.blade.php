@extends('layouts.anggota')

@section('title', 'Dashboard Anggota')

@push('styles')
<style>
    /* --- STYLE KHUSUS DASHBOARD --- */

    /* Hero Banner */
    .hero-section {
        background-color: var(--primary-navy, #1A202C);
        border-radius: 20px;
        padding: 4rem 3rem;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 3rem;
    }
    .hero-circle {
        position: absolute;
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 50%;
    }
    .c-1 { width: 400px; height: 400px; top: -100px; right: -100px; }
    .c-2 { width: 250px; height: 250px; bottom: -50px; right: 20%; border-color: rgba(102, 126, 234, 0.2); }

    .hero-title { font-weight: 700; font-size: 2.5rem; margin-bottom: 0.5rem; letter-spacing: -1px; }
    .hero-subtitle { font-weight: 300; font-size: 1rem; opacity: 0.8; max-width: 600px; color: #CBD5E0; }

    .user-badge {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255,255,255,0.2);
        border-radius: 6px;
        padding: 8px 16px;
        display: inline-flex; align-items: center; gap: 10px;
        margin-top: 1.5rem; font-weight: 400; font-size: 0.9rem;
    }

    /* Card Buku Dashboard */
    .book-card {
        background: #FFFFFF;
        border: 1px solid #E2E8F0;
        border-radius: 12px;
        padding: 1.2rem;
        height: 100%;
        transition: all 0.2s ease;
        position: relative;
        display: flex; flex-direction: column;
        overflow: hidden;
    }
    .book-card:hover {
        border-color: #667EEA;
        transform: translateY(-3px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    /* --- STYLE RANKING RIBBON --- */
    .rank-ribbon {
        position: absolute;
        top: 0;
        left: 0;
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 1rem;
        color: white;
        z-index: 10;
        border-radius: 12px 0 12px 0;
        box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
    }
    .rank-1 { background: linear-gradient(135deg, #FFD700, #FDB931); text-shadow: 1px 1px 2px rgba(0,0,0,0.1); } /* Emas */
    .rank-2 { background: linear-gradient(135deg, #E0E0E0, #BDBDBD); text-shadow: 1px 1px 2px rgba(0,0,0,0.1); } /* Perak */
    .rank-3 { background: linear-gradient(135deg, #CD7F32, #A0522D); text-shadow: 1px 1px 2px rgba(0,0,0,0.1); } /* Perunggu */
    .rank-other { background: #1A202C; font-size: 0.9rem; } /* Hitam Biasa */

    .book-cover-wrapper {
        height: 332px;
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 1rem;
        position: relative;
        background: #F7FAFC;
        border: 1px solid #E2E8F0;
    }
    .book-cover { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s; }

    .tag-badge {
        font-size: 0.7rem; padding: 4px 10px; border-radius: 4px; font-weight: 600;
        margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.5px;
    }

    .book-title {
        font-weight: 700; font-size: 1rem; color: #1A202C;
        margin-bottom: 0.2rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .book-author {
        color: #718096; font-size: 0.85rem; display: flex; align-items: center; gap: 5px; margin-bottom: 1rem;
    }

    /* Action Buttons */
    .action-box {
        margin-top: auto;
        display: flex; align-items: center; gap: 8px;
    }
    .btn-detail {
        flex-grow: 1;
        border: 1px solid #1A202C; color: #1A202C;
        border-radius: 6px; padding: 8px 0; font-weight: 500; font-size: 0.85rem;
        transition: all 0.2s; background: transparent; text-align: center; text-decoration: none;
    }
    .btn-detail:hover { background: #1A202C; color: white; }

    .btn-fav {
        width: 38px; height: 38px;
        display: flex; align-items: center; justify-content: center;
        border: 1px solid #E2E8F0; border-radius: 6px;
        background: white; color: #94a3b8; transition: 0.2s; cursor: pointer;
    }
    .btn-fav:hover { background: #fee2e2; border-color: #fca5a5; color: #ef4444; }
    .btn-fav.active { background: white; border-color: #ef4444; color: #ef4444; }

    /* Section & Info Box */
    .section-header {
        display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;
        border-bottom: 1px solid #E2E8F0; padding-bottom: 1rem;
    }
    .section-title { font-weight: 700; font-size: 1.25rem; color: #1A202C; margin: 0; }

    .info-box {
        background: #FFFFFF; border-radius: 12px; padding: 2rem; height: 100%;
        border: 1px solid #E2E8F0; transition: 0.2s;
    }
    .info-box:hover { border-color: #667EEA; transform: translateY(-3px); box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); }
    .icon-circle {
        width: 50px; height: 50px; border-radius: 12px; display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem; margin-bottom: 1rem; background: #F7FAFC;
        color: #1A202C; border: 1px solid #E2E8F0;
    }

    /* Modal Styles */
    .modal-content { border: none; border-radius: 16px; overflow: hidden; }
    .modal-header { background: #fff; border-bottom: 1px solid #f1f5f9; padding: 1.5rem; }
    .modal-body { padding: 2rem; }
    .modal-cover-wrapper { border-radius: 12px; overflow: hidden; box-shadow: 0 10px 20px -5px rgba(0,0,0,0.1); background: #f8fafc; }
    .modal-cover { width: 100%; height: auto; display: block; }
    .tag-pill { background: #f1f5f9; color: #475569; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: inline-block; margin-right: 5px; }
    .detail-label { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.5px; margin-bottom: 0.25rem; display: block; }
    .modal-actions { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; margin-top: 1.5rem; display: flex; align-items: center; justify-content: space-between; }
    .btn-pinjam-modal { background: #667EEA; border: none; color: #fff; padding: 10px 24px; border-radius: 8px; font-weight: 600; transition: 0.2s; }
    .btn-pinjam-modal:hover { background: #5a67d8; transform: translateY(-2px); }

    /* --- FOOTER STYLES --- */
    .footer-section {
        background-color: #1A202C;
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
        color: #667EEA;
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
@endpush

@section('content')

<div class="py-4">

    {{-- HERO SECTION --}}
    <div class="hero-section">
        <div class="hero-circle c-1"></div>
        <div class="hero-circle c-2"></div>
        <div class="row align-items-center position-relative z-1">
            <div class="col-lg-7">
                <h1 class="hero-title">Halo, {{ explode(' ', Auth::guard('anggota')->user()->nama_anggota)[0] }}.</h1>
                <p class="hero-subtitle">Welcome to Perpuskita. Akses pengetahuan tanpa batas menuju ilmu yang tak terbatas.</p>
                <div class="user-badge">
                    <i class="bi bi-person-badge"></i>
                    <span>Kelas {{ Auth::guard('anggota')->user()->kelas }}</span>
                    <span class="mx-2" style="opacity: 0.3">|</span>
                    <span>{{ Auth::guard('anggota')->user()->nis }}</span>
                </div>
            </div>
            <div class="col-lg-5 d-none d-lg-flex justify-content-center">
                <i class="bi bi-book" style="font-size: 8rem; opacity: 0.1;"></i>
            </div>
        </div>
    </div>

    {{-- BAGIAN 1: BUKU POPULER (YANG SERING DIPINJAM) --}}
    @if($buku_terlaris->isNotEmpty() && $buku_terlaris->first()->peminjaman_count > 0)
    <div class="mt-5">
        <div class="section-header">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-trophy-fill text-warning fs-4"></i>
                <h4 class="section-title">Terpopuler & Sering Dipinjam</h4>
            </div>
        </div>
        <div class="row g-4">
            @foreach($buku_terlaris as $index => $buku)
                @if($buku->peminjaman_count > 0)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                    <div class="book-card position-relative">

                        {{-- LOGIKA BADGE RANKING --}}
                        @php
                            $rankClass = 'rank-other';
                            if($index == 0) $rankClass = 'rank-1';
                            elseif($index == 1) $rankClass = 'rank-2';
                            elseif($index == 2) $rankClass = 'rank-3';
                        @endphp
                        <div class="rank-ribbon {{ $rankClass }}">
                            #{{ $index + 1 }}
                        </div>

                        <div class="book-cover-wrapper">
                            @if($buku->cover)
                                <img src="{{ asset('storage/' . $buku->cover) }}" class="book-cover" alt="{{ $buku->judul }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted bg-light">
                                    <i class="bi bi-image fs-1 opacity-25"></i>
                                </div>
                            @endif
                        </div>

                        @foreach($buku->kategoris->take(1) as $kat)
                            <span class="tag-badge">{{ $kat->nama_kategori }}</span>
                        @endforeach

                        <h5 class="book-title" title="{{ $buku->judul }}">{{ $buku->judul }}</h5>
                        <div class="book-author"><i class="bi bi-person"></i> <span>{{ $buku->penulis }}</span></div>

                        <div class="d-flex align-items-center gap-2 mb-3 text-secondary small bg-light p-2 rounded">
                            <i class="bi bi-fire text-danger"></i>
                            <span>Dipinjam: <span class="fw-bold text-dark">{{ $buku->peminjaman_count ?? 0 }} kali</span></span>
                        </div>

                        <div class="action-box">
                            <button class="btn-detail" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $buku->id }}">Lihat Detail</button>

                            @php $isFavorit = \App\Models\Favorit::where('anggota_id', Auth::guard('anggota')->user()->id)->where('buku_id', $buku->id)->exists(); @endphp
                            <form action="#" method="POST"> @csrf
                                <button type="submit" class="btn-fav {{ $isFavorit ? 'active' : '' }}" title="Simpan ke Favorit">
                                    <i class="bi {{ $isFavorit ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            @endforeach
        </div>
    </div>
    @endif

    {{-- BAGIAN 2: KOLEKSI TERBARU --}}
    <div class="mt-5">
        <div class="section-header">
            <h4 class="section-title">Koleksi Terbaru</h4>
            <a href="#" class="btn btn-link text-dark text-decoration-none fw-bold small">Lihat Semua <i class="bi bi-arrow-right"></i></a> </div>

        <div class="row g-4">
            @forelse($buku_terbaru as $buku)
            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="book-card">
                    <div class="position-absolute top-0 start-0 m-3 z-2">
                        <span class="badge {{ $buku->stok > 0 ? 'bg-white text-dark border' : 'bg-dark text-white' }} shadow-sm px-2 fw-normal">
                            {{ $buku->stok > 0 ? 'Ada Stok' : 'Habis' }}
                        </span>
                    </div>

                    <div class="book-cover-wrapper">
                        @if($buku->cover)
                            <img src="{{ asset('storage/' . $buku->cover) }}" class="book-cover" alt="{{ $buku->judul }}">
                        @else
                            <div class="w-100 h-100 d-flex align-items-center justify-content-center text-muted"><i class="bi bi-image fs-1 opacity-25"></i></div>
                        @endif
                    </div>

                    @foreach($buku->kategoris->take(1) as $kat)
                        <span class="tag-badge">{{ $kat->nama_kategori }}</span>
                    @endforeach

                    <h5 class="book-title" title="{{ $buku->judul }}">{{ $buku->judul }}</h5>
                    <div class="book-author"><i class="bi bi-person"></i> <span>{{ $buku->penulis }}</span></div>

                    <div class="action-box">
                        <button class="btn-detail" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $buku->id }}">Lihat Detail</button>

                        @php $isFavorit = \App\Models\Favorit::where('anggota_id', Auth::guard('anggota')->user()->id)->where('buku_id', $buku->id)->exists(); @endphp
                        <form action="#" method="POST"> @csrf
                            <button type="submit" class="btn-fav {{ $isFavorit ? 'active' : '' }}">
                                <i class="bi {{ $isFavorit ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- MODAL DETAIL --}}
            <div class="modal fade" id="modalDetail{{ $buku->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title fw-bold text-dark">Detail Pustaka</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="col-md-5 mb-4 mb-md-0">
                                    <div class="modal-cover-wrapper">
                                        @if($buku->cover)
                                            <img src="{{ asset('storage/' . $buku->cover) }}" class="modal-cover" alt="{{ $buku->judul }}">
                                        @else
                                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 350px;"><i class="bi bi-image fs-1 text-muted opacity-25"></i></div>
                                        @endif
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <h2 class="fw-bold text-dark mb-2">{{ $buku->judul }}</h2>
                                    <div class="d-flex flex-wrap align-items-center text-secondary mb-4 gap-4 small">
                                        <span><i class="bi bi-person me-2"></i> {{ $buku->penulis }}</span>
                                        <span><i class="bi bi-building me-2"></i> {{ $buku->penerbit }}</span>
                                        <span><i class="bi bi-calendar me-2"></i> {{ $buku->tahun }}</span>
                                    </div>
                                    <div class="mb-4">
                                        @foreach($buku->kategoris as $kat) <span class="tag-pill">{{ $kat->nama_kategori }}</span> @endforeach
                                    </div>
                                    <div class="mb-4">
                                        <span class="detail-label">deskripsi</span>
                                        <p class="text-secondary" style="line-height: 1.7; font-size: 0.95rem; text-align: justify;">{{ $buku->deskripsi ?? 'Tidak ada deskripsi.' }}</p>
                                    </div>
                                    <div class="modal-actions">
                                        <div>
                                            <span class="detail-label mb-1">Sisa Stok</span>
                                            <div class="h4 fw-bold text-success mb-0">{{ $buku->stok }} Buku</div>
                                        </div>
                                        @if($buku->stok > 0)
                                            <button class="btn-pinjam-modal" data-bs-toggle="modal" data-bs-target="#modalPinjam"
                                                    data-id="{{ $buku->id }}" data-judul="{{ $buku->judul }}" data-penulis="{{ $buku->penulis }}"
                                                    onclick="isiModalPinjam(this)">Ajukan Pinjam</button>
                                        @else
                                            <button class="btn btn-secondary" disabled>Stok Habis</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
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

    {{-- INFO SECTIONS --}}
    <div class="mt-5 mb-5">
        <div class="section-header border-0"><h4 class="section-title">Tentang Kami</h4></div>

        <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex align-items-center mb-3">
                    <div class="icon-circle mb-0 me-3 text-primary bg-primary bg-opacity-10"><i class="bi bi-info-circle-fill"></i></div>
                    <h5 class="fw-bold text-dark mb-0">Mengenal Lebih Dekat Perpuskita</h5>
                </div>
                <p class="text-secondary lh-lg mb-0 text-justify" style="font-size: 0.95rem;">
                    Perpuskita bukan sekadar tempat penyimpanan buku, melainkan ekosistem pembelajaran digital yang dirancang untuk menjembatani rasa ingin tahu Anda dengan ilmu pengetahuan yang tak terbatas. Kami berdedikasi untuk menyediakan akses literasi yang inklusif, cepat, dan mudah bagi seluruh anggota civitas akademika. Melalui integrasi teknologi modern, Perpuskita menghadirkan pengalaman mencari buku dan membaca yang interaktif, membantu Anda menemukan referensi terbaik, serta membangun kebiasaan membaca yang produktif di era digital.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="info-box">
                    <div class="icon-circle text-primary bg-primary bg-opacity-10"><i class="bi bi-building"></i></div>
                    <h5 class="fw-bold text-dark mb-3">Profil Kami</h5>
                    <p class="text-secondary small mb-0 lh-base text-justify">
                        Berdiri sebagai pusat literasi utama, kami menyediakan koleksi pustaka komprehensif mulai dari fiksi, non-fiksi, hingga jurnal akademik. Sistem digital kami memastikan setiap anggota dapat melacak, meminjam, dan menyimpan buku favorit mereka dengan satu sentuhan.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box">
                    <div class="icon-circle text-success bg-success bg-opacity-10"><i class="bi bi-clock-history"></i></div>
                    <h5 class="fw-bold text-dark mb-3">Layanan & Operasional</h5>
                    <p class="text-secondary small mb-0 lh-base text-justify">
                        Katalog pustaka digital kami terbuka <strong>24/7</strong> untuk diakses dari mana saja secara bebas. Sedangkan layanan administrasi dan pengambilan/pengembalian fisik buku beroperasi <strong>Senin - Jumat (08.00 - 15.00 WIB)</strong>.
                    </p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="info-box">
                    <div class="icon-circle text-warning bg-warning bg-opacity-10"><i class="bi bi-bullseye"></i></div>
                    <h5 class="fw-bold text-dark mb-3">Visi & Misi</h5>
                    <p class="text-secondary small mb-0 lh-base text-justify">
                        Menjadi pelopor perpustakaan sekolah digital yang inspiratif dan berwawasan luas. Misi kami adalah membangun generasi literat yang kritis, memperluas wawasan keilmuan, dan mewujudkan ruang belajar yang asri untuk masa depan.
                    </p>
                </div>
            </div>
        </div>
    </div>

    {{-- FOOTER SECTION --}}
    <footer class="footer-section rounded-4 p-4 p-md-5 mt-5">
        <div class="row g-4">
            {{-- Brand & Deskripsi --}}
            <div class="col-lg-5 pe-lg-5">
                <h4 class="footer-brand">Perpus<span style="color: #667EEA;">Kita</span></h4>
                <p class="footer-text text-justify">
                    Platform perpustakaan digital interaktif yang didedikasikan untuk memajukan literasi dan memudahkan civitas akademika dalam mengeksplorasi ilmu pengetahuan kapan saja dan di mana saja.
                </p>
                <div class="d-flex gap-3 mt-4">
                    <a href="#" class="text-light opacity-75 fs-5 hover-opacity-100 transition"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-light opacity-75 fs-5 hover-opacity-100 transition"><i class="bi bi-twitter"></i></a>
                    <a href="https://www.instagram.com/andh1ka_07?igsh=bDMyNXZ1dzhkbXA0" target="_blank" class="text-light opacity-75 fs-5 hover-opacity-100 transition"><i class="bi bi-instagram"></i></a>
                </div>
            </div>

            {{-- Link Tautan --}}
            <div class="col-lg-3 col-md-6 mt-5 mt-lg-0">
                <h5 class="footer-title">Tautan Cepat</h5>
                <ul class="list-unstyled mb-0">
                    <li><a href="#" class="footer-link"><i class="bi bi-chevron-right me-1 small text-primary"></i> Dashboard Utama</a></li>
                    <li><a href="#" class="footer-link"><i class="bi bi-chevron-right me-1 small text-primary"></i> Jelajah Katalog Buku</a></li>
                    <li><a href="#" class="footer-link"><i class="bi bi-chevron-right me-1 small text-primary"></i> Koleksi Favorit</a></li>
                    <li><a href="#" class="footer-link"><i class="bi bi-chevron-right me-1 small text-primary"></i> Riwayat Peminjaman</a></li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div class="col-lg-4 col-md-6 mt-5 mt-lg-0">
                <h5 class="footer-title">Hubungi Kami</h5>
                <ul class="list-unstyled mb-0">
                    <li class="d-flex align-items-start mb-3">
                        <i class="bi bi-geo-alt-fill text-primary fs-5 me-3"></i>
                        <span class="footer-text mb-0">Jl. Literasi Bangsa No. 123, Kompleks Pendidikan, Jakarta</span>
                    </li>
                    <li class="d-flex align-items-center mb-3">
                        <i class="bi bi-envelope-fill text-primary fs-5 me-3"></i>
                        <span class="footer-text mb-0">support@perpuskita.sch.id</span>
                    </li>
                    <li class="d-flex align-items-center">
                        <i class="bi bi-telephone-fill text-primary fs-5 me-3"></i>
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

{{-- MODAL PINJAM FORM --}}
<div class="modal fade" id="modalPinjam" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
            <div class="modal-header border-0 pb-0 pt-4 px-4">
                <div><h5 class="modal-title fw-bold text-dark fs-5">Konfirmasi Peminjaman</h5><p class="text-muted small mb-0">Pastikan data peminjaman sudah benar.</p></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="#" method="POST"> @csrf
                <div class="modal-body px-4 pt-3 pb-4">
                    <div class="d-flex align-items-center p-3 mb-4 rounded-4" style="background-color: #f8f9fa;">
                        <div class="me-3 d-flex align-items-center justify-content-center rounded-3" style="width: 55px; height: 55px; background-color: #ede9fe; color: #6D28D9;"><i class="bi bi-book-fill fs-3"></i></div>
                        <div class="overflow-hidden">
                            <small class="text-uppercase fw-bold text-secondary" style="font-size: 0.65rem;">Buku yang Akan Dipinjam</small>
                            <h6 class="fw-bold text-dark mb-0 text-truncate" id="modalJudulBuku">Judul Buku</h6>
                            <span class="small text-muted" id="modalPenulisBuku">Penulis</span>
                        </div>
                    </div>
                    <input type="hidden" name="buku_id" id="modalBukuId">
                    <div class="mb-4">
                        <label class="form-label fw-bold small text-dark mb-2">Durasi Pinjam</label>
                        <div class="input-group">
                            <input type="number" name="durasi" id="inputDurasi" class="form-control no-arrow bg-white border-end-0 ps-3 py-2" min="1" max="30" value="1" oninput="updateInfoKembali()" style="height: 48px; border-radius: 8px 0 0 8px;">
                            <span class="input-group-text bg-white border-start-0 text-secondary fw-medium pe-3" style="border-radius: 0 8px 8px 0;">Hari</span>
                        </div>
                        <div class="mt-2 small px-2 py-1 rounded bg-light border border-0 text-secondary d-flex align-items-center">
                            <i class="bi bi-calendar-event me-2 text-primary"></i> <span>Estimasi Kembali: <strong id="textTanggalKembali" class="text-dark">-</strong></span>
                        </div>
                        <div id="errorDurasi" class="text-danger small mt-2 d-none d-flex align-items-center"><i class="bi bi-exclamation-circle-fill me-2"></i> Maksimal 30 hari.</div>
                    </div>
                    <div class="d-flex p-3 border rounded-3 bg-white align-items-start">
                        <div class="me-3 flex-shrink-0"><input class="form-check-input" type="checkbox" id="agreeCheck" onchange="validateForm()" style="cursor: pointer; width: 1.25em; height: 1.25em; margin-top: 0;"></div>
                        <label class="form-check-label text-secondary lh-sm cursor-pointer" for="agreeCheck" style="font-size: 0.9rem; margin-top: 1px;">Saya berjanji akan merawat buku ini dan mengembalikannya tepat waktu.</label>
                    </div>
                </div>
                <div class="modal-footer border-0 px-4 pb-4 pt-0">
                    <div class="row w-100 g-2">
                        <div class="col-6"><button type="button" class="btn btn-light w-100 py-2 fw-bold text-secondary rounded-3" data-bs-dismiss="modal" style="background-color: #f1f5f9;">Batal</button></div>
                        <div class="col-6"><button type="submit" id="btnSubmitPinjam" class="btn btn-primary w-100 py-2 fw-bold rounded-3" disabled style="background-color: #667EEA; border:none;">Konfirmasi</button></div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
{{-- SweetAlert2 CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- Script SweetAlert Notifikasi (Tengah Layar) --}}
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: "success",
            title: "{{ session('success') }}", // Pesan diambil dinamis dari controller
            showConfirmButton: false,
            timer: 1500
        });
    });
</script>
@endif

{{-- Script Modal Pinjam --}}
<script>
    function isiModalPinjam(btn) {
        document.getElementById('modalBukuId').value = btn.getAttribute('data-id');
        document.getElementById('modalJudulBuku').innerText = btn.getAttribute('data-judul');
        document.getElementById('modalPenulisBuku').innerText = btn.getAttribute('data-penulis');
        document.getElementById('agreeCheck').checked = false;
        let durasiInput = document.getElementById('inputDurasi');
        durasiInput.value = 1;
        updateInfoKembali();
        document.getElementById('btnSubmitPinjam').disabled = true;
    }
    function updateInfoKembali() {
        let durasi = parseInt(document.getElementById('inputDurasi').value);
        let textTgl = document.getElementById('textTanggalKembali');
        let err = document.getElementById('errorDurasi');
        if (isNaN(durasi) || durasi < 1) { textTgl.innerText = "-"; validateForm(); return; }
        if (durasi > 30) { err.classList.remove('d-none'); textTgl.innerText = "Tidak valid"; }
        else { err.classList.add('d-none'); let d = new Date(); d.setDate(d.getDate() + durasi); textTgl.innerText = d.toLocaleDateString('id-ID', {day:'numeric', month:'long', year:'numeric'}); }
        validateForm();
    }
    function validateForm() {
        let d = parseInt(document.getElementById('inputDurasi').value);
        let c = document.getElementById('agreeCheck').checked;
        document.getElementById('btnSubmitPinjam').disabled = !(!isNaN(d) && d >= 1 && d <= 30 && c);
    }
</script>
@endpush
