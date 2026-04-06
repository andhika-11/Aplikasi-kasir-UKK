<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota - Admin Perpustakaan</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        /* --- 1. CONFIG & PALETTE (STRICTLY MINIMALIST) --- */
        :root {
            --sidebar-bg: #1A202C;       /* Deep Navy */
            --sidebar-text: #CBD5E0;     /* Light Gray (Text) */
            --accent-indigo: #667EEA;    /* Soft Indigo (Active/Focus) */
            --danger-soft: #FC8181;      /* Soft Red (Logout) */
            --bg-body: #F7FAFC;          /* Background Halaman */
            --border-color: #E2E8F0;
        }

        body { font-family: 'Poppins', sans-serif; overflow-x: hidden; background-color: var(--bg-body); }

        /* Layout Wrapper */
        #wrapper { display: flex; width: 100%; align-items: stretch; overflow: hidden; }

        /* --- 2. SIDEBAR STYLES --- */
        #sidebar-wrapper {
            min-width: 260px;
            max-width: 260px;
            background: var(--sidebar-bg);
            color: white;
            transition: margin 0.25s ease-out;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            border-right: 1px solid rgba(255, 255, 255, 0.05);
        }

        /* Profil Admin */
        .sidebar-profile {
            padding: 2rem 1.5rem;
            text-align: center;
            background-color: rgba(255, 255, 255, 0.02);
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .avatar-circle {
            width: 70px; height: 70px;
            background-color: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            margin: 0 auto 0.8rem;
            display: flex; justify-content: center; align-items: center;
            font-size: 2rem; color: white;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Menu Items */
        .list-group-item {
            background-color: transparent;
            color: var(--sidebar-text);
            border: none;
            padding: 12px 25px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: all 0.2s;
            display: flex; justify-content: space-between; align-items: center;
            text-decoration: none; cursor: pointer;
        }

        .list-group-item:hover {
            background-color: rgba(255, 255, 255, 0.05);
            color: white;
        }

        /* Active State */
        .list-group-item.active {
            background-color: rgba(102, 126, 234, 0.15);
            color: var(--accent-indigo);
            font-weight: 600;
            border-left: 3px solid var(--accent-indigo);
        }

        /* Submenu */
        .submenu-link {
            padding-left: 3.5rem;
            font-size: 0.9rem;
            background-color: rgba(0, 0, 0, 0.2);
            color: #718096 !important;
            transition: all 0.2s;
        }

        .submenu-link:hover {
            color: white !important;
            background-color: rgba(0, 0, 0, 0.3);
        }

        .submenu-link.fw-bold {
            color: var(--accent-indigo) !important;
        }

        /* Chevron Animation */
        .list-group-item i.bi-chevron-down {
            font-size: 0.75rem;
            transition: transform 0.3s ease;
        }
        .list-group-item.collapsed .bi-chevron-down { transform: rotate(0deg); }
        .list-group-item:not(.collapsed) .bi-chevron-down { transform: rotate(180deg); }

        /* Logout Button */
        .logout-container { margin-top: auto; padding: 1.5rem; }
        .btn-logout {
            width: 100%;
            background-color: transparent;
            color: var(--danger-soft);
            border: 1px solid var(--danger-soft);
            padding: 10px;
            border-radius: 6px;
            transition: all 0.2s;
            text-align: left;
            display: flex; gap: 10px; align-items: center;
            font-size: 0.9rem;
        }
        .btn-logout:hover {
            background-color: var(--danger-soft);
            color: white;
            border-color: var(--danger-soft);
        }

        /* Responsive */
        #wrapper.toggled #sidebar-wrapper { margin-left: -260px; }
        @media (max-width: 768px) {
            #sidebar-wrapper { margin-left: -260px; }
            #wrapper.toggled #sidebar-wrapper { margin-left: 0; }
        }

        /* --- 3. PAGE CONTENT STYLES --- */
        #page-content-wrapper { width: 100%; flex-grow: 1; transition: all 0.25s ease-out; }
        .navbar-light { background-color: white !important; box-shadow: 0 1px 3px rgba(0,0,0,0.05); border-bottom: 1px solid var(--border-color) !important; }

        /* Kartu Form */
        .card { border: 1px solid var(--border-color); box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05) !important; }

        /* Tombol Utama (Agar senada dengan sidebar) */
        .btn-primary {
            background-color: var(--accent-indigo);
            border-color: var(--accent-indigo);
        }
        .btn-primary:hover {
            background-color: #5a67d8;
            border-color: #5a67d8;
        }

        /* Inputs */
        .form-control, .form-select {
            border-color: var(--border-color);
            padding: 0.6rem 0.8rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent-indigo);
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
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
                <a href="{{ route('admin.dashboard') }}" class="list-group-item">
                    <div><i class="bi bi-speedometer2 me-2"></i> Dashboard</div>
                </a>

                <a class="list-group-item collapsed" data-bs-toggle="collapse" href="#submenuBuku">
                    <div><i class="bi bi-book-half me-2"></i> Data Buku</div><i class="bi bi-chevron-down"></i>
                </a>
                <div class="collapse" id="submenuBuku">
                    <a href="{{ route('admin.buku.index') }}" class="list-group-item submenu-link">Daftar Buku</a>
                    <a href="#" class="list-group-item submenu-link">Kategori</a>
                </div>

                <a class="list-group-item active" data-bs-toggle="collapse" href="#submenuAnggota">
                    <div><i class="bi bi-people-fill me-2"></i> Anggota</div><i class="bi bi-chevron-down"></i>
                </a>
                <div class="collapse show" id="submenuAnggota">
                    <a href="{{ route('admin.anggota.index') }}" class="list-group-item submenu-link fw-bold">Daftar Anggota</a>
                    <a href="#" class="list-group-item submenu-link">Verifikasi</a>
                </div>

                <a class="list-group-item collapsed" data-bs-toggle="collapse" href="#submenuTransaksi">
                    <div><i class="bi bi-arrow-left-right me-2"></i> Transaksi</div><i class="bi bi-chevron-down"></i>
                </a>
                <div class="collapse" id="submenuTransaksi">
                    <a href="{{ route('admin.peminjaman.index') }}" class="list-group-item submenu-link">Peminjaman</a>
                    <a href="#" class="list-group-item submenu-link">Pengembalian</a>
                </div>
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
                    <h5 class="mb-0 fw-bold" style="color: #1A202C;">Edit Data Anggota</h5>
                </div>
            </nav>

            <div class="container-fluid p-4">

                <a href="{{ route('admin.anggota.index') }}" class="btn btn-light shadow-sm mb-4 border" style="color: #4A5568;">
                    <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar Anggota
                </a>

                @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm" style="background-color: #FFF5F5; color: #C53030;" role="alert">
                    <h6 class="fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> Terjadi Kesalahan!</h6>
                    <ul class="mb-0 ps-3 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-5">
                        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                            <h4 class="fw-bold mb-0" style="color: #1A202C;">Formulir Edit Anggota</h4>
                            <span class="badge bg-light text-secondary border">ID: {{ $anggota->id }}</span>
                        </div>

                        <form action="{{ route('admin.anggota.update', $anggota->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">NIS</label>

                                    {{-- INPUT NIS: Sudah menggunakan type="text" agar bisa VARCHAR/HURUF --}}
                                    <input type="text" class="form-control" name="nis" id="inputNis"
                                           value="{{ old('nis', $anggota->nis) }}" required minlength="11">

                                    <div id="nisWarning" class="form-text text-muted" style="font-size: 0.75rem;">
                                        <i class="bi bi-info-circle me-1"></i> Minimal 11 Karakter (Boleh Huruf/Angka)
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Nama Lengkap</label>
                                    <input type="text" class="form-control" name="nama_anggota" value="{{ old('nama_anggota', $anggota->nama_anggota) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Username Login</label>
                                    <input type="text" class="form-control" name="username" value="{{ old('username', $anggota->username) }}" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Password Baru (Opsional)</label>

                                    <div class="input-group">
                                        <input type="password" class="form-control" name="password" id="inputPassword" minlength="8" placeholder="Biarkan kosong jika tidak ganti">
                                        <button class="btn btn-outline-secondary border-start-0 border" type="button" id="togglePassword" style="border-color: #E2E8F0;">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>

                                    <div id="passwordWarning" class="form-text text-muted" style="font-size: 0.75rem;">
                                        <i class="bi bi-info-circle me-1"></i> Minimal 8 karakter jika ingin mengubah.
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Kelas</label>
                                    <select class="form-select" name="kelas" required>
                                        <option value="" disabled>Pilih Kelas...</option>
                                        @foreach($data_kelas as $kls)
                                            <option value="{{ $kls->nama_kelas }}" {{ old('kelas', $anggota->kelas) == $kls->nama_kelas ? 'selected' : '' }}>
                                                {{ $kls->nama_kelas }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Jenis Kelamin</label>
                                    <select class="form-select" name="jenis_kelamin" required>
                                        <option value="" disabled>Pilih...</option>
                                        <option value="L" {{ old('jenis_kelamin', $anggota->jenis_kelamin) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin', $anggota->jenis_kelamin) == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label fw-semibold">Foto Profil</label>
                                    <div class="d-flex align-items-center gap-4 p-4 border rounded bg-light">
                                        <div class="flex-shrink-0 text-center">
                                            <img id="previewFoto"
                                                 src="{{ $anggota->foto ? asset('storage/' . $anggota->foto) : 'https://via.placeholder.com/100' }}"
                                                 class="rounded-circle border border-white shadow-sm"
                                                 style="width: 100px; height: 100px; object-fit: cover;">
                                            <div class="mt-2 small text-muted fst-italic" style="font-size: 0.75rem;">Pratinjau</div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <input type="file" class="form-control" name="foto" id="inputFoto" accept="image/*" onchange="previewImage()">
                                            <div class="form-text mt-2" style="font-size: 0.8rem;">
                                                <i class="bi bi-info-circle me-1"></i> Biarkan kosong jika tidak ingin mengganti foto.<br>
                                                Format: JPG, JPEG, PNG (Maksimal 2MB)
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 text-end pt-3 border-top">
                                <button type="submit" class="btn btn-primary px-5 py-2 shadow-sm fw-semibold">
                                    <i class="bi bi-save me-2"></i> Simpan Perubahan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sidebar Toggle
        var el = document.getElementById("wrapper");
        var toggleButton = document.getElementById("menu-toggle");
        toggleButton.onclick = function () {
            el.classList.toggle("toggled");
        };

        // FUNGSI PREVIEW GAMBAR
        function previewImage() {
            const foto = document.querySelector('#inputFoto');
            const imgPreview = document.querySelector('#previewFoto');

            if (foto.files && foto.files[0]) {
                const oFReader = new FileReader();
                oFReader.readAsDataURL(foto.files[0]);

                oFReader.onload = function(oFREvent) {
                    imgPreview.src = oFREvent.target.result;
                };
            }
        }

        // --- SCRIPT TOGGLE PASSWORD (INTIP) ---
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('inputPassword');
        const toggleIcon = togglePassword.querySelector('i');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            toggleIcon.classList.toggle('bi-eye');
            toggleIcon.classList.toggle('bi-eye-slash');
        });

        // --- SCRIPT VALIDASI PASSWORD REAL-TIME ---
        const passInput = document.getElementById('inputPassword');
        const passWarning = document.getElementById('passwordWarning');

        if(passInput) {
            passInput.addEventListener('input', function() {
                const val = this.value;
                if (val.length === 0) {
                    passWarning.innerHTML = '<i class="bi bi-info-circle me-1"></i> Biarkan kosong jika tidak diubah.';
                    passWarning.className = 'form-text text-muted';
                } else if (val.length < 8) {
                    passWarning.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> Kurang ' + (8 - val.length) + ' karakter.';
                    passWarning.className = 'form-text text-danger fw-bold';
                } else {
                    passWarning.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Password valid.';
                    passWarning.className = 'form-text text-success fw-bold';
                }
            });
        }

        // --- SCRIPT VALIDASI NIS REAL-TIME ---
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
                    nisWarning.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i> Kurang ' + kurang + ' karakter.';
                    nisWarning.className = 'form-text text-danger fw-bold';
                } else {
                    nisWarning.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> NIS valid.';
                    nisWarning.className = 'form-text text-success fw-bold';
                }
            });
        }
    </script>
</body>
</html>
