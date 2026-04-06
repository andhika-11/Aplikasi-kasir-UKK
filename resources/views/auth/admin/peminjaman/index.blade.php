<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Aktif - Admin Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f3f4f6; }
        #wrapper { display: flex; width: 100%; min-height: 100vh; overflow: hidden; }
        #sidebar-wrapper { min-width: 260px; max-width: 260px; background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%); color: white; min-height: 100vh; transition: margin 0.25s ease-out; }
        #wrapper.toggled #sidebar-wrapper { margin-left: -260px; }
        @media (max-width: 768px) { #sidebar-wrapper { margin-left: -260px; } #wrapper.toggled #sidebar-wrapper { margin-left: 0; } }
        #page-content-wrapper { flex-grow: 1; transition: all 0.25s ease-out; }
        td { vertical-align: middle; font-size: 0.9rem; }
        .pagination-container { padding: 15px 20px; border-top: 1px solid #eee; display: flex; justify-content: flex-end; align-items: center; gap: 10px; }
        .page-info { font-size: 0.9rem; color: #6c757d; margin-right: 10px; }
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        @include('layouts.sidebar')

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 py-3 border-bottom shadow-sm">
                <div class="d-flex align-items-center w-100">
                    <button class="btn btn-light me-3 shadow-sm border" id="menu-toggle"><i class="bi bi-list fs-5"></i></button>
                    <h5 class="mb-0 fw-bold text-secondary">Transaksi Peminjaman</h5>
                </div>
            </nav>

            <div class="container-fluid p-4">
                {{-- Alert Sukses --}}
                @if(session('success'))
                    <div id="success-alert" class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    <script>
                        setTimeout(function() {
                            var alertElement = document.getElementById('success-alert');
                            if (alertElement) {
                                alertElement.classList.remove('show');
                                setTimeout(function() { alertElement.remove(); }, 500);
                            }
                        }, 3000);
                    </script>
                @endif

                {{-- Alert Error --}}
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                {{-- Header & Search --}}
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
                    <div>
                        <h4 class="fw-bold text-dark mb-1">Sedang Dipinjam</h4>
                        <small class="text-muted">Daftar buku yang belum dikembalikan.</small>
                    </div>

                    <div class="d-flex gap-2">
                        {{-- Search Input --}}
                        <div class="input-group shadow-sm" style="width: 250px;">
                            <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" id="searchInput" class="form-control border-start-0 ps-0" placeholder="Cari Nama/Buku...">
                        </div>

                        <a href="{{ route('admin.peminjaman.create') }}" class="btn btn-primary shadow-sm">
                            <i class="bi bi-plus-lg me-2"></i> Transaksi Baru
                        </a>
                    </div>
                </div>

                {{-- Tabel Data --}}
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="tabelPeminjaman">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4">No</th>
                                        <th>Peminjam</th>
                                        <th>Buku</th>
                                        <th>Tgl Pinjam</th>
                                        <th>Batas pinjam</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($peminjaman as $item)
                                    <tr class="data-row">
                                        <td class="ps-4">{{ $loop->iteration }}</td>
                                        <td class="searchable-anggota">
                                            <div class="fw-bold text-dark">{{ $item->anggota->nama_anggota }}</div>
                                            <small class="text-muted">{{ $item->anggota->nis ?? '-' }}</small>
                                        </td>
                                        <td class="searchable-buku">
                                            {{ $item->buku->judul }}
                                        </td>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>
                                        <td>
                                            {{-- Logic Warna Merah jika Telat --}}
                                            @php
                                                $isOverdue = \Carbon\Carbon::now()->startOfDay()->gt(\Carbon\Carbon::parse($item->tanggal_kembali)->startOfDay());
                                            @endphp
                                            <span class="{{ $isOverdue ? 'text-danger fw-bold' : 'text-dark' }}">
                                                {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d/m/Y') }}
                                            </span>
                                            @if($isOverdue)
                                                <i class="bi bi-exclamation-circle-fill text-danger small ms-1" title="Terlambat"></i>
                                            @endif
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex justify-content-end gap-2">

                                                {{-- TOMBOL KEMBALIKAN (Trigger Pindah Data) --}}
                                                <form action="{{ route('admin.peminjaman.kembalikan', $item->id) }}" method="POST" onsubmit="return confirm('Apakah buku ini sudah dikembalikan? Data akan dipindah ke Riwayat.');">
                                                    @csrf @method('PUT')
                                                    <button type="submit" class="btn btn-sm btn-success text-white shadow-sm" title="Kembalikan Buku">
                                                        <i class="bi bi-check-lg"></i> <span class="d-none d-md-inline">Kembali</span>
                                                    </button>
                                                </form>

                                                {{-- Tombol Edit --}}
                                                <a href="{{ route('admin.peminjaman.edit', $item->id) }}" class="btn btn-sm btn-warning text-white shadow-sm" title="Edit Transaksi">
                                                    <i class="bi bi-pencil"></i>
                                                </a>

                                                {{-- Tombol Hapus --}}
                                                <form action="{{ route('admin.peminjaman.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus data peminjaman ini?');">
                                                    @csrf @method('DELETE')
                                                    <button class="btn btn-sm btn-outline-danger shadow-sm" title="Hapus Data"><i class="bi bi-trash"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr id="noDataRow">
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                                            Tidak ada peminjaman aktif.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    {{-- Pagination Controls --}}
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Sidebar
        var el = document.getElementById("wrapper");
        var toggleButton = document.getElementById("menu-toggle");
        toggleButton.onclick = function () { el.classList.toggle("toggled"); };

        // --- SEARCH & PAGINATION LOGIC ---
        const rowsPerPage = 10;
        let currentPage = 1;
        let allRows = [];

        document.addEventListener('DOMContentLoaded', function() {
            const dataRows = Array.from(document.querySelectorAll('.data-row'));
            allRows = dataRows;
            processTable();

            document.getElementById('searchInput').addEventListener('keyup', function() {
                currentPage = 1;
                processTable();
            });
        });

        function processTable() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const tbody = document.querySelector('tbody');
            const noDataRow = document.getElementById('noDataRow');

            // Filter Rows
            let filteredRows = allRows.filter(row => {
                const p = row.querySelector('.searchable-anggota').innerText.toLowerCase();
                const b = row.querySelector('.searchable-buku').innerText.toLowerCase();
                return p.includes(searchTerm) || b.includes(searchTerm);
            });

            // Hide All First
            allRows.forEach(row => row.style.display = 'none');

            if (filteredRows.length === 0) {
                if(noDataRow) noDataRow.style.display = '';
                document.getElementById('paginationControls').style.display = 'none';
            } else {
                if(noDataRow) noDataRow.style.display = 'none';

                // Re-append filtered rows to maintain order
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

            document.getElementById('paginationControls').setAttribute('data-total-pages', totalPages);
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
