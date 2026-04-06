<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kategori - Admin Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        :root { --bs-body-bg: #F7FAFC; --sidebar-bg: #1A202C; --primary-color: #667EEA; --border-color: #E2E8F0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bs-body-bg); overflow-x: hidden; }
        #wrapper { display: flex; width: 100%; align-items: stretch; overflow: hidden; }
        #sidebar-wrapper { min-width: 260px; max-width: 260px; background: var(--sidebar-bg); color: white; min-height: 100vh; transition: margin 0.25s ease-out; }
        #wrapper.toggled #sidebar-wrapper { margin-left: -260px; }
        #page-content-wrapper { width: 100%; flex-grow: 1; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
        .btn-primary { background-color: var(--primary-color); border-color: var(--primary-color); }
        .btn-primary:hover { background-color: #5a67d8; border-color: #5a67d8; }
        td { vertical-align: middle; font-size: 0.9rem; }
        #loadingSpinner { display: none; }
    </style>
</head>
<body>

<div class="d-flex" id="wrapper">
    @include('layouts.sidebar')

    <div id="page-content-wrapper">
        <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 py-3 border-bottom">
            <div class="d-flex align-items-center w-100">
                <button class="btn btn-light me-3 border" id="menu-toggle"><i class="bi bi-list fs-5"></i></button>
                <h5 class="mb-0 fw-bold">Manajemen Kategori</h5>
                <div id="loadingSpinner" class="ms-3 text-primary">
                    <div class="spinner-border spinner-border-sm" role="status"></div>
                    <small class="ms-1">Memuat...</small>
                </div>
            </div>
        </nav>

        <div class="container-fluid p-4">

            {{-- Notifikasi --}}
            @if(session('success')) <div class="alert alert-success alert-dismissible fade show border-0" style="background-color: #DEF7EC; color: #03543F;"><i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> @endif
            @if(session('error')) <div class="alert alert-danger alert-dismissible fade show border-0" style="background-color: #FDE8E8; color: #9B1C1C;"><i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }} <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div> @endif

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div><h4 class="fw-bold mb-1">Daftar Kategori</h4><p class="text-muted small mb-0">Kelola kategori dan genre buku.</p></div>
                <button class="btn btn-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah"><i class="bi bi-plus-lg me-2"></i> Tambah Kategori</button>
            </div>

            <div class="card mb-4 border shadow-sm">
                <div class="card-body p-2">
                    <form id="filterForm">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                                    <input type="text" id="searchInput" class="form-control border-0 bg-light" placeholder="Ketik untuk mencari..." style="height: 45px;">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-0"><i class="bi bi-sort-down text-muted"></i></span>
                                    <select id="sortSelect" class="form-select border-0 bg-light" style="height: 45px;">
                                        <option value="" selected>Urutkan: Default (Terbaru)</option>
                                        <option value="terbanyak">Jumlah Buku: Terbanyak</option>
                                        <option value="sedikit">Jumlah Buku: Paling Sedikit</option>
                                        <option value="a-z">Nama: A - Z</option>
                                        <option value="z-a">Nama: Z - A</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card overflow-hidden">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="ps-4" width="50">No</th>
                                    <th>Nama Kategori</th>
                                    <th width="200">Jumlah Buku</th>
                                    <th class="text-end pe-4" width="150">Aksi</th>
                                </tr>
                            </thead>
                            {{-- TABEL INI SEKARANG BERISI DATA AWAL (BUKAN @INCLUDE LAGI) --}}
                            <tbody id="tableBody">
                                @forelse($kategoris as $kategori)
                                <tr>
                                    <td class="ps-4">{{ $loop->iteration }}</td>
                                    <td><div class="fw-bold text-dark">{{ $kategori->nama_kategori }}</div></td>
                                    <td>
                                        <span class="badge {{ $kategori->bukus_count > 0 ? 'bg-success' : 'bg-secondary' }} bg-opacity-10 text-dark border px-3 py-2 rounded-pill">
                                            {{ $kategori->bukus_count }} Buku
                                        </span>
                                    </td>
                                    <td class="text-end pe-4">
                                        <div class="d-flex justify-content-end gap-2">
                                            <a href="{{ route('admin.kategori.show', $kategori->id) }}" class="btn btn-sm btn-light border text-info"><i class="bi bi-eye-fill"></i></a>
                                            <button class="btn btn-sm btn-light border text-warning btn-edit" data-id="{{ $kategori->id }}" data-nama="{{ $kategori->nama_kategori }}" data-bs-toggle="modal" data-bs-target="#modalEdit"><i class="bi bi-pencil-fill"></i></button>
                                            <form id="delete-form-{{ $kategori->id }}" action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-light border text-danger" onclick="confirmDelete('{{ $kategori->id }}')"><i class="bi bi-trash-fill"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="4" class="text-center py-5 text-muted"><i class="bi bi-folder-x fs-1 d-block mb-2 opacity-25"></i> Data kategori tidak ditemukan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL TAMBAH & EDIT (SAMA SEPERTI SEBELUMNYA) --}}
