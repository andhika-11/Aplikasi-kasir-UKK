<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku - Admin Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        /* --- VARIABLES --- */
        :root {
            --bs-body-bg: #FFFFFF;
            --bs-body-color: #1A202C;
            --primary-color: #667EEA;
            --sidebar-bg: #1A202C;
            --border-color: #E2E8F0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            overflow-x: hidden;
        }

        /* --- BUTTONS & COLORS --- */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        .btn-primary:hover {
            background-color: #5a67d8;
            border-color: #5a67d8;
        }
        .text-primary { color: var(--primary-color) !important; }

        /* --- SIDEBAR --- */
        #wrapper { display: flex; width: 100%; align-items: stretch; overflow: hidden; }
        #sidebar-wrapper {
            min-width: 260px; max-width: 260px;
            background: var(--sidebar-bg); color: #f7fafc;
            min-height: 100vh;
            border-right: 1px solid var(--border-color);
            transition: margin 0.25s ease-out;
        }
        #wrapper.toggled #sidebar-wrapper { margin-left: -260px; }
        #page-content-wrapper { width: 100%; flex-grow: 1; background-color: #FFFFFF; }

        /* --- TABLE & CARDS --- */
        .table thead th {
            background-color: #F7FAFC; color: #4A5568;
            font-weight: 600; text-transform: uppercase; font-size: 0.85rem;
            border-bottom: 2px solid var(--border-color);
        }
        .table-cover { width: 60px; height: 90px; object-fit: cover; border-radius: 4px; border: 1px solid var(--border-color); }
        .badge-custom-primary {
            background-color: rgba(102, 126, 234, 0.1);
            color: var(--primary-color);
            border: 1px solid rgba(102, 126, 234, 0.3);
        }

        /* --- CATEGORY TAGS (CHECKBOX STYLE) --- */
        .category-container { max-height: 150px; overflow-y: auto; border: 1px solid var(--border-color); padding: 8px; border-radius: 6px; background: #fff; }
        .cat-check-input { display: none; }
        .cat-label {
            display: inline-block; padding: 5px 12px; margin: 3px; font-size: 0.8rem;
            border: 1px solid var(--border-color); border-radius: 20px; /* Pill shape */
            cursor: pointer; color: #718096; background-color: white;
            transition: all 0.2s; user-select: none;
        }
        .cat-label:hover { background-color: #F7FAFC; border-color: #CBD5E0; }
        .cat-check-input:checked + .cat-label {
            background-color: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        /* --- FORM HELPERS --- */
        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        /* Hilangkan spinner up/down pada input number */
        input[type=number].no-arrow::-webkit-inner-spin-button,
        input[type=number].no-arrow::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
        input[type=number].no-arrow { -moz-appearance: textfield; }

        /* --- MODAL PREVIEW --- */
        .preview-box {
            width: 140px; height: 210px;
            background-color: #fff; border: 1px dashed #cbd5e0;
            display: flex; align-items: center; justify-content: center;
            overflow: hidden; border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">

    @include('layouts.sidebar')

    <div id="page-content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 py-3 border-bottom">
            <div class="d-flex align-items-center w-100">
                <button class="btn btn-light me-3 border" id="menu-toggle"><i class="bi bi-list fs-5"></i></button>
                <h5 class="mb-0 fw-bold">Manajemen Buku</h5>
            </div>
        </nav>

        <div class="container-fluid p-4">
            {{-- ALERT SUCCESS --}}
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0" style="background-color: #DEF7EC; color: #03543F;" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            {{-- HEADER HALAMAN --}}
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h4 class="fw-bold mb-1">Daftar Pustaka Buku</h4>
                    <p class="text-muted small mb-0">Kelola koleksi buku perpustakaan Anda.</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.buku.index') }}" class="btn btn-sm btn-outline-secondary d-flex align-items-center">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </a>
                    <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBuku">
                        <i class="bi bi-plus-lg me-2"></i> Tambah Buku
                    </button>
                </div>
            </div>

            {{-- SEARCH & FILTER --}}
            <div class="card mb-4 border shadow-sm">
                <div class="card-body p-3">
                    <form action="{{ route('admin.buku.index') }}" method="GET">
                        <div class="row g-2">
                            <div class="col-md-4">
                                <input type="text" name="search" class="form-control" placeholder="Cari Judul..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <select name="category" class="form-select">
                                    <option value="">Semua Kategori</option>
                                    @foreach($kategori_list as $kat)
                                        <option value="{{ $kat->id }}" {{ request('category') == $kat->id ? 'selected' : '' }}>{{ $kat->nama_kategori }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search"></i> Cari</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- TABEL BUKU --}}
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">No</th>
                                    <th>Cover</th>
                                    <th>Judul</th>
                                    <th>Penulis</th>
                                    <th>Kategori</th>
                                    <th>Stok</th>
                                    <th>Deskripsi</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($buku as $index => $item)
                                <tr>
                                    <td class="ps-4">{{ $index + 1 }}</td>
                                    <td>
                                        @if($item->cover)
                                            <img src="{{ asset('storage/' . $item->cover) }}" class="table-cover">
                                        @else
                                            <div class="table-cover d-flex align-items-center justify-content-center bg-light text-muted small">No IMG</div>
                                        @endif
                                    </td>
                                    <td class="fw-bold">{{ $item->judul }}</td>
                                    <td>{{ $item->penulis }}</td>
                                    <td>
                                        @foreach($item->kategoris as $kat)
                                            <span class="badge badge-custom-primary mb-1">{{ $kat->nama_kategori }}</span>
                                        @endforeach
                                    </td>
                                    <td>
                                        @if($item->stok > 0) <span class="badge bg-success rounded-pill">{{ $item->stok }}</span>
                                        @else <span class="badge bg-danger rounded-pill">Habis</span> @endif
                                    </td>
                                    <td class="desc-cell" title="{{ $item->deskripsi }}">
                                        {{ Str::limit($item->deskripsi, 30) }}
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            {{-- Tombol Edit --}}
                                            <a href="{{ route('admin.buku.edit', $item->id) }}" class="btn btn-sm btn-light text-secondary border" title="Edit"><i class="bi bi-pencil-square"></i></a>

                                            {{-- Tombol Hapus --}}
                                            <form id="delete-form-{{ $item->id }}" action="{{ route('admin.buku.destroy', $item->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-light text-danger border" onclick="confirmDelete('{{ $item->id }}', '{{ addslashes($item->judul) }}')" title="Hapus"><i class="bi bi-trash-fill"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5 text-muted">
                                        <div class="mb-2"><i class="bi bi-search fs-1 text-secondary opacity-50"></i></div>
                                        Data buku tidak ditemukan.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahBuku" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold ms-2 mt-2">Tambah Buku Baru</h5>
                <button type="button" class="btn-close me-2 mt-2" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body p-4 pt-3">
                <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 mb-4 mb-md-0">
                            <div class="card border bg-light h-100">
                                <div class="card-body d-flex flex-column align-items-center justify-content-center text-center p-3">
                                    <p class="fw-bold mb-2 small text-secondary">Cover Saat Ini</p>

                                    <div class="preview-box shadow-sm mb-3">
                                        <img id="imgPreview" src="#" alt="Preview" class="d-none w-100 h-100" style="object-fit: cover;">
                                        <div id="placeholderText" class="text-muted small opacity-50">
                                            <i class="bi bi-image fs-1 d-block"></i>
                                            No Image
                                        </div>
                                    </div>

                                    <div class="w-100">
                                        <label for="coverInput" class="btn btn-outline-secondary w-100 btn-sm">
                                            <i class="bi bi-upload me-1"></i> Pilih File
                                        </label>
                                        <input type="file" name="cover" id="coverInput" class="d-none" accept="image/*" onchange="previewImage(this)">
                                        <div class="form-text small mt-2 text-muted" style="font-size: 0.7rem;">
                                            Biarkan kosong untuk cover default.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="mb-3">
                                <label class="form-label fw-bold small">Judul Buku</label>
                                <input type="text" class="form-control" name="judul" placeholder="Contoh: Atomic Habits" required>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Penulis</label>
                                    <input type="text" class="form-control" name="penulis" placeholder="Nama Penulis" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Penerbit</label>
                                    <input type="text" class="form-control" name="penerbit" placeholder="Nama Penerbit" required>
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Tahun Terbit</label>
                                    <input type="number"
                                           class="form-control no-arrow"
                                           name="tahun"
                                           placeholder="2024"
                                           min="1900"
                                           oninput="if(this.value.length > 4) this.value = this.value.slice(0, 4);"
                                           required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Stok</label>
                                    <input type="number" class="form-control no-arrow" name="stok" value="1" min="0" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label class="form-label fw-bold small mb-0">Kategori <span class="text-muted fw-normal">(Max 5)</span></label>
                                    <small id="catCount" class="text-primary" style="font-size: 0.7rem;">0/5 Dipilih</small>
                                </div>

                                <div class="category-container p-2 border rounded bg-white" style="max-height: 120px; overflow-y: auto;">
                                    @foreach($kategori_list as $kat)
                                        <input type="checkbox" class="cat-check-input" name="kategoris[]" value="{{ $kat->id }}" id="new-cat-{{ $kat->id }}">
                                        <label class="cat-label" for="new-cat-{{ $kat->id }}">{{ $kat->nama_kategori }}</label>
                                    @endforeach
                                </div>
                                <div id="catWarning" class="text-danger small mt-1 fw-bold" style="display:none; font-size: 0.75rem;">
                                    <i class="bi bi-exclamation-circle"></i> Maksimal 5 kategori!
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">Deskripsi Singkat</label>
                                <textarea class="form-control" name="deskripsi" rows="2" placeholder="Sinopsis buku..."></textarea>
                            </div>

                        </div> </div> <div class="row mt-2">
                        <div class="col-12 text-end">
                            <button type="button" class="btn btn-light border px-4 me-2" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary px-4 fw-bold">Simpan Buku</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Toggle Sidebar
    var el = document.getElementById("wrapper");
    var toggleButton = document.getElementById("menu-toggle");
    toggleButton.onclick = function () { el.classList.toggle("toggled"); };

    // SweetAlert Delete
    function confirmDelete(id, judul) {
        Swal.fire({
            title: 'Hapus Buku?',
            text: "Buku \"" + judul + "\" akan dihapus permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#1A202C',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) { document.getElementById('delete-form-' + id).submit(); }
        });
    }

    // --- FUNGSI BARU: PREVIEW IMAGE ---
    function previewImage(input) {
        const imgPreview = document.getElementById('imgPreview');
        const placeholder = document.getElementById('placeholderText');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imgPreview.src = e.target.result;
                imgPreview.classList.remove('d-none');
                placeholder.classList.add('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        } else {
            imgPreview.src = "#";
            imgPreview.classList.add('d-none');
            placeholder.classList.remove('d-none');
        }
    }

    // --- FUNGSI BARU: COUNTER KATEGORI (MAX 5) ---
    const checkInputs = document.querySelectorAll('.cat-check-input');
    const warningMsg = document.getElementById("catWarning");
    const counterDisplay = document.getElementById("catCount");

    checkInputs.forEach(box => {
        box.addEventListener('change', function() {
            const checkedCount = document.querySelectorAll('.cat-check-input:checked').length;

            if(counterDisplay) counterDisplay.innerText = checkedCount + "/5 Dipilih";

            if(checkedCount > 5) {
                this.checked = false; // Batalkan centang terakhir
                warningMsg.style.display = 'block';
                if(counterDisplay) counterDisplay.innerText = "5/5 Dipilih";
                setTimeout(() => { warningMsg.style.display = 'none'; }, 3000);
            }
        });
    });
</script>
</body>
</html>
