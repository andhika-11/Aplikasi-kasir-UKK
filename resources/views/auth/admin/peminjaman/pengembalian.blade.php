<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pengembalian - Admin Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; }
        #wrapper { display: flex; width: 100%; min-height: 100vh; overflow: hidden; }
        #sidebar-wrapper { min-width: 260px; max-width: 260px; background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%); color: white; min-height: 100vh; transition: margin 0.25s ease-out; }
        #wrapper.toggled #sidebar-wrapper { margin-left: -260px; }
        @media (max-width: 768px) { #sidebar-wrapper { margin-left: -260px; } #wrapper.toggled #sidebar-wrapper { margin-left: 0; } }
        #page-content-wrapper { flex-grow: 1; transition: all 0.25s ease-out; }

        td { vertical-align: middle; font-size: 0.9rem; }

        /* Style untuk gambar buku kecil di tabel */
        .book-cover-sm {
            width: 40px;
            height: 60px;
            object-fit: cover;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            border: 1px solid #dee2e6;
        }

        /* Placeholder jika tidak ada cover */
        .book-cover-placeholder {
            width: 40px;
            height: 60px;
            background-color: #e9ecef;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #adb5bd;
            border: 1px solid #dee2e6;
        }

        /* --- Pagination Style --- */
        .pagination-container {
            padding: 15px 20px;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: flex-end;
            align-items: center;
            gap: 10px;
            background-color: #fff;
            border-bottom-left-radius: 1rem;
            border-bottom-right-radius: 1rem;
        }
        .page-info {
            font-size: 0.9rem;
            color: #6c757d;
            margin-right: 10px;
            font-weight: 500;
        }

        /* Styling tambahan untuk input group agar lebih rapi */
        .input-group-text { font-size: 0.85rem; }
        .form-control { font-size: 0.9rem; }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        @include('layouts.sidebar')

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 py-3 border-bottom shadow-sm">
                <div class="d-flex align-items-center w-100">
                    <button class="btn btn-light me-3 shadow-sm border" id="menu-toggle">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <h5 class="mb-0 fw-bold text-secondary">Data Pengembalian</h5>
                </div>
            </nav>

            <div class="container-fluid p-4">

                {{-- Judul Halaman --}}
                <div class="mb-4">
                    <h4 class="fw-bold text-dark mb-1">Riwayat Pengembalian</h4>
                    <small class="text-muted">Arsip buku yang sudah dikembalikan siswa.</small>
                </div>

                {{-- KOTAK FILTER & PENCARIAN (Sudah dirapikan menggunakan Grid System) --}}
                <div class="card border-0 shadow-sm rounded-4 mb-4 bg-white">
                    <div class="card-body p-3">
                        <div class="row g-3 align-items-center">
                            {{-- Filter Tanggal Pinjam --}}
                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-light border-end-0 text-muted" title="Tanggal Pinjam">
                                        <i class="bi bi-calendar-event me-1"></i> Pinjam
                                    </span>
                                    <input type="date" id="searchTglPinjam" class="form-control border-start-0 bg-light">
                                </div>
                            </div>

                            {{-- Filter Tanggal Kembali --}}
                            <div class="col-12 col-md-6 col-lg-3">
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-light border-end-0 text-muted" title="Tanggal Dikembalikan">
                                        <i class="bi bi-calendar-check me-1"></i> Balik
                                    </span>
                                    <input type="date" id="searchTglKembali" class="form-control border-start-0 bg-light">
                                </div>
                            </div>

                            {{-- Pencarian Nama/Judul --}}
                            <div class="col-12 col-md-8 col-lg-4">
                                <div class="input-group shadow-sm">
                                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                                    <input type="text" id="searchInput" class="form-control border-start-0 bg-light ps-0" placeholder="Cari Nama Anggota / Judul Buku...">
                                </div>
                            </div>

                            {{-- Tombol Reset --}}
                            <div class="col-12 col-md-4 col-lg-2 text-end">
                                <button type="button" class="btn btn-light border shadow-sm w-100" id="btnResetFilter" title="Reset Semua Filter">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TABEL DATA --}}
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="tabelPengembalian">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4" width="5%">No</th>
                                        <th>Cover</th>
                                        <th>Peminjam</th>
                                        <th>Judul Buku</th>
                                        <th>Tgl Pinjam</th>
                                        <th>Tgl Dikembalikan</th>
                                        <th>Denda</th>
                                        <th class="text-end pe-4">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {{-- Loop Data dari Tabel Pengembalian --}}
                                    @forelse($peminjaman as $item)
                                    <tr class="data-row">
                                        <td class="ps-4">{{ $loop->iteration }}</td>

                                        {{-- KOLOM GAMBAR BUKU --}}
                                        <td>
                                            @if($item->buku && $item->buku->cover)
                                                <img src="{{ asset('storage/' . str_replace('public/', '', $item->buku->cover)) }}"
                                                     class="book-cover-sm"
                                                     alt="Cover">
                                            @else
                                                <div class="book-cover-placeholder">
                                                    <i class="bi bi-book-fill fs-5"></i>
                                                </div>
                                            @endif
                                        </td>

                                        <td class="searchable-anggota">
                                            <div class="fw-bold">{{ $item->anggota->nama_anggota ?? 'Anggota Terhapus' }}</div>
                                            <small class="text-muted">{{ $item->anggota->nis ?? '-' }}</small>
                                        </td>
                                        <td class="searchable-buku">{{ $item->buku->judul ?? 'Buku Terhapus' }}</td>

                                        {{-- Tanggal Pinjam dg Data Atribut --}}
                                        <td class="searchable-tglpinjam" data-realdate="{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('Y-m-d') }}">
                                            {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}
                                        </td>

                                        {{-- Tanggal Dikembalikan dg Data Atribut --}}
                                        <td class="searchable-tglkembali" data-realdate="{{ \Carbon\Carbon::parse($item->tanggal_dikembalikan)->format('Y-m-d') }}">
                                            <span class="text-primary fw-medium">
                                                {{ \Carbon\Carbon::parse($item->tanggal_dikembalikan)->format('d/m/Y') }}
                                            </span>
                                        </td>

                                        {{-- KOLOM DENDA --}}
                                        <td>
                                            @if($item->denda > 0)
                                                <span class="text-danger fw-bold">Rp {{ number_format($item->denda, 0, ',', '.') }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>

                                        {{-- STATUS (Badge) --}}
                                        <td class="text-end pe-4">
                                            @if($item->denda > 0)
                                                <span class="badge bg-danger bg-opacity-10 text-danger px-3 border border-danger">Terlambat</span>
                                            @else
                                                <span class="badge bg-success bg-opacity-10 text-success px-3 border border-success">Tepat Waktu</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @empty
                                    <tr id="noDataRowDefault">
                                        <td colspan="8" class="text-center py-5 text-muted">Belum ada data pengembalian.</td>
                                    </tr>
                                    @endforelse

                                    {{-- Row untuk Pesan "Data Tidak Ditemukan" dari Filter JS --}}
                                    <tr id="noDataRowFilter" style="display: none;">
                                        <td colspan="8" class="text-center py-5 text-muted">
                                            <i class="bi bi-search fs-3 d-block mb-2 opacity-50"></i>
                                            Data yang Anda cari tidak ditemukan.
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- KOTAK KONTROL PAGINATION --}}
                    <div class="pagination-container" id="paginationControls" style="display: none;">
                        <span class="page-info" id="pageInfo">Halaman 1</span>
                        <div class="btn-group">
                            <button class="btn btn-sm btn-outline-secondary" id="btnPrev" onclick="changePage(-1)">
                                <i class="bi bi-chevron-left"></i> Sebelumnya
                            </button>
                            <button class="btn btn-sm btn-outline-secondary" id="btnNext" onclick="changePage(1)">
                                Selanjutnya <i class="bi bi-chevron-right"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        // Toggle Sidebar
        var el = document.getElementById("wrapper");
        var toggleButton = document.getElementById("menu-toggle");
        if (toggleButton) {
            toggleButton.onclick = function () { el.classList.toggle("toggled"); };
        }

        // --- SEARCH & PAGINATION LOGIC ---
        const rowsPerPage = 10;
        let currentPage = 1;
        let allRows = [];

        document.addEventListener('DOMContentLoaded', function() {
            const dataRows = Array.from(document.querySelectorAll('.data-row'));
            allRows = dataRows;

            // Inisialisasi awal
            processTable();

            // Event Listeners untuk Filter
            document.getElementById('searchInput').addEventListener('keyup', resetAndProcess);
            document.getElementById('searchTglPinjam').addEventListener('change', resetAndProcess);
            document.getElementById('searchTglKembali').addEventListener('change', resetAndProcess);

            // Event Listener untuk Tombol Reset
            document.getElementById('btnResetFilter').addEventListener('click', function() {
                document.getElementById('searchInput').value = '';
                document.getElementById('searchTglPinjam').value = '';
                document.getElementById('searchTglKembali').value = '';
                resetAndProcess();
            });
        });

        function resetAndProcess() {
            currentPage = 1;
            processTable();
        }

        function processTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const searchPinjam = document.getElementById('searchTglPinjam').value;
            const searchKembali = document.getElementById('searchTglKembali').value;

            const tbody = document.querySelector('tbody');
            const noDataRowFilter = document.getElementById('noDataRowFilter');

            // 1. Filter Data
            let filteredRows = allRows.filter(row => {
                const p = row.querySelector('.searchable-anggota').innerText.toLowerCase();
                const b = row.querySelector('.searchable-buku').innerText.toLowerCase();
                const tPinjam = row.querySelector('.searchable-tglpinjam').getAttribute('data-realdate');
                const tKembali = row.querySelector('.searchable-tglkembali').getAttribute('data-realdate');

                // Logika Kecocokan
                const matchText = p.includes(searchTerm) || b.includes(searchTerm);
                const matchPinjam = searchPinjam === '' || tPinjam === searchPinjam;
                const matchKembali = searchKembali === '' || tKembali === searchKembali;

                // Harus lolos semua kriteria filter yang diisi
                return matchText && matchPinjam && matchKembali;
            });

            // 2. Sembunyikan Semua
            allRows.forEach(row => row.style.display = 'none');

            // 3. Tampilkan Hasil atau Pesan Kosong
            if (filteredRows.length === 0 && allRows.length > 0) {
                noDataRowFilter.style.display = '';
                document.getElementById('paginationControls').style.display = 'none';
            } else {
                noDataRowFilter.style.display = 'none';
                filteredRows.forEach(row => tbody.appendChild(row));
                updatePaginationDisplay(filteredRows);
            }
        }

        function updatePaginationDisplay(rowsToShow) {
            const totalRows = rowsToShow.length;
            const totalPages = Math.ceil(totalRows / rowsPerPage);
            const paginationControls = document.getElementById('paginationControls');

            if (totalPages > 1) {
                paginationControls.style.display = 'flex';
            } else {
                paginationControls.style.display = 'none';
            }

            const startIndex = (currentPage - 1) * rowsPerPage;
            const endIndex = startIndex + rowsPerPage;

            rowsToShow.forEach((row, index) => {
                if (index >= startIndex && index < endIndex) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });

            document.getElementById('pageInfo').innerText = `Halaman ${currentPage} dari ${totalPages}`;
            document.getElementById('btnPrev').disabled = (currentPage === 1);
            document.getElementById('btnNext').disabled = (currentPage === totalPages);

            paginationControls.setAttribute('data-total-pages', totalPages);
        }

        function changePage(direction) {
            const totalPages = parseInt(document.getElementById('paginationControls').getAttribute('data-total-pages'));
            if (direction === -1 && currentPage > 1) currentPage--;
            else if (direction === 1 && currentPage < totalPages) currentPage++;
            processTable();
        }
    </script>
</body>
</html>
