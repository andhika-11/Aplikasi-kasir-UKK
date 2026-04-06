<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Peminjaman - Admin Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        /* --- PALET STRICTLY MINIMALIST --- */
        :root {
            --bs-body-bg: #F7FAFC;       /* Background Halaman: Abu sangat muda */
            --bs-body-color: #1A202C;    /* Teks Utama: Deep Navy */
            --primary-navy: #1A202C;     /* Aksen Gelap */
            --accent-indigo: #667EEA;    /* Warna Utama: Soft Indigo */
            --border-color: #E2E8F0;     /* Border Tipis */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
        }

        /* Card Style */
        .card {
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            background-color: #FFFFFF;
        }
        .card-header {
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--border-color);
            padding: 1.5rem;
            border-radius: 12px 12px 0 0 !important;
        }

        /* Inputs & Labels */
        .form-label {
            color: var(--primary-navy);
            font-size: 0.9rem;
            margin-bottom: 0.4rem;
        }
        .form-control, .form-select {
            border-color: var(--border-color);
            padding: 0.6rem 0.8rem;
            font-size: 0.95rem;
            border-radius: 6px;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent-indigo);
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        .form-control[readonly] {
            background-color: #F8FAFC;
            color: #718096;
            border-style: dashed;
            cursor: not-allowed;
        }

        /* Buttons */
        .btn-primary {
            background-color: var(--accent-indigo);
            border-color: var(--accent-indigo);
            font-weight: 500;
        }
        .btn-primary:hover {
            background-color: #5a67d8;
            border-color: #5a67d8;
        }
        .btn-light {
            background-color: #FFFFFF;
            border-color: var(--border-color);
            color: #718096;
        }
        .btn-light:hover {
            background-color: #F7FAFC;
            color: var(--primary-navy);
        }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5">
        <div class="card mx-auto" style="max-width: 700px;">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold" style="color: var(--primary-navy);">
                    <i class="bi bi-pencil-square me-2" style="color: var(--accent-indigo);"></i>Edit Transaksi Peminjaman
                </h5>
                <span class="badge bg-light text-secondary border">ID: {{ $peminjaman->id }}</span>
            </div>
            <div class="card-body p-4 p-md-5">

                @if ($errors->any())
                    <div class="alert alert-danger border-0 shadow-sm mb-4" style="background-color: #FFF5F5; color: #C53030;">
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-exclamation-circle-fill me-2"></i> <strong>Terjadi Kesalahan!</strong>
                        </div>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.peminjaman.update', $peminjaman->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        <div class="col-12">
                            <label class="form-label fw-bold">Anggota Peminjam</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-person"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0"
                                       value="{{ $peminjaman->anggota->nis }} - {{ $peminjaman->anggota->nama_anggota }}"
                                       readonly>
                            </div>
                            <input type="hidden" name="id_anggota" value="{{ $peminjaman->id_anggota }}">
                            <div class="form-text text-muted small mt-1">
                                <i class="bi bi-lock-fill me-1"></i> Peminjam tidak dapat di edit.
                            </div>
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-bold">Buku yang Dipinjam</label>
                            <div class="input-group">
                                <span class="input-group-text bg-white border-end-0 text-muted"><i class="bi bi-book"></i></span>
                                <input type="text" class="form-control border-start-0 ps-0"
                                       value="{{ $peminjaman->buku->judul ?? 'Judul Tidak Ditemukan' }}"
                                       readonly>
                            </div>
                            <input type="hidden" name="id_buku" value="{{ $peminjaman->id_buku }}">
                            <div class="form-text text-muted small mt-1">
                                <i class="bi bi-lock-fill me-1"></i> Buku tidak dapat diubah saat mode edit.
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tanggal Pinjam</label>
                            <input type="date" class="form-control" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ $peminjaman->tanggal_pinjam }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold">Tenggat Kembali</label>
                            <input type="date" class="form-control" name="tanggal_kembali" id="tanggal_kembali" value="{{ $peminjaman->tanggal_kembali }}" required>
                        </div>
                    </div>

                    <div class="mt-5 pt-3 border-top d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-light px-4">Batal</a>
                        <button type="submit" class="btn btn-primary px-4 shadow-sm"><i class="bi bi-check-lg me-2"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function() {
            // Otomatis update tenggat jika tanggal pinjam diubah
            $('#tanggal_pinjam').on('change', function() {
                var pinjamDate = new Date($(this).val());
                if(!isNaN(pinjamDate.getTime())) {
                    pinjamDate.setDate(pinjamDate.getDate() + 7); // Default +7 hari
                    var day = ("0" + pinjamDate.getDate()).slice(-2);
                    var month = ("0" + (pinjamDate.getMonth() + 1)).slice(-2);
                    var returnDate = pinjamDate.getFullYear()+"-"+(month)+"-"+(day);
                    $('#tanggal_kembali').val(returnDate);
                }
            });
        });
    </script>
</body>
</html>
