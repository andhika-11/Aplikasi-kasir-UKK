@extends('layouts.anggota')

@section('title', 'Buku Favorit Saya')

@push('styles')
<style>
    /* --- VARIABLES (Sama dengan Dashboard) --- */
    :root {
        --primary: #1A202C;
        --accent: #667EEA;
        --bg-body: #F7FAFC;
        --border: #E2E8F0;
        --white: #ffffff;
    }

    /* --- CARD BUKU --- */
    .book-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        display: flex; flex-direction: column;
        overflow: hidden;
        transition: all 0.2s ease;
        position: relative;
    }
    .book-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.05);
        border-color: var(--accent);
    }

    .book-cover-wrapper {
        height: 350px;
        background-color: #f1f5f9;
        position: relative;
        overflow: hidden;
        display: flex; align-items: center; justify-content: center;
        border-bottom: 1px solid var(--border);
    }
    .book-img {
        width: 100%; height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }
    .book-card:hover .book-img { transform: scale(1.05); }

    .tag-badge {
        font-size: 0.7rem; padding: 4px 10px; border-radius: 4px; font-weight: 600;
        background-color: #F7FAFC; color: var(--primary);
        border: 1px solid var(--border); display: inline-block;
        margin-bottom: 0.5rem; text-transform: uppercase; letter-spacing: 0.5px;
    }

    .book-body { padding: 1.2rem; display: flex; flex-direction: column; height: 100%; }

    .book-title {
        font-size: 1rem; font-weight: 700; color: var(--primary); margin-bottom: 0.3rem;
        line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
        height: 2.8rem;
    }

    .book-author {
        font-size: 0.85rem; color: #718096; margin-bottom: 1rem;
        display: flex; align-items: center; gap: 5px;
    }

    /* --- TOMBOL --- */
    .action-box {
        margin-top: auto;
        display: flex; align-items: center; gap: 8px;
        padding-top: 1rem; border-top: 1px solid var(--border);
    }
    .btn-detail-card {
        flex-grow: 1;
        background: transparent;
        border: 1px solid var(--primary);
        color: var(--primary); font-weight: 600; padding: 8px; font-size: 0.85rem;
        border-radius: 6px; transition: all 0.2s; text-align: center; text-decoration: none;
    }
    .btn-detail-card:hover { background: var(--primary); color: white; }

    .btn-remove-fav {
        width: 38px; height: 38px;
        display: flex; align-items: center; justify-content: center;
        border: 1px solid #fee2e2; border-radius: 6px;
        background: #fff1f2; color: #dc2626; transition: 0.2s;
    }
    .btn-remove-fav:hover { background: #dc2626; border-color: #dc2626; color: white; }

    /* --- PAGE HEADER --- */
    .page-header {
        display: flex; justify-content: space-between; align-items: center;
        margin-bottom: 2rem; border-bottom: 1px solid var(--border);
        padding-bottom: 1rem;
    }
</style>
@endpush

@section('content')

<div class="py-4">

    {{-- HEADER HALAMAN --}}
    <div class="page-header">
        <div>
            <h4 class="fw-bold text-dark mb-1">Buku Favorit Saya</h4>
            <p class="text-secondary small mb-0">Daftar buku yang telah Anda simpan.</p>
        </div>
    </div>
    {{-- ALERT NOTIFIKASI --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- GRID BUKU FAVORIT --}}
    <div class="row g-4">
        @forelse($favorits as $fav)
            {{-- Ambil data buku dari relasi --}}
            @php $bk = $fav->buku; @endphp

            <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                <div class="book-card">

                    {{-- Cover Buku --}}
                    <div class="book-cover-wrapper">
                        @if($bk->cover)
                            <img src="{{ asset('storage/' . str_replace('public/', '', $bk->cover)) }}" class="book-img" alt="{{ $bk->judul }}">
                        @else
                            <div class="text-center text-muted">
                                <i class="bi bi-book fs-1 opacity-25"></i>
                                <span class="d-block small mt-2">No Cover</span>
                            </div>
                        @endif
                    </div>

                    <div class="book-body">
                        {{-- Kategori (Ambil 1 saja) --}}
                        <div>
                            @foreach($bk->kategoris->take(1) as $kat)
                                <span class="tag-badge">{{ $kat->nama_kategori }}</span>
                            @endforeach
                        </div>

                        <h5 class="book-title" title="{{ $bk->judul }}">{{ $bk->judul }}</h5>

                        <div class="book-author">
                            <i class="bi bi-person"></i> <span>{{ $bk->penulis }}</span>
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="action-box">
                            {{-- Link ke Halaman Katalog dengan pencarian judul --}}
                            <a href="{{ route('member.buku', ['search' => $bk->judul]) }}" class="btn-detail-card">
                                Lihat Detail
                            </a>

                            {{-- Tombol Hapus Favorit --}}
                            <form action="{{ route('member.favorit.toggle', $bk->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-remove-fav"
                                        title="Hapus dari Favorit"
                                        onclick="return confirm('Hapus buku ini dari favorit?')">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        @empty
            {{-- TAMPILAN JIKA KOSONG --}}
            <div class="col-12">
                <div class="text-center py-5">
                    <div class="mb-3 text-muted opacity-25">
                        <i class="bi bi-heart-break" style="font-size: 4rem;"></i>
                    </div>
                    <h5 class="fw-bold text-secondary">Belum ada buku favorit</h5>
                    <p class="text-muted small mb-4">Jelajahi koleksi kami dan tandai buku yang Anda sukai agar mudah ditemukan.</p>
                    <a href="{{ route('member.buku') }}" class="btn btn-outline-primary px-4 rounded-pill">
                        Jelajahi Pustaka
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>

@endsection
