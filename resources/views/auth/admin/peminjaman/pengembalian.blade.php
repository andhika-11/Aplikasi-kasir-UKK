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
        #page-content-wrapper { flex-grow: 1; }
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
    </style>
</head>
<body>
    <div class="d-flex" id="wrapper">
        @include('layouts.sidebar')

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 py-3 border-bottom shadow-sm">
                <h5 class="mb-0 fw-bold text-secondary">Data Pengembalian</h5>
            </nav>

            <div class="container-fluid p-4">

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h4 class="fw-bold text-dark mb-1">Riwayat Pengembalian</h4>
                        <small class="text-muted">Arsip buku yang sudah dikembalikan siswa.</small>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-4" width="5%">No</th>
                                        <th>Cover</th> {{-- KOLOM BARU --}}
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
                                    <tr>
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

                                        <td>
                                            <div class="fw-bold">{{ $item->anggota->nama_anggota ?? 'Anggota Terhapus' }}</div>
                                            <small class="text-muted">{{ $item->anggota->nis ?? '-' }}</small>
                                        </td>
                                        <td>{{ $item->buku->judul ?? 'Buku Terhapus' }}</td>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d/m/Y') }}</td>

                                        {{-- TANGGAL REALISASI KEMBALI --}}
                                        <td>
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
                                    <tr>
                                        <td colspan="8" class="text-center py-5 text-muted">Belum ada data pengembalian.</td>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
