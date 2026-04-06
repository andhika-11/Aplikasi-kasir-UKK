<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; background-color: #f1f5f9; } /* Sedikit digelapkan agar card putih lebih menonjol */
        #wrapper { display: flex; width: 100%; align-items: stretch; transition: all 0.3s; }
        #sidebar-wrapper { min-width: 260px; max-width: 260px; background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%); color: white; transition: all 0.3s; display: flex; flex-direction: column; min-height: 100vh; }
        .sidebar-profile { padding: 2rem 1.5rem; text-align: center; background-color: rgba(0, 0, 0, 0.05); border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
        .avatar-circle { width: 70px; height: 70px; background-color: rgba(255, 255, 255, 0.2); border-radius: 50%; margin: 0 auto 0.8rem auto; display: flex; justify-content: center; align-items: center; color: #fff; font-size: 2rem; border: 2px solid rgba(255,255,255,0.3); }
        .list-group-item { background-color: transparent; color: rgba(255, 255, 255, 0.85); border: none; padding: 12px 25px; font-weight: 500; font-size: 0.95rem; transition: all 0.2s; display: flex; justify-content: space-between; align-items: center; text-decoration: none; cursor: pointer; }
        .list-group-item:hover { background-color: rgba(255, 255, 255, 0.1); color: white; }
        .list-group-item.active { background-color: rgba(255, 255, 255, 0.2); color: white; font-weight: 600; border-left: 4px solid #fff; }
        .submenu-link { padding-left: 3.5rem; font-size: 0.9rem; background-color: rgba(0, 0, 0, 0.15); color: rgba(255, 255, 255, 0.7) !important; }
        .logout-container { margin-top: auto; padding: 1.5rem; }
        .btn-logout { width: 100%; background-color: rgba(255, 255, 255, 0.1); color: white; border: 1px solid rgba(255,255,255,0.1); padding: 10px; border-radius: 8px; transition: all 0.2s; text-align: left; display: flex; gap: 10px; align-items: center; }
        .btn-logout:hover { background-color: #ef4444; border-color: #ef4444; }
        #page-content-wrapper { width: 100%; flex-grow: 1; }
        .navbar-light { background-color: white !important; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
        .stat-card { background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 15px; transition: transform 0.2s; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); }
        .stat-icon { font-size: 2.2rem; opacity: 0.8; }

        /* Tambahan: Kotak untuk Grafik agar lebih menonjol */
        .chart-container-wrapper {
            background-color: #f8fafc; /* Warna abu-abu sangat muda/kebiruan */
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 1.5rem;
        }

        @media (max-width: 768px) { #sidebar-wrapper { margin-left: -260px; } #wrapper.toggled #sidebar-wrapper { margin-left: 0; } }
    </style>
</head>

<body>
    <div class="d-flex" id="wrapper">
        @include('layouts.sidebar')
        <div id="page-content-wrapper">

            <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 py-3 border-bottom sticky-top">
                <div class="container-fluid">
                    <button class="btn btn-light me-3 d-md-none" id="menu-toggle">
                        <i class="bi bi-list"></i>
                    </button>
                    <h4 class="mb-0 fw-semibold text-secondary">Dashboard Overview</h4>
                    <div class="ms-auto d-flex align-items-center">
                         <div class="me-3 text-end d-none d-md-block">
                            <h6 class="mb-0 fw-bold">{{ Auth::guard('admin')->user()->nama_lengkap ?? 'Admin' }}</h6>
                            <small class="text-muted">Administrator</small>
                        </div>
                        <div class="rounded-circle bg-light border d-flex justify-content-center align-items-center" style="width: 40px; height: 40px;">
                            <i class="bi bi-person-fill text-secondary fs-4"></i>
                        </div>
                    </div>
                </div>
            </nav>

            <div class="container-fluid p-4">

                {{-- KOTAK STATISTIK ATAS --}}
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="card stat-card p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold text-secondary mb-0">Jumlah Buku</h5>
                                <div class="rounded p-2 bg-primary bg-opacity-10"><i class="bi bi-book-half stat-icon text-primary"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0">{{ $totalBuku }} <small class="fs-6 text-muted fw-normal">Judul</small></h2>
                            <small class="text-muted mt-2 d-block">Total koleksi perpustakaan</small>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card stat-card p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold text-secondary mb-0">Buku Dipinjam</h5>
                                <div class="rounded p-2 bg-warning bg-opacity-10"><i class="bi bi-box-arrow-right stat-icon text-warning"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0">{{ $bukuDipinjam }} <small class="fs-6 text-muted fw-normal">Buku</small></h2>
                            <small class="text-muted mt-2 d-block">Sedang berada di luar</small>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card stat-card p-4 h-100">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold text-secondary mb-0">Buku Dikembalikan</h5>
                                <div class="rounded p-2 bg-success bg-opacity-10"><i class="bi bi-box-arrow-in-left stat-icon text-success"></i></div>
                            </div>
                            <h2 class="fw-bold mb-0">{{ $bukuDikembalikanHariIni }} <small class="fs-6 text-muted fw-normal">Hari Ini</small></h2>
                            <small class="text-muted mt-2 d-block">Transaksi pengembalian hari ini</small>
                        </div>
                    </div>
                </div>

                {{-- GRAFIK TRANSAKSI --}}
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm p-4 rounded-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-bar-chart-line-fill text-primary me-2"></i> Statistik Transaksi</h5>
                                <select id="chartFilter" class="form-select w-auto shadow-sm border-secondary-subtle" onchange="updateChart()">
                                    <option value="harian">7 Hari Terakhir (Harian)</option>
                                    <option value="mingguan">Bulan Ini (Mingguan)</option>
                                    <option value="bulanan">Tahun Ini (Bulanan)</option>
                                </select>
                            </div>
                            <div class="chart-container-wrapper shadow-sm">
                                <div style="height: 350px; width: 100%;">
                                    <canvas id="transaksiChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- TABEL AKTIVITAS TERBARU --}}
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm p-4 rounded-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-clock-history text-primary me-2"></i> Aktivitas Transaksi Terbaru</h5>
                                <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-sm btn-outline-primary px-3 rounded-pill fw-medium">Lihat Semua</a>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle border-top">
                                    <thead class="table-light text-secondary">
                                        <tr>
                                            <th class="py-3">Peminjam</th>
                                            <th class="py-3">Buku</th>
                                            <th class="py-3">Status</th>
                                            <th class="py-3">Tanggal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($riwayatTerbaru as $item)
                                        <tr>
                                            <td class="py-3">
                                                <div class="fw-bold text-dark">{{ $item->anggota->nama_anggota ?? 'User Terhapus' }}</div>
                                                <small class="text-muted">{{ $item->anggota->nis ?? '-' }}</small>
                                            </td>
                                            <td class="py-3">{{ $item->buku->judul ?? 'Buku Terhapus' }}</td>
                                            <td class="py-3">
                                                @if($item->status_peminjaman == 'Dipinjam')
                                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Dipinjam</span>
                                                @elseif($item->status_peminjaman == 'Kembali')
                                                    <span class="badge bg-success px-3 py-2 rounded-pill">Kembali</span>
                                                @else
                                                    <span class="badge bg-danger px-3 py-2 rounded-pill">Terlambat</span>
                                                @endif
                                            </td>
                                            <td class="py-3">
                                                @if($item->status_peminjaman == 'Dipinjam')
                                                    <small class="text-muted"><i class="bi bi-calendar-minus me-1"></i> Pinjam: {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}</small>
                                                @else
                                                    <small class="text-success fw-medium"><i class="bi bi-calendar-check me-1"></i> Balik: {{ \Carbon\Carbon::parse($item->tanggal_pengembalian)->format('d M Y') }}</small>
                                                @endif
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center py-5 text-muted">
                                                <i class="bi bi-folder-x fs-1 d-block mb-2"></i> Belum ada aktivitas transaksi.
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
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Sidebar Toggle
        var el = document.getElementById("wrapper");
        var toggleButton = document.getElementById("menu-toggle");
        toggleButton.onclick = function () {
            el.classList.toggle("toggled");
        };

        // ==========================================
        // LOGIKA GRAFIK CHART.JS
        // ==========================================

        const dataHarian = {
            labels: {!! json_encode($labelHarian) !!},
            pinjam: {!! json_encode($dataPinjamHarian) !!},
            kembali: {!! json_encode($dataKembaliHarian) !!}
        };

        const dataMingguan = {
            labels: {!! json_encode($labelMingguan) !!},
            pinjam: {!! json_encode($dataPinjamMingguan) !!},
            kembali: {!! json_encode($dataKembaliMingguan) !!}
        };

        const dataBulanan = {
            labels: {!! json_encode($labelBulanan) !!},
            pinjam: {!! json_encode($dataPinjamBulanan) !!},
            kembali: {!! json_encode($dataKembaliBulanan) !!}
        };

        const ctx = document.getElementById('transaksiChart').getContext('2d');
        let transaksiChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: dataHarian.labels,
                datasets: [
                    {
                        label: 'Buku Dipinjam',
                        data: dataHarian.pinjam,
                        backgroundColor: 'rgba(59, 130, 246, 0.85)', // Biru (Lebih tegas)
                        borderColor: '#2563eb',
                        borderWidth: 2,
                        borderRadius: 6, // Ujung batang melengkung
                        barPercentage: 0.6, // Ketebalan batang
                        categoryPercentage: 0.8
                    },
                    {
                        label: 'Buku Dikembalikan',
                        data: dataHarian.kembali,
                        backgroundColor: 'rgba(16, 185, 129, 0.85)', // Hijau Emerald (Lebih tegas)
                        borderColor: '#059669',
                        borderWidth: 2,
                        borderRadius: 6,
                        barPercentage: 0.6,
                        categoryPercentage: 0.8
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { precision: 0 },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)', // Garis mendatar sangat tipis
                            drawBorder: false
                        }
                    },
                    x: {
                        grid: {
                            display: false // Menghilangkan garis vertikal di background
                        }
                    }
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                            padding: 20,
                            font: {
                                family: "'Poppins', sans-serif",
                                size: 13
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        titleFont: { family: "'Poppins', sans-serif", size: 14 },
                        bodyFont: { family: "'Poppins', sans-serif", size: 13 },
                        padding: 12,
                        cornerRadius: 8
                    }
                }
            }
        });

        // Fungsi Update Chart
        function updateChart() {
            const filter = document.getElementById('chartFilter').value;
            let newData = {};

            if (filter === 'harian') {
                newData = dataHarian;
            } else if (filter === 'mingguan') {
                newData = dataMingguan;
            } else if (filter === 'bulanan') {
                newData = dataBulanan;
            }

            transaksiChart.data.labels = newData.labels;
            transaksiChart.data.datasets[0].data = newData.pinjam;
            transaksiChart.data.datasets[1].data = newData.kembali;
            transaksiChart.update();
        }
    </script>
</body>
</html>
