@extends('layouts.anggota')

@section('title', 'Edit Profil Saya')

@push('styles')
    <style>
        /* --- VARIABLES --- */
        :root {
            --primary: #6D28D9;
            --primary-soft: #ede9fe;
            --secondary: #64748B;
            --border: #e2e8f0;
            --bg-body: #f8fafc;
            --white: #ffffff;
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Poppins', sans-serif;
            color: #1e293b;
        }

        /* --- CARD STYLE --- */
        .profile-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02);
            overflow: hidden;
        }

        /* --- AVATAR PREVIEW --- */
        .avatar-container {
            position: relative;
            width: 140px;
            height: 140px;
            margin: 0 auto;
        }

        .avatar-preview {
            width: 140px;
            height: 140px;
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid var(--white);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        }

        .avatar-placeholder {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            border: 4px solid var(--white);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            background: linear-gradient(135deg, #6D28D9 0%, #8B5CF6 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3.5rem;
            font-weight: 700;
        }

        .btn-upload {
            background: var(--primary-soft);
            color: var(--primary);
            border: 1px solid var(--primary);
            border-radius: 10px;
            padding: 8px 16px;
            font-weight: 600;
            font-size: 0.9rem;
            transition: all 0.2s;
            cursor: pointer;
            display: inline-block;
            margin-top: 1rem;
        }

        .btn-upload:hover {
            background: var(--primary);
            color: white;
        }

        /* --- FORM ELEMENTS --- */
        .form-label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .form-control {
            border-radius: 10px;
            border: 1px solid var(--border);
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            color: #334155;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(109, 40, 217, 0.1);
        }

        .form-control[readonly] {
            background-color: #f1f5f9;
            color: #64748b;
            cursor: not-allowed;
        }

        /* --- PASSWORD BOX --- */
        .password-box {
            background: #f8fafc;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 2rem;
        }

        .password-title {
            font-size: 1rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* --- BUTTONS --- */
        .btn-save {
            background: var(--primary);
            border: none;
            color: white;
            padding: 12px 32px;
            border-radius: 10px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.2s;
            box-shadow: 0 4px 6px -1px rgba(109, 40, 217, 0.2);
        }

        .btn-save:hover {
            background: #5b21b6;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(109, 40, 217, 0.3);
        }

        .char-counter {
            font-size: 0.75rem;
            font-weight: 600;
            margin-top: 4px;
            display: block;
        }
    </style>
@endpush

@section('content')
<div class="py-4">
    <div class="container">

        {{-- Header Section --}}
        <div class="mb-4">
            <h4 class="fw-bold text-dark mb-1">Edit Profil</h4>
            <p class="text-secondary small mb-0">Perbarui informasi pribadi dan keamanan akun Anda.</p>
        </div>

        {{-- ALERT BOX BESAR DIHAPUS (Hanya muncul per input di bawah) --}}

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="profile-card">

                    {{-- Form Start --}}
                    <form action="{{ route('member.profil.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="card-body p-4 p-md-5">
                            <div class="row gy-5">

                                {{-- LEFT COLUMN: PHOTO --}}
                                <div class="col-md-4 text-center border-end-md">
                                    <div class="mb-3">
                                        <div class="avatar-container">
                                            @if($user->foto)
                                                <img src="{{ asset('storage/' . str_replace('public/', '', $user->foto)) }}"
                                                     class="avatar-preview" id="previewFoto">
                                            @else
                                                <div class="avatar-placeholder" id="placeholderFoto">
                                                    {{ substr($user->nama_anggota, 0, 1) }}
                                                </div>
                                                <img src="" id="previewFoto" class="avatar-preview d-none">
                                            @endif
                                        </div>
                                    </div>

                                    <h6 class="fw-bold text-dark mt-3 mb-1">{{ explode(' ', $user->nama_anggota)[0] }}</h6>
                                    <p class="text-secondary small mb-3">{{ $user->username }}</p>

                                    <label class="btn-upload w-100" for="inputFoto">
                                        <i class="bi bi-camera me-2"></i> Ganti Foto
                                    </label>
                                    <input type="file" class="d-none" name="foto" id="inputFoto" onchange="previewImage()" accept="image/*">
                                    <p class="text-muted small mt-2 mb-0" style="font-size: 0.7rem">
                                        Format: JPG, PNG. Maks: 2MB
                                    </p>
                                </div>

                                {{-- RIGHT COLUMN: FORM DATA --}}
                                <div class="col-md-8 ps-md-5">

                                    <div class="mb-4">
                                        <label class="form-label">Nama Lengkap</label>
                                        <input type="text" class="form-control" name="nama_anggota"
                                               value="{{ old('nama_anggota', $user->nama_anggota) }}" required>
                                    </div>

                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6">
                                            <label class="form-label">Nomor Induk Siswa (NIS)</label>
                                            <input type="text" class="form-control bg-light" value="{{ $user->nis }}" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Kelas</label>
                                            <input type="text" class="form-control bg-light" value="{{ $user->kelas }}" readonly>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label">Username</label>
                                        <input type="text" class="form-control bg-light" value="{{ $user->username }}" readonly>
                                        <div class="form-text small"><i class="bi bi-info-circle me-1"></i> Username tidak dapat diubah.</div>
                                    </div>

                                    {{-- PASSWORD SECTION --}}
                                    <div class="password-box">
                                        <div class="password-title">
                                            <i class="bi bi-shield-lock text-primary fs-5"></i>
                                            Ganti Password
                                        </div>

                                        <div class="mb-3">
                                            <label class="form-label text-capitalize small text-muted">Password Lama</label>
                                            <input type="password" name="current_password"
                                                   class="form-control @error('current_password') is-invalid @enderror"
                                                   placeholder="••••••">
                                            @error('current_password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-0">
                                            <label class="form-label text-capitalize small text-muted">Password Baru</label>

                                            {{--
                                                HAPUS 'minlength' di sini agar tidak muncul popup browser.
                                                Kita pakai ID 'newPassword' untuk deteksi JS.
                                            --}}
                                            <input type="password" name="password" id="newPassword"
                                                   class="form-control @error('password') is-invalid @enderror"
                                                   placeholder="Min. 8 karakter">

                                            {{-- TEMPAT TEXT 'KURANG X ANGKA' --}}
                                            <span id="passwordCounter" class="char-counter text-danger d-none"></span>

                                            <div class="form-text text-muted mt-2" style="font-size: 0.75rem">
                                                *Kosongkan kolom ini jika tidak ingin mengganti password.
                                            </div>

                                            {{-- Pesan error dari Server (Controller) --}}
                                            @error('password')
                                                <div class="invalid-feedback fw-bold d-block">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="mt-5 text-end">
                                        <a href="{{ route('member.dashboard') }}" class="btn btn-light text-secondary me-2 fw-bold px-4 py-2" style="border-radius: 10px;">Batal</a>
                                        <button type="submit" class="btn-save">
                                            <i class="bi bi-check-circle me-2"></i> Simpan Perubahan
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </form>
                    {{-- Form End --}}

                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // --- 1. PREVIEW GAMBAR ---
    function previewImage() {
        const input = document.getElementById('inputFoto');
        const preview = document.getElementById('previewFoto');
        const placeholder = document.getElementById('placeholderFoto');

        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
                if(placeholder) {
                    placeholder.classList.add('d-none');
                }
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // --- 2. HITUNG KEKURANGAN PASSWORD (JS) ---
    const passInput = document.getElementById('newPassword');
    const passCounter = document.getElementById('passwordCounter');

    if(passInput) {
        passInput.addEventListener('input', function() {
            const len = this.value.length;
            const min = 8;

            if(len > 0 && len < min) {
                const sisa = min - len;
                passCounter.classList.remove('d-none', 'text-success');
                passCounter.classList.add('text-danger');
                passCounter.innerText = "Kurang " + sisa + " karakter lagi";
            } else if (len >= min) {
                passCounter.classList.remove('d-none', 'text-danger');
                passCounter.classList.add('text-success');
                passCounter.innerText = "Panjang password aman";
            } else {
                // Kalau kosong, sembunyikan
                passCounter.classList.add('d-none');
            }
        });
    }

    // --- 3. TOASTER NOTIFICATION ---
    @if(session('success'))
        document.addEventListener('DOMContentLoaded', function() {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            Toast.fire({
                icon: 'success',
                title: "{{ session('success') }}"
            });
        });
    @endif
</script>
@endpush
