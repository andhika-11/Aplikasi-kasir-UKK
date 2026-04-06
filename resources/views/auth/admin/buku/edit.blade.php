<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Admin Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        /* --- PALET STRICTLY MINIMALIST --- */
        :root {
            --bs-body-bg: #FFFFFF;       /* Dominant: Pure White */
            --bs-body-color: #1A202C;    /* Secondary: Deep Black/Navy */
            --primary-navy: #1A202C;     /* Sidebar Background */
            --accent-indigo: #667EEA;    /* Accent: Soft Indigo */
            --border-color: #E2E8F0;     /* Light Gray Border */
            --input-bg: #FFFFFF;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bs-body-bg);
            color: var(--bs-body-color);
            overflow-x: hidden;
        }

        /* Override Bootstrap Primary */
        .btn-primary {
            background-color: var(--accent-indigo);
            border-color: var(--accent-indigo);
        }
        .btn-primary:hover {
            background-color: #5a67d8;
            border-color: #5a67d8;
        }

        /* --- LAYOUT & SIDEBAR --- */
        #wrapper { display: flex; width: 100%; align-items: stretch; overflow: hidden; }

        #sidebar-wrapper {
            min-width: 260px; max-width: 260px;
            background: var(--primary-navy); /* Solid Deep Navy */
            color: #f7fafc;
            transition: margin 0.25s ease-out;
            display: flex; flex-direction: column; min-height: 100vh;
            border-right: 1px solid var(--border-color);
        }

        #wrapper.toggled #sidebar-wrapper { margin-left: -260px; }

        @media (max-width: 768px) {
            #sidebar-wrapper { margin-left: -260px; }
            #wrapper.toggled #sidebar-wrapper { margin-left: 0; }
        }

        .sidebar-profile {
            padding: 2rem 1.5rem; text-align: center;
            background-color: rgba(255, 255, 255, 0.03);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }
        .avatar-circle {
            width: 70px; height: 70px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%; margin: 0 auto 0.8rem auto;
            display: flex; justify-content: center; align-items: center;
            color: #fff; font-size: 2rem;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .list-group-item {
            background-color: transparent; color: #CBD5E0;
            border: none; padding: 12px 25px; font-weight: 500; font-size: 0.95rem;
            transition: all 0.2s; display: flex; justify-content: space-between;
            align-items: center; text-decoration: none; cursor: pointer;
        }
        .list-group-item:hover { color: white; background-color: rgba(255,255,255,0.05); }
        .list-group-item.active {
            background-color: rgba(102, 126, 234, 0.15); /* Tint Indigo Transparan */
            color: var(--accent-indigo);
            font-weight: 600;
            border-left: 3px solid var(--accent-indigo);
        }

        .logout-container { margin-top: auto; padding: 1.5rem; }
        .btn-logout {
            width: 100%; background-color: transparent; color: #FC8181;
            border: 1px solid #FC8181; padding: 10px; border-radius: 6px;
            transition: all 0.2s; text-align: left; display: flex; gap: 10px; align-items: center; font-size: 0.9rem;
        }
        .btn-logout:hover { background-color: #FC8181; color: white; }

        /* --- CONTENT AREA --- */
        #page-content-wrapper { width: 100%; flex-grow: 1; transition: all 0.25s ease-out; background-color: #FFFFFF; }

        .navbar { border-bottom: 1px solid var(--border-color) !important; box-shadow: none !important; }

        /* Card Form Clean */
        .card {
            border: 1px solid var(--border-color);
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05) !important;
            border-radius: 8px;
        }

        /* Inputs Clean */
        .form-label { color: var(--primary-navy); font-size: 0.9rem; margin-bottom: 0.4rem; }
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

        .img-preview {
            width: 100%; max-width: 180px; border-radius: 6px;
            border: 1px solid var(--border-color);
            padding: 3px;
            margin-top: 10px; object-fit: cover;
        }

        /* Checkbox Categories Clean */
        .category-container {
            max-height: 120px; overflow-y: auto; /* Sedikit lebih pendek agar fit */
            border: 1px solid var(--border-color);
            padding: 15px; border-radius: 6px; background: #F7FAFC;
        }
        .cat-check-input { display: none; }
        .cat-label {
            display: inline-block; padding: 6px 14px; margin: 3px; font-size: 0.85rem;
            border: 1px solid var(--border-color); border-radius: 4px;
            cursor: pointer; color: #718096; background-color: white;
            transition: all 0.2s; user-select: none;
        }
        .cat-label:hover { border-color: #CBD5E0; color: var(--primary-navy); }
        .cat-check-input:checked + .cat-label {
            background-color: var(--accent-indigo);
            color: white;
            border-color: var(--accent-indigo);
        }
    </style>
</head>
<body>

    <div class="d-flex" id="wrapper">
        <div id="sidebar-wrapper">
            <div class="sidebar-profile">
                <div class="avatar-circle"><i class="bi bi-person-fill"></i></div>
                <h5 class="fw-medium mb-0" style="font-size: 1rem;">{{ Auth::guard('admin')->user()->nama_lengkap ?? 'Admin' }}</h5>
                <small style="color: #A0AEC0;">Administrator</small>
            </div>
            <div class="list-group list-group-flush my-3">
                <a href="{{ route('admin.dashboard') }}" class="list-group-item"><div><i class="bi bi-speedometer2 me-2"></i> Dashboard</div></a>
                <a class="list-group-item active" href="{{ route('admin.buku.index') }}"><div><i class="bi bi-book-half me-2"></i> Data Buku</div></a>
            </div>
            <div class="logout-container">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-logout" onclick="return confirm('Keluar dari aplikasi?')"><i class="bi bi-box-arrow-right"></i> Log out</button>
                </form>
            </div>
        </div>

        <div id="page-content-wrapper">
            <nav class="navbar navbar-expand-lg navbar-light bg-white px-4 py-3">
                <div class="d-flex align-items-center w-100">
                    <button class="btn btn-light me-3 border" id="menu-toggle"><i class="bi bi-list fs-5"></i></button>
                    <h5 class="mb-0 fw-bold" style="color: var(--primary-navy);">Edit Data Buku</h5>
                </div>
            </nav>

            <div class="container-fluid p-4">
                <a href="{{ route('admin.buku.index') }}" class="btn btn-outline-secondary btn-sm mb-4" style="border-color: var(--border-color); color: #718096;">
                    <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar Buku
                </a>

                <div class="card border-0">
                    <div class="card-body p-5">
                        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                            <h4 class="fw-bold mb-0" style="color: var(--primary-navy);">Formulir Edit Buku</h4>
                            <span class="badge bg-light text-secondary border">ID: {{ $buku->id }}</span>
                        </div>

                        <form action="{{ route('admin.buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-4">
                                <div class="col-md-4">
                                    <div class="p-4 border rounded bg-light text-center h-100">
                                        <label class="form-label fw-bold d-block mb-3">Cover Saat Ini</label>
                                        @if($buku->cover)
                                            <img src="{{ asset('storage/' . $buku->cover) }}" class="img-preview mb-3 shadow-sm" alt="Cover Buku">
                                        @else
                                            <div class="py-5 bg-white rounded text-muted border mx-auto" style="width: 150px; height: 200px; display: flex; align-items: center; justify-content: center;">
                                                <div class="text-center">
                                                    <i class="bi bi-image fs-1 d-block mb-2"></i>
                                                    <small>No Cover</small>
                                                </div>
                                            </div>
                                        @endif

                                        <div class="text-start mt-4">
                                            <label class="form-label fw-bold small text-uppercase" style="color: #718096; letter-spacing: 0.5px;">Ganti Cover</label>
                                            <input type="file" class="form-control form-control-sm" name="cover" accept="image/*">
                                            <div class="form-text small text-muted fst-italic mt-1">Biarkan kosong jika tidak ingin mengubah cover.</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-8">
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label fw-bold">Judul Buku</label>
                                            <input type="text" class="form-control" name="judul" value="{{ old('judul', $buku->judul) }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Penulis</label>
                                            <input type="text" class="form-control" name="penulis" value="{{ old('penulis', $buku->penulis) }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold">Penerbit</label>
                                            <input type="text" class="form-control" name="penerbit" value="{{ old('penerbit', $buku->penerbit) }}" required>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Tahun Terbit</label>
                                            <select class="form-select" name="tahun" required>
                                                <option value="" disabled>Pilih Tahun...</option>
                                                @for ($i = 2026; $i >= 1990; $i--)
                                                    <option value="{{ $i }}" {{ old('tahun', $buku->tahun) == $i ? 'selected' : '' }}>
                                                        {{ $i }}
                                                    </option>
                                                @endfor
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label fw-bold">Stok</label>
                                            <input type="number" class="form-control" name="stok" value="{{ old('stok', $buku->stok) }}" required>
                                        </div>

                                        <div class="col-md-12">
                                            <label class="form-label fw-bold">Kategori (Max 5)</label>
                                            <div class="category-container">
                                                @foreach($kategori_list as $kat)
                                                    @php
                                                        $isChecked = in_array($kat->id, $buku->kategoris->pluck('id')->toArray());
                                                    @endphp
                                                    <input type="checkbox" class="cat-check-input" name="kategoris[]" value="{{ $kat->id }}" id="cat-{{ $kat->id }}" {{ $isChecked ? 'checked' : '' }}>
                                                    <label class="cat-label" for="cat-{{ $kat->id }}">{{ $kat->nama_kategori }}</label>
                                                @endforeach
                                            </div>
                                            <div id="catWarning" class="text-danger small mt-2 fw-bold" style="display:none;"><i class="bi bi-exclamation-circle"></i> Maksimal 5 kategori saja!</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-4">
                                    <div class="p-4 border rounded" style="background-color: #F8FAFC;">
                                        <label class="form-label fw-bold fs-5 mb-3">Deskripsi / Sinopsis</label>
                                        <textarea class="form-control" name="deskripsi" rows="6" placeholder="Tuliskan deskripsi lengkap buku di sini..." style="resize: vertical;">{{ old('deskripsi', $buku->deskripsi) }}</textarea>
                                        <div class="form-text text-muted mt-2">Dapat ditarik ke bawah untuk memperluas area ketik.</div>
                                    </div>
                                </div>

                                <div class="col-12 text-end mt-4 pt-3 border-top">
                                    <button type="submit" class="btn btn-primary px-5 py-2 fw-bold shadow-sm">
                                        <i class="bi bi-check-lg me-2"></i> Simpan Perubahan
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        var el = document.getElementById("wrapper");
        var toggleButton = document.getElementById("menu-toggle");
        toggleButton.onclick = function () { el.classList.toggle("toggled"); };

        const checkboxes = document.querySelectorAll('.cat-check-input');
        const warning = document.getElementById("catWarning");
        checkboxes.forEach(checkbox => {
            checkbox.addEventListener('change', function() {
                const checkedCount = document.querySelectorAll('.cat-check-input:checked').length;
                if (checkedCount > 5) {
                    this.checked = false;
                    warning.style.display = 'block';
                    setTimeout(() => { warning.style.display = 'none'; }, 3000);
                } else {
                    warning.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
