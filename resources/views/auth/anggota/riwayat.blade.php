<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Peminjaman</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-primary mb-4 shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('member.dashboard') }}">
                <i class="bi bi-arrow-left me-2"></i> Kembali ke Dashboard
            </a>
        </div>
    </nav>

    <div class="container pb-5">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold text-primary"><i class="bi bi-clock-history me-2"></i> Riwayat Peminjaman Buku</h5>
                <span class="badge bg-primary rounded-pill">{{ count($riwayat) }} Transaksi</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 text-center">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th class="text-start">Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Tenggat</th>
                                <th>Sisa Waktu</th> <th>Status</th>
                                <th>Tgl Kembali</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($riwayat as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="text-start">
                                    <div class="d-flex align-items-center">
                                        @if($item->buku && $item->buku->cover)
                                            <img src="{{ asset('storage/' . $item->buku->cover) }}" class="rounded shadow-sm me-3" style="width: 40px; height: 60px; object-fit: cover;">
                                        @else
                                            <div class="rounded bg-light d-flex align-items-center justify-content-center me-3 border" style="width: 40px; height: 60px;">
                                                <i class="bi bi-book text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-bold text-dark">{{ $item->buku->judul ?? 'Buku Terhapus' }}</div>
                                            <small class="text-muted">{{ $item->buku->penulis ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</td>

                                <td>
                                    {{ \Carbon\Carbon::parse($item->tanggal_kembali)->format('d M Y') }}
                                </td>

                                <td>
                                    @if($item->status_peminjaman == 'Dipinjam')
                                        @php
                                            $tenggat = \Carbon\Carbon::parse($item->tanggal_kembali)->startOfDay();
                                            $sekarang = \Carbon\Carbon::now()->startOfDay();
                                            $selisih = $sekarang->diffInDays($tenggat, false); // false agar bisa negatif
                                        @endphp

                                        @if($selisih > 0)
                                            <span class="badge bg-info text-dark">
                                                <i class="bi bi-hourglass-split me-1"></i> {{ $selisih }} Hari Lagi
                                            </span>
                                        @elseif($selisih == 0)
                                            <span class="badge bg-warning text-dark">
                                                <i class="bi bi-exclamation-circle me-1"></i> Hari Ini
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="bi bi-alarm me-1"></i> Telat {{ abs($selisih) }} Hari
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted small"><i class="bi bi-check-all"></i> Selesai</span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->status_peminjaman == 'Dipinjam')
                                        <span class="badge bg-warning text-dark">Sedang Dipinjam</span>
                                    @elseif($item->status_peminjaman == 'Kembali')
                                        <span class="badge bg-success">Sudah Kembali</span>
                                    @else
                                        <span class="badge bg-danger">{{ $item->status_peminjaman }}</span>
                                    @endif
                                </td>

                                <td>
                                    @if($item->tanggal_pengembalian)
                                        {{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d M Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="py-5 text-muted"> <i class="bi bi-emoji-frown fs-1 d-block mb-2"></i>
                                    Belum ada riwayat peminjaman.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
