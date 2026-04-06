<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peminjaman - Admin Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <style>
        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; background-color: #f3f4f6; }

        /* Layout Wrapper */
        #wrapper { display: flex; width: 100%; align-items: stretch; overflow: hidden; }

        /* Sidebar Styling (Cadangan) */
        #sidebar-wrapper { min-width: 260px; max-width: 260px; background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%); color: white; min-height: 100vh; transition: margin 0.25s ease-out; }
        #wrapper.toggled #sidebar-wrapper { margin-left: -260px; }
        @media (max-width: 768px) { #sidebar-wrapper { margin-left: -260px; } #wrapper.toggled #sidebar-wrapper { margin-left: 0; } }

        /* Content Styling */
        #page-content-wrapper { width: 100%; flex-grow: 1; transition: all 0.25s ease-out; }
    </style>
</head>
<body>

    <div class="d-flex" id="wrapper">

        @include('layouts.sidebar')

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 py-3 border-bottom">
                <div class="d-flex align-items-center w-100">
                    <button class="btn btn-light me-3 shadow-sm border" id="menu-toggle"><i class="bi bi-list fs-5"></i></button>
                    <h5 class="mb-0 fw-bold text-secondary">Tambah Transaksi</h5>
                </div>
            </nav>

            <div class="container-fluid p-4">
                <div class="card border-0 shadow-sm" style="max-width: 800px; margin: 0 auto;">
                    <div class="card-header bg-white py-3">
                        <h5 class="mb-0 fw-bold">Form Transaksi Peminjaman</h5>
                    </div>
                    <div class="card-body p-4">

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('admin.peminjaman.store') }}" method="POST">
                            @csrf

                            <div class="row g-4">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Pilih Anggota</label>
                                    <select class="form-select select2" name="id_anggota" required>
                                        <option value="" disabled selected>-- Ketik Nama / NIS Anggota --</option>
                                        @foreach($anggotas as $agt)
                                            <option value="{{ $agt->id }}">{{ $agt->nis }} - {{ $agt->nama_anggota }} ({{ $agt->kelas }})</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Pilih Buku (Bisa Lebih Dari Satu)</label>
                                    <select class="form-select select2-multiple" name="id_buku[]" multiple="multiple" required>
                                        @foreach($bukus as $bk)
                                            <option value="{{ $bk->id }}">
                                                {{ $bk->judul }} (Stok: {{ $bk->stok }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="form-text text-muted">
                        
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Tanggal Pinjam</label>
                                    <input type="date" class="form-control" name="tanggal_pinjam" id="tanggal_pinjam" value="{{ date('Y-m-d') }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Estimasi Kembali</label>
                                    <input type="date" class="form-control" name="tanggal_kembali" id="tanggal_kembali" value="{{ date('Y-m-d', strtotime('+7 days')) }}" required>
                                    <small class="text-muted">Otomatis +7 hari, bisa diubah manual.</small>
                                </div>
                            </div>

                            <div class="mt-4 text-end">
                                <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-light border me-2">Batal</a>
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-save me-2"></i> Simpan Transaksi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        // Toggle Sidebar
        var el = document.getElementById("wrapper");
        var toggleButton = document.getElementById("menu-toggle");
        toggleButton.onclick = function () { el.classList.toggle("toggled"); };

        $(document).ready(function() {
            // 1. Select2 Biasa (Untuk Anggota - Single Select)
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Cari Anggota...'
            });

            // 2. Select2 Multiple (Untuk Buku - Bisa Pilih Banyak)
            $('.select2-multiple').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Pilih Buku (Klik disini)',
                closeOnSelect: false, // Dropdown tetap terbuka setelah memilih item (opsional)
                allowClear: true
            });

            // 3. Logika Tanggal Otomatis (+7 Hari)
            $('#tanggal_pinjam').on('change', function() {
                var pinjamDate = new Date($(this).val());
                if(!isNaN(pinjamDate.getTime())) {
                    pinjamDate.setDate(pinjamDate.getDate() + 7);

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