<div class="modal fade" id="modalTambah" tabindex="-1" data-bs-backdrop="static"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 rounded-4 shadow-lg"><div class="modal-header border-0 pb-0 pt-4 px-4 bg-primary text-white" style="border-radius: 12px 12px 0 0;"><h5 class="modal-title fw-bold">Tambah Kategori</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div><form action="{{ route('admin.kategori.store') }}" method="POST">@csrf<div class="modal-body p-4"><label class="form-label fw-bold small text-secondary">Nama Kategori</label><div id="inputContainer"><div class="input-group mb-2"><input type="text" name="nama_kategori[]" class="form-control" placeholder="Contoh: Novel" required></div></div><button type="button" class="btn btn-sm btn-outline-primary border w-100 fw-bold mt-2" onclick="addKategoriInput()"><i class="bi bi-plus-lg me-1"></i> Tambah Baris Lain</button></div><div class="modal-footer border-0 px-4 pb-4 pt-0"><button type="button" class="btn btn-light text-secondary rounded-3" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary rounded-3 px-4">Simpan Semua</button></div></form></div></div></div>
<div class="modal fade" id="modalEdit" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><div class="modal-content border-0 rounded-4 shadow-lg"><div class="modal-header border-0 pb-0 pt-4 px-4"><h5 class="modal-title fw-bold text-dark">Edit Kategori</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><form id="formEdit" method="POST">@csrf @method('PUT')<div class="modal-body p-4"><div class="mb-3"><label class="form-label fw-bold small text-secondary">Nama Kategori</label><input type="text" name="nama_kategori" id="editNamaKategori" class="form-control" required></div></div><div class="modal-footer border-0 px-4 pb-4 pt-0"><button type="button" class="btn btn-light text-secondary rounded-3" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary rounded-3 px-4">Update</button></div></form></div></div></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    var el = document.getElementById("wrapper");
    var toggleButton = document.getElementById("menu-toggle");
    toggleButton.onclick = function () { el.classList.toggle("toggled"); };

    function addKategoriInput() {
        const container = document.getElementById('inputContainer');
        const jumlahInput = container.querySelectorAll('.input-group').length;
        if (jumlahInput >= 5) {
            Swal.fire({ icon: 'warning', title: 'Batas Maksimal', text: 'Maksimal 5 kategori sekaligus.', toast: true, position: 'top-end', showConfirmButton: false, timer: 3000 });
            return;
        }
        const div = document.createElement('div');
        div.className = 'input-group mb-2';
        div.innerHTML = `<input type="text" name="nama_kategori[]" class="form-control" placeholder="Input kategori lainnya..." required><button type="button" class="btn btn-outline-danger" onclick="this.parentElement.remove()"><i class="bi bi-trash"></i></button>`;
        container.appendChild(div);
        div.querySelector('input').focus();
    }

    // --- FUNGSI AJAX JSON LIVE SEARCH ---
    $(document).ready(function() {

        function fetch_data() {
            var search = $('#searchInput').val();
            var sort = $('#sortSelect').val();

            $('#loadingSpinner').show();

            $.ajax({
                url: "{{ route('admin.kategori.index') }}",
                method: 'GET',
                data: { search: search, sort: sort },
                dataType: 'json', // PENTING: Minta Data JSON
                success: function(data) {
                    let html = '';
                    if(data.length > 0) {
                        data.forEach((kategori, index) => {
                            // Logic Badge Warna
                            let badgeClass = kategori.bukus_count > 0 ? 'bg-success' : 'bg-secondary';
                            html += `
                            <tr>
                                <td class="ps-4">${index + 1}</td>
                                <td><div class="fw-bold text-dark">${kategori.nama_kategori}</div></td>
                                <td>
                                    <span class="badge ${badgeClass} bg-opacity-10 text-dark border px-3 py-2 rounded-pill">
                                        ${kategori.bukus_count} Buku
                                    </span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href="/admin/kategori/${kategori.id}" class="btn btn-sm btn-light border text-info"><i class="bi bi-eye-fill"></i></a>
                                        <button class="btn btn-sm btn-light border text-warning btn-edit"
                                            data-id="${kategori.id}"
                                            data-nama="${kategori.nama_kategori}"
                                            data-bs-toggle="modal"
                                            data-bs-target="#modalEdit">
                                            <i class="bi bi-pencil-fill"></i>
                                        </button>
                                        <form id="delete-form-${kategori.id}" action="/admin/kategori/${kategori.id}" method="POST" style="display:inline;">
                                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                            <input type="hidden" name="_method" value="DELETE">
                                            <button type="button" class="btn btn-sm btn-light border text-danger" onclick="confirmDelete('${kategori.id}')">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            `;
                        });
                    } else {
                        html = `<tr><td colspan="4" class="text-center py-5 text-muted"><i class="bi bi-folder-x fs-1 d-block mb-2 opacity-25"></i> Data tidak ditemukan.</td></tr>`;
                    }

                    $('#tableBody').html(html);
                    $('#loadingSpinner').hide();
                    bindEditButtons(); // Pasang ulang event listener tombol edit
                },
                error: function(xhr) {
                    console.log(xhr);
                    $('#loadingSpinner').hide();
                }
            });
        }

        let debounceTimer;
        $('#searchInput').on('keyup', function() {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(fetch_data, 300);
        });

        $('#sortSelect').on('change', function() {
            fetch_data();
        });

        // Binding tombol edit untuk data awal (Page Load)
        bindEditButtons();
    });

    // Fungsi untuk mengaktifkan tombol edit (karena elemen berubah dinamis)
    function bindEditButtons() {
        $('.btn-edit').off('click').on('click', function() {
            var id = $(this).data('id');
            var nama = $(this).data('nama');
            $('#editNamaKategori').val(nama);
            $('#formEdit').attr('action', '/admin/kategori/' + id);
        });
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Hapus Kategori?', text: "Data akan dihapus permanen.", icon: 'warning',
            showCancelButton: true, confirmButtonText: 'Ya, Hapus!', confirmButtonColor: '#ef4444'
        }).then((result) => { if (result.isConfirmed) document.getElementById('delete-form-' + id).submit(); });
    }
</script>
</body>
</html>
