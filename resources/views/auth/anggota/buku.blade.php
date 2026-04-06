@extends('layouts.anggota')

@section('title', 'Daftar Koleksi Buku')

{{-- STACK 1: STYLES --}}
@push('styles')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        /* --- VARIABLES --- */
        :root {
            --primary: #6D28D9;
            --primary-soft: #ede9fe;
            --secondary: #64748B;
            --border: #e2e8f0;
            --bg-body: #f8fafc;
            --white: #ffffff;
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Poppins', sans-serif;
            color: #1e293b;
        }

        /* --- FORM ELEMENTS --- */
        .no-arrow::-webkit-outer-spin-button,
        .no-arrow::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        .no-arrow {
            -moz-appearance: textfield;
        }

        .search-box {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            margin-bottom: 2rem;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border: 1px solid var(--border);
            padding: 0.6rem 1rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.1);
        }

        /* --- SELECT2 CUSTOM --- */
        .select2-container .select2-selection--multiple {
            border: 1px solid var(--border) !important;
            border-radius: 10px !important;
            min-height: 45px !important;
            display: flex;
            align-items: center;
            background-color: #fff !important;
            padding: 5px;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: var(--primary-soft) !important;
            border: 1px solid var(--primary) !important;
            color: var(--primary) !important;
            border-radius: 20px !important;
            padding: 2px 10px !important;
            font-size: 0.85rem !important;
            margin-top: 0 !important;
        }

        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: var(--primary) !important;
            margin-right: 5px !important;
        }

        .select2-container .select2-selection--single {
            height: 45px !important;
            border: 1px solid var(--border) !important;
            border-radius: 10px !important;
            display: flex;
            align-items: center;
        }

        /* --- CARD BUKU --- */
        .book-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: all 0.3s ease;
            position: relative;
            height: 90%;
        }

        .book-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px -5px rgba(0, 0, 0, 0.08);
            border-color: #d8b4fe;
        }

        /* --- PERBAIKAN GAMBAR (MENGHILANGKAN RUANG KOSONG) --- */
        .book-cover-wrapper {
            width: 100%;
            height: 440px; /* Atur tinggi pixel di sini */
            background-color: #f1f5f9;
            position: relative;
            overflow: hidden;
            display: block;
        }

        .book-img {
            width: 100%;
            height: 100%;
            /* Memaksa gambar mengisi penuh area tanpa distorsi (crop otomatis) */
            object-fit: cover;
            object-position: center;
            transition: transform 0.5s ease;
            display: block;
        }

        .book-card:hover .book-img {
            transform: scale(1.05);
        }

        /* Book Body */
        .book-body {
            padding: 1.25rem;
            display: flex;
            flex-direction: column;
            height: 45%;
            flex-grow: 1;
        }

        /* --- BADGES STYLE (INLINE) --- */
        .badges-wrapper {
            display: flex;
            gap: 6px;
            margin-bottom: 10px;
            flex-wrap: wrap;
        }

        .badge-item {
            font-size: 0.7rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 6px;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }

        .badge-cat {
            background-color: var(--primary-soft);
            color: var(--primary);
            border: 1px solid rgba(109, 40, 217, 0.1);
        }

        .badge-stk {
            background-color: #dcfce7;
            color: #15803d;
            border: 1px solid #bbf7d0;
        }

        /* Title & Info */
        .book-title {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 0.5rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            height: 2.8rem;
        }

        .book-info {
            font-size: 0.85rem;
            color: #64748b;
            margin-bottom: 1rem;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .book-info i {
            color: #94a3b8;
            width: 20px;
            text-align: center;
            margin-right: 5px;
        }

        /* Action Buttons */
        .book-footer {
            margin-top: auto;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .btn-detail-card {
            flex-grow: 1;
            background: transparent;
            border: 1px solid #cbd5e1;
            color: #475569;
            font-weight: 600;
            padding: 8px;
            border-radius: 10px;
            transition: all 0.2s;
            text-align: center;
            text-decoration: none;
        }

        .btn-detail-card:hover {
            background: var(--primary-soft);
            border-color: var(--primary);
            color: var(--primary);
        }

        .btn-fav {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            background: white;
            transition: all 0.2s;
            cursor: pointer;
            color: #cbd5e1;
        }

        .btn-fav:hover {
            background-color: #fee2e2;
            border-color: #ef4444;
            color: #ef4444;
        }

        .btn-fav.active {
            color: #ef4444;
            border-color: #ef4444;
            background-color: white;
        }

        /* Modal Styles */
        .modal-content { border: none; border-radius: 16px; overflow: hidden; }
        .modal-header { background: #fff; border-bottom: 1px solid #f1f5f9; padding: 1.5rem; }
        .modal-body { padding: 2rem; }
        .modal-cover-wrapper { border-radius: 12px; overflow: hidden; box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.1); background: #f8fafc; }
        .modal-cover { width: 100%; height: auto; display: block; }
        .detail-label { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.5px; margin-bottom: 0.25rem; display: block; }
        .tag-pill { background: #f1f5f9; color: #475569; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: inline-block; margin-right: 5px; }
        .action-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; padding: 1.5rem; margin-top: 1.5rem; display: flex; align-items: center; justify-content: space-between; }
        .btn-pinjam-modal { background: var(--primary); border: none; color: #fff; padding: 10px 24px; border-radius: 8px; font-weight: 600; transition: 0.2s; }
        .btn-pinjam-modal:hover { background: #5b21b6; transform: translateY(-2px); }
        .btn-pinjam-modal:disabled { background: #cbd5e1; transform: none; }
    </style>
@endpush

@section('content')

    <div class="py-4">
        <div class="container">

            {{-- HEADER SEARCH BOX --}}
            <div class="row mb-4">
                <div class="col-12">
                    <div class="search-box">
                        <div class="row align-items-center g-3">
                            <div class="col-lg-4">
                                <h4 class="fw-bold text-dark mb-1">Pustaka Digital</h4>
                                <p class="text-secondary small mb-0">Jelajahi koleksi buku dan pengetahuan.</p>
                            </div>
                            <div class="col-lg-8">
                                <form action="{{ route('member.buku') }}" method="GET">
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <select name="kategori[]" id="selectKategori" class="form-select w-100" multiple="multiple">
                                                @if (isset($kategoris))
                                                    @foreach ($kategoris as $kategori)
                                                        <option value="{{ $kategori->id }}" {{ is_array(request('kategori')) && in_array($kategori->id, request('kategori')) ? 'selected' : '' }}>
                                                            {{ $kategori->nama_kategori }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0 text-muted ps-3"><i class="bi bi-search"></i></span>
                                                <input type="text" class="form-control border-start-0 ps-0" name="search" placeholder="Judul atau penulis..." value="{{ request('search') }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <div class="h-100 d-flex align-items-center border rounded-3 px-2 bg-white" style="border-color: #e2e8f0 !important;">
                                                <div class="form-check m-0">
                                                    <input class="form-check-input" type="checkbox" name="only_favorit" value="1" id="checkFavorit" {{ request('only_favorit') ? 'checked' : '' }}>
                                                    <label class="form-check-label small fw-bold text-secondary" for="checkFavorit" style="cursor: pointer;">Favorit</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <button class="btn btn-primary w-100 h-100 fw-bold" style="background-color: var(--primary); border:none;">Cari</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- LIST BUKU --}}
            <div class="row g-4">
                @forelse($bukus as $bk)
                    @if ($bk->stok > 0)
                        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
                            <div class="book-card">

                                {{-- 1. COVER BUKU (Tanpa Badge, Full Cover) --}}
                                <div class="book-cover-wrapper">
                                    @if ($bk->cover)
                                        <img src="{{ asset('storage/' . str_replace('public/', '', $bk->cover)) }}" class="book-img" alt="{{ $bk->judul }}">
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100 w-100 text-muted">
                                            <div class="text-center">
                                                <i class="bi bi-book fs-1 opacity-25"></i>
                                                <span class="d-block small mt-2">No Cover</span>
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                {{-- 2. BOOK BODY (Badge Pindah Sini) --}}
                                <div class="book-body">
                                    <h5 class="book-title" title="{{ $bk->judul }}">{{ $bk->judul }}</h5>

                                    <div class="badges-wrapper">
                                        <span class="badge-item badge-cat">
                                            {{ $bk->kategoris->first()->nama_kategori ?? 'Umum' }}
                                        </span>
                                        <span class="badge-item badge-stk">
                                            {{ $bk->stok }} Tersedia
                                        </span>
                                    </div>

                                    <div class="book-info">
                                        <div class="d-flex align-items-center text-truncate">
                                            <i class="bi bi-person-circle"></i>
                                            <span class="text-truncate">{{ $bk->penulis }}</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-building"></i>
                                            <span class="text-truncate">{{ $bk->penerbit }}</span>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <i class="bi bi-calendar4-event"></i>
                                            <span>{{ $bk->tahun }}</span>
                                        </div>
                                    </div>

                                    <div class="book-footer">
                                        {{-- Tombol Detail --}}
                                        <button class="btn-detail-card" data-bs-toggle="modal" data-bs-target="#modalDetail{{ $bk->id }}">
                                            Lihat Detail
                                        </button>

                                        {{-- TOMBOL FAVORIT --}}
                                        @php
                                            $isFavorit = \App\Models\Favorit::where('anggota_id', Auth::guard('anggota')->user()->id)
                                                ->where('buku_id', $bk->id)
                                                ->exists();
                                        @endphp

                                        <form action="{{ route('member.favorit.toggle', $bk->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn-fav {{ $isFavorit ? 'active' : '' }}" title="{{ $isFavorit ? 'Hapus dari Favorit' : 'Tambah ke Favorit' }}">
                                                <i class="bi {{ $isFavorit ? 'bi-heart-fill' : 'bi-heart' }}"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- MODAL DETAIL --}}
                        <div class="modal fade" id="modalDetail{{ $bk->id }}" tabindex="-1" aria-hidden="true">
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
                                                    @if ($bk->cover)
                                                        <img src="{{ asset('storage/' . str_replace('public/', '', $bk->cover)) }}" class="modal-cover" alt="{{ $bk->judul }}">
                                                    @else
                                                        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 350px;">
                                                            <i class="bi bi-image fs-1 text-muted opacity-25"></i>
                                                        </div>
                                                    @endif
                                                </div>
                                            </div>

                                            <div class="col-md-7">
                                                <h2 class="fw-bold text-dark mb-2">{{ $bk->judul }}</h2>

                                                <div class="d-flex flex-wrap align-items-center text-secondary mb-4 gap-4 small">
                                                    <span class="d-flex align-items-center"><i class="bi bi-person me-2"></i> {{ $bk->penulis }}</span>
                                                    <span class="d-flex align-items-center"><i class="bi bi-building me-2"></i> {{ $bk->penerbit }}</span>
                                                    <span class="d-flex align-items-center"><i class="bi bi-calendar me-2"></i> {{ $bk->tahun }}</span>
                                                </div>

                                                <div class="mb-4">
                                                    @foreach ($bk->kategoris as $kat)
                                                        <span class="tag-pill">{{ $kat->nama_kategori }}</span>
                                                    @endforeach
                                                </div>

                                                <div class="mb-4">
                                                    <span class="detail-label">deskripsi</span>
                                                    <p class="text-secondary" style="line-height: 1.7; font-size: 0.95rem; text-align: justify;">
                                                        {{ $bk->deskripsi ?? 'Tidak ada deskripsi tersedia untuk buku ini.' }}
                                                    </p>
                                                </div>

                                                <div class="action-box">
                                                    <div>
                                                        <span class="detail-label mb-1">Sisa Stok</span>
                                                        <div class="h4 fw-bold text-success mb-0">{{ $bk->stok }} Buku</div>
                                                    </div>
                                                    <button class="btn-pinjam-modal" data-bs-toggle="modal"
                                                        data-bs-target="#modalPinjam" data-id="{{ $bk->id }}"
                                                        data-judul="{{ $bk->judul }}"
                                                        data-penulis="{{ $bk->penulis }}"
                                                        onclick="isiModalPinjam(this)">
                                                        Ajukan Pinjam
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="col-12">
                        <div class="text-center py-5">
                            <div class="mb-3"><i class="bi bi-inbox fs-1 text-muted opacity-25"></i></div>
                            <h5 class="fw-bold text-secondary">Tidak Ditemukan</h5>
                            <p class="text-muted small">Coba ubah kata kunci pencarian, kategori, atau filter favorit.</p>
                            <a href="{{ route('member.buku') }}" class="btn btn-sm btn-outline-secondary px-4">Reset Pencarian</a>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-5 d-flex justify-content-center">
                {{ $bukus->links() }}
            </div>
        </div>
    </div>

    {{-- MODAL PINJAM FORM --}}
    <div class="modal fade" id="modalPinjam" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow-lg overflow-hidden">
                <div class="modal-header border-0 pb-0 pt-4 px-4">
                    <div>
                        <h5 class="modal-title fw-bold text-dark fs-5">Konfirmasi Peminjaman</h5>
                        <p class="text-muted small mb-0">Pastikan data peminjaman sudah benar.</p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('member.pinjam.store') }}" method="POST">
                    @csrf
                    <div class="modal-body px-4 pt-3 pb-4">
                        <div class="d-flex align-items-center p-3 mb-4 rounded-4" style="background-color: #f8f9fa;">
                            <div class="me-3 d-flex align-items-center justify-content-center rounded-3" style="width: 55px; height: 55px; background-color: #ede9fe; color: #6D28D9;">
                                <i class="bi bi-book-fill fs-3"></i>
                            </div>
                            <div class="overflow-hidden">
                                <small class="text-uppercase fw-bold text-secondary" style="font-size: 0.65rem; letter-spacing: 0.5px;">Buku yang Akan Dipinjam</small>
                                <h6 class="fw-bold text-dark mb-0 text-truncate" id="modalJudulBuku">Judul Buku</h6>
                                <span class="small text-muted" id="modalPenulisBuku">Penulis</span>
                            </div>
                        </div>
                        <input type="hidden" name="buku_id" id="modalBukuId">
                        <div class="mb-4">
                            <label class="form-label fw-bold small text-dark mb-2">Durasi Pinjam</label>
                            <div class="input-group">
                                <input type="number" name="durasi" id="inputDurasi" class="form-control no-arrow bg-white border-end-0 ps-3 py-2" min="1" max="30" value="1" oninput="updateInfoKembali()" style="height: 48px; border-radius: 8px 0 0 8px; border-color: #dee2e6;">
                                <span class="input-group-text bg-white border-start-0 text-secondary fw-medium pe-3" style="border-radius: 0 8px 8px 0; border-color: #dee2e6;">Hari</span>
                            </div>
                            <div class="mt-2 small px-2 py-1 rounded bg-light border border-0 text-secondary d-flex align-items-center">
                                <i class="bi bi-calendar-event me-2 text-primary"></i>
                                <span>Estimasi Kembali: <strong id="textTanggalKembali" class="text-dark">-</strong></span>
                            </div>
                            <div id="errorDurasi" class="text-danger small mt-2 d-none d-flex align-items-center">
                                <i class="bi bi-exclamation-circle-fill me-2"></i> Maksimal peminjaman 30 hari.
                            </div>
                        </div>
                        <div class="d-flex p-3 border rounded-3 bg-white align-items-start" style="border-color: #dee2e6 !important;">
                            <div class="me-3 flex-shrink-0">
                                <input class="form-check-input" type="checkbox" id="agreeCheck" onchange="validateForm()" style="cursor: pointer; width: 1.25em; height: 1.25em; margin-top: 0;">
                            </div>
                            <label class="form-check-label text-secondary lh-sm cursor-pointer" for="agreeCheck" style="font-size: 0.9rem; margin-top: 1px;">
                                Saya berjanji akan merawat buku ini dan mengembalikannya tepat waktu sesuai aturan perpustakaan.
                            </label>
                        </div>
                    </div>
                    <div class="modal-footer border-0 px-4 pb-4 pt-0">
                        <div class="row w-100 g-2">
                            <div class="col-6">
                                <button type="button" class="btn btn-light w-100 py-2 fw-bold text-secondary rounded-3" data-bs-dismiss="modal" style="background-color: #f1f5f9;">Batal</button>
                            </div>
                            <div class="col-6">
                                <button type="submit" id="btnSubmitPinjam" class="btn btn-primary w-100 py-2 fw-bold rounded-3" disabled style="background-color: var(--primary); border:none;">Konfirmasi</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection

{{-- STACK 2: SCRIPTS --}}
@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: "success",
                    title: "{{ session('success') }}",
                    showConfirmButton: false,
                    timer: 1500
                });
            });
        </script>
    @endif

    <script>
        $(document).ready(function() {
            $('#selectKategori').select2({
                placeholder: "Pilih Kategori (Maks. 5)",
                allowClear: true,
                width: '100%',
                maximumSelectionLength: 5,
                language: {
                    maximumSelected: function(e) {
                        return "Anda hanya dapat memilih maksimal " + e.maximum + " kategori";
                    }
                }
            });
        });

        function isiModalPinjam(button) {
            document.getElementById('modalBukuId').value = button.getAttribute('data-id');
            document.getElementById('modalJudulBuku').innerText = button.getAttribute('data-judul');
            document.getElementById('modalPenulisBuku').innerText = button.getAttribute('data-penulis');
            document.getElementById('agreeCheck').checked = false;
            let inputDurasi = document.getElementById('inputDurasi');
            inputDurasi.value = 1;
            updateInfoKembali();
            document.getElementById('btnSubmitPinjam').disabled = true;
            document.getElementById('errorDurasi').classList.add('d-none');
        }

        function updateInfoKembali() {
            const input = document.getElementById('inputDurasi');
            const textTanggal = document.getElementById('textTanggalKembali');
            const errorMsg = document.getElementById('errorDurasi');
            let durasi = parseInt(input.value);

            if (isNaN(durasi) || durasi < 1) {
                textTanggal.innerText = "-";
                validateForm();
                return;
            }
            if (durasi > 30) {
                errorMsg.classList.remove('d-none');
                textTanggal.innerText = "Durasi tidak valid";
            } else {
                errorMsg.classList.add('d-none');
                let today = new Date();
                today.setDate(today.getDate() + durasi);
                let options = {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                };
                textTanggal.innerText = today.toLocaleDateString('id-ID', options);
            }
            validateForm();
        }

        function validateForm() {
            const input = document.getElementById('inputDurasi');
            const checkbox = document.getElementById('agreeCheck').checked;
            const btn = document.getElementById('btnSubmitPinjam');
            let durasi = parseInt(input.value);
            let isDurationValid = (!isNaN(durasi) && durasi >= 1 && durasi <= 30);
            btn.disabled = !(isDurationValid && checkbox);
        }
    </script>
@endpush
