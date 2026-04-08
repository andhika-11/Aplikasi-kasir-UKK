<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota - Admin Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; overflow-x: hidden; }

        /* --- SIDEBAR CSS --- */
        #wrapper { display: flex; width: 100%; align-items: stretch; overflow: hidden; }
        #sidebar-wrapper {
            min-width: 260px; max-width: 260px;
            background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%);
            color: white; min-height: 100vh;
            transition: margin 0.25s ease-out;
        }
        #wrapper.toggled #sidebar-wrapper { margin-left: -260px; }
        @media (max-width: 768px) {
            #sidebar-wrapper { margin-left: -260px; }
            #wrapper.toggled #sidebar-wrapper { margin-left: 0; }
        }
        #page-content-wrapper { width: 100%; flex-grow: 1; transition: all 0.25s ease-out; }

        /* Style Tambahan */
        .avatar-small { width: 40px; height: 40px; border-radius: 50%; object-fit: cover; border: 1px solid #dee2e6; }
        .avatar-initial { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; color: white; font-size: 1rem; }
        .bg-L { background-color: #3b82f6; } .bg-P { background-color: #ec4899; }
        td { vertical-align: middle; font-size: 0.9rem; }

        /* Pagination Style */
        .pagination-container { padding: 15px 20px; border-top: 1px solid #eee; display: flex; justify-content: flex-end; align-items: center; gap: 10px; }
        .page-info { font-size: 0.9rem; color: #6c757d; margin-right: 10px; }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">

    <div id="sidebar-wrapper">
        @include('layouts.sidebar')
    </div>

    <div id="page-content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 py-3 border-bottom shadow-sm">
            <div class="d-flex align-items-center w-100">
                <button class="btn btn-light me-3 shadow-sm border" id="menu-toggle">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <h5 class="mb-0 fw-bold text-secondary">Manajemen Anggota</h5>
            </div>
        </nav>

        <div class="container-fluid p-4">

            {{-- Judul Halaman --}}
            <div class="mb-4">
                <h4 class="fw-bold text-dark mb-1">Daftar Anggota</h4>
                <small class="text-muted">Kelola data siswa dan kelas perpustakaan.</small>
            </div>

            {{-- KOTAK KONTROL (Pencarian, Filter, dan Tombol Tambah disatukan agar rapi) --}}
            <div class="card border-0 shadow-sm mb-4 rounded-4 bg-white">
                <div class="card-body p-3">
                    <div class="row g-3 align-items-center">

                        {{-- Bagian Kiri: Form Pencarian & Filter --}}
                        <div class="col-12 col-xl-7">
                            <form action="{{ route('admin.anggota.index') }}" method="GET" class="mb-0">
                                <div class="row g-2">
                                    <div class="col-12 col-md-5">
                                        <div class="input-group shadow-sm">
                                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                                            <input type="text" name="search" class="form-control border-start-0 bg-light ps-0" placeholder="Cari Nama / NIS..." value="{{ request('search') }}">
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-4">
                                        <select name="kelas" class="form-select bg-light shadow-sm">
                                            <option value="">Semua Kelas</option>
                                            @foreach($data_kelas as $kls)
                                                <option value="{{ $kls->nama_kelas }}" {{ request('kelas') == $kls->nama_kelas ? 'selected' : '' }}>{{ $kls->nama_kelas }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-12 col-md-3 d-flex gap-2">
                                        <button type="submit" class="btn btn-primary w-100 shadow-sm">Cari</button>
                                        <a href="{{ route('admin.anggota.index') }}" class="btn btn-light border shadow-sm px-3" title="Reset Filter">
                                            <i class="bi bi-arrow-counterclockwise"></i>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>

                        {{-- Bagian Kanan: Tombol Aksi Tambah --}}
                        <div class="col-12 col-xl-5">
                            <div class="d-flex gap-2 justify-content-xl-end mt-2 mt-xl-0">
                                <button type="button" class="btn btn-outline-primary shadow-sm flex-grow-1 flex-md-grow-0" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
                                    <i class="bi bi-bookmark-plus me-1"></i> Kelas Baru
                                </button>
                                <button type="button" class="btn btn-primary shadow-sm flex-grow-1 flex-md-grow-0" data-bs-toggle="modal" data-bs-target="#modalTambahAnggota">
                                    <i class="bi bi-person-plus-fill me-1"></i> Anggota Baru
                                </button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            {{-- TABEL DATA ANGGOTA --}}
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="tabelAnggota">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">No</th>
                                    <th>Foto</th>
                                    <th>NIS</th>
                                    <th>Nama</th>
                                    <th>Kelas</th>
                                    <th class="text-end pe-4">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($anggota as $index => $item)
                                <tr class="data-row">
                                    <td class="ps-4">{{ $index + 1 }}</td>
                                    <td>
                                        @if(!empty($item->foto))
                                            <img src="{{ asset('storage/' . str_replace('public/', '', $item->foto)) }}" class="avatar-small" alt="Foto">
                                        @else
                                            <div class="avatar-initial {{ $item->jenis_kelamin == 'L' ? 'bg-L' : 'bg-P' }}">
                                                {{ substr($item->nama_anggota, 0, 1) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>{{ $item->nis }}</td>
                                    <td class="fw-bold">{{ $item->nama_anggota }}</td>
                                    <td>{{ $item->kelas }}</td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('admin.anggota.edit', $item->id) }}" class="btn btn-sm btn-light text-warning border" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form id="delete-form-{{ $item->id }}" action="{{ route('admin.anggota.destroy', $item->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-light text-danger border" onclick="confirmDelete('{{ $item->id }}', '{{ addslashes($item->nama_anggota) }}')" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr id="noDataRow">
                                    <td colspan="6" class="text-center py-5 text-muted">Data anggota belum tersedia atau tidak ditemukan.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="pagination-container" id="paginationControls" style="display: none;">
                    <span class="page-info" id="pageInfo">Halaman 1</span>
                    <div class="btn-group">
                        <button class="btn btn-sm btn-outline-secondary" id="btnPrev" onclick="changePage(-1)">Sebelumnya</button>
                        <button class="btn btn-sm btn-outline-secondary" id="btnNext" onclick="changePage(1)">Selanjutnya</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- MODAL TAMBAH KELAS BARU --}}
<div class="modal fade" id="modalTambahKelas" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.kelas.store') }}" method="POST">
                @csrf
                <div class="modal-header text-dark border-bottom-0 pt-4 pb-0 px-4">
                    <h5 class="modal-title fw-bold"><i class="bi bi-bookmark-plus text-primary me-2"></i>Tambah Kelas Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Kelas</label>
                        <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: XII RPL 1" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 px-4 pb-4">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Kelas</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH ANGGOTA --}}
<div class="modal fade" id="modalTambahAnggota" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <form action="{{ route('admin.anggota.store') }}" method="POST">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Tambah Anggota Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4 row g-3">

                    <div class="col-md-6">
                        <label class="form-label fw-bold">NIS</label>
                        <input type="text" name="nis" id="inputNis"
                               class="form-control @error('nis') is-invalid @enderror"
                               value="{{ old('nis') }}"
                               minlength="11" placeholder="Minimal 11 Karakter" required>

                        <div id="nisWarning" class="form-text text-muted" style="font-size: 0.8rem;">
                            <i class="bi bi-info-circle me-1"></i> Minimal 11 karakter.
                        </div>
                        @error('nis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" class="form-control" name="nama_anggota" value="{{ old('nama_anggota') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Kelas</label>
                        <select class="form-select" name="kelas" required>
                            <option value="" disabled selected>Pilih Kelas</option>
                            @foreach($data_kelas as $kls)
                                <option value="{{ $kls->nama_kelas }}" {{ old('kelas') == $kls->nama_kelas ? 'selected' : '' }}>{{ $kls->nama_kelas }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Jenis Kelamin</label>
                        <select class="form-select" name="jenis_kelamin" required>
                            <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" required>
                        <div class="form-text text-muted"><i class="bi bi-info-circle me-1"></i> Username untuk login siswa.</div>
                        @error('username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="password" id="inputPassword" minlength="8" placeholder="Minimal 8 karakter" required>
                            <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        <div id="passwordWarning" class="form-text text-muted" style="font-size: 0.8rem;">
                            <i class="bi bi-info-circle me-1"></i> Minimal 8 karakter.
                        </div>
                    </div>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // --- SCRIPT TOGGLE SIDEBAR ---
    var el = document.getElementById("wrapper");
    var toggleButton = document.getElementById("menu-toggle");
    toggleButton.onclick = function () { el.classList.toggle("toggled"); };

    // --- SCRIPT TOGGLE PASSWORD (INTIP) ---
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('inputPassword');
    const toggleIcon = togglePassword.querySelector('i');

    if(togglePassword && passwordInput) {
        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            toggleIcon.classList.toggle('bi-eye');
            toggleIcon.classList.toggle('bi-eye-slash');
        });
    }

    // --- SCRIPT VALIDASI PASSWORD REAL-TIME ---
    document.addEventListener("DOMContentLoaded", function() {
        const passInput = document.getElementById('inputPassword');
        const passWarning = document.getElementById('passwordWarning');

        if(passInput) {
            passInput.addEventListener('input', function() {
                const val = this.value;
                if (val.length === 0) {
                    passWarning.innerHTML = '<i class="bi bi-info-circle me-1"></i> Minimal 8 karakter.';
                    passWarning.className = 'form-text text-muted';
                } else if (val.length < 8) {
                    passWarning.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> Kurang ' + (8 - val.length) + ' karakter lagi.';
                    passWarning.className = 'form-text text-danger fw-bold';
                } else {
                    passWarning.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Password valid.';
                    passWarning.className = 'form-text text-success fw-bold';
                }
            });
        }
    });

    // --- SCRIPT VALIDASI NIS REAL-TIME ---
    document.addEventListener("DOMContentLoaded", function() {
        const nisInput = document.getElementById('inputNis');
        const nisWarning = document.getElementById('nisWarning');

        if(nisInput) {
            nisInput.addEventListener('input', function() {
                const val = this.value;
                if (val.length === 0) {
                    nisWarning.innerHTML = '<i class="bi bi-info-circle me-1"></i> Minimal 11 karakter.';
                    nisWarning.className = 'form-text text-muted';
                } else if (val.length < 11) {
                    let kurang = 11 - val.length;
                    nisWarning.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> Kurang ' + kurang + ' karakter lagi.';
                    nisWarning.className = 'form-text text-danger fw-bold';
                } else {
                    nisWarning.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> NIS valid.';
                    nisWarning.className = 'form-text text-success fw-bold';
                }
            });
        }
    });

    // --- PAGINATION JS ---
    const rowsPerPage = 5;
    let currentPage = 1;

    function initPagination() {
        const allRows = document.querySelectorAll('.data-row');
        updateTableDisplay(allRows);
    }

    function updateTableDisplay(rows) {
        const totalRows = rows.length;
        const totalPages = Math.ceil(totalRows / rowsPerPage);
        const paginationControls = document.getElementById('paginationControls');
        const noDataRow = document.getElementById('noDataRow');

        if (totalRows === 0) {
            if(noDataRow) noDataRow.style.display = '';
            paginationControls.style.display = 'none';
            return;
        } else {
            if(noDataRow) noDataRow.style.display = 'none';
        }

        if (totalPages > 1) {
            paginationControls.style.display = 'flex';
        } else {
            paginationControls.style.display = 'none';
        }

        const startIndex = (currentPage - 1) * rowsPerPage;
        const endIndex = startIndex + rowsPerPage;

        rows.forEach((row, index) => {
            if (index >= startIndex && index < endIndex) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });

        document.getElementById('pageInfo').innerText = `Halaman ${currentPage} dari ${totalPages}`;
        document.getElementById('btnPrev').disabled = (currentPage === 1);
        document.getElementById('btnNext').disabled = (currentPage === totalPages);
    }

    function changePage(direction) {
        const allRows = document.querySelectorAll('.data-row');
        const totalPages = Math.ceil(allRows.length / rowsPerPage);
        if (direction === -1 && currentPage > 1) currentPage--;
        else if (direction === 1 && currentPage < totalPages) currentPage++;
        updateTableDisplay(allRows);
    }

    document.addEventListener('DOMContentLoaded', initPagination);

    // --- SWEETALERT DELETE CONFIRMATION ---
    function confirmDelete(id, nama) {
        Swal.fire({
            title: 'Hapus Anggota?',
            text: "Data \"" + nama + "\" akan dihapus permanen.",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!'
        }).then((result) => {
            if (result.isConfirmed) { document.getElementById('delete-form-' + id).submit(); }
        });
    }

    // --- SWEETALERT TOASTER NOTIFICATIONS ---
    document.addEventListener('DOMContentLoaded', function() {
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        @if(session('success'))
            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        @endif

        @if ($errors->any())
            Toast.fire({
                icon: 'error',
                title: 'Gagal menyimpan data. Periksa inputan Anda.'
            });

            var myModal = new bootstrap.Modal(document.getElementById('modalTambahAnggota'));
            myModal.show();
        @endif
    });
</script>
</body>
</html>
