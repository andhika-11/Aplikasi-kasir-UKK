<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Perpuskita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }

        /* --- ANIMASI --- */
        @keyframes blob {
            0% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -50px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
            100% { transform: translate(0px, 0px) scale(1); }
        }
        .animate-blob { animation: blob 7s infinite; }
        .animation-delay-2000 { animation-delay: 2s; }

        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }
        @keyframes float-reverse {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(20px) rotate(-5deg); }
        }
        @keyframes fly-across {
            0% { transform: translateX(-10vw) translateY(10vh) rotate(-10deg) scale(0.8); opacity: 0; }
            10% { opacity: 0.4; }
            90% { opacity: 0.4; }
            100% { transform: translateX(110vw) translateY(-10vh) rotate(10deg) scale(0.8); opacity: 0; }
        }
        .animate-float { animation: float 6s ease-in-out infinite; }
        .animate-float-reverse { animation: float-reverse 7s ease-in-out infinite; }
        .animate-fly { animation: fly-across 15s linear infinite; }
        .bg-book-icon { position: absolute; color: rgba(255, 255, 255, 0.05); z-index: 0; } /* Sedikit lebih transparan */

        /* Custom Scrollbar */
        .custom-scroll::-webkit-scrollbar { width: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: #F7FAFC; border-radius: 4px; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #E2E8F0; border-radius: 4px; }
        .custom-scroll::-webkit-scrollbar-thumb:hover { background: #718096; }
    </style>
</head>

<body class="bg-[#F7FAFC] flex items-center justify-center h-screen w-full px-4 relative overflow-hidden">

    <div class="absolute top-0 left-0 w-full h-full bg-[#1A202C] opacity-95 z-0"></div>

    <div class="absolute -top-24 -left-24 w-96 h-96 bg-[#667EEA] rounded-full mix-blend-screen filter blur-3xl opacity-20 animate-blob"></div>
    <div class="absolute -bottom-24 -right-24 w-96 h-96 bg-[#E2E8F0] rounded-full mix-blend-screen filter blur-3xl opacity-10 animate-blob animation-delay-2000"></div>

    <svg xmlns="http://www.w3.org/2000/svg" class="bg-book-icon h-32 w-32 top-20 left-20 animate-float" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
    </svg>
    <svg xmlns="http://www.w3.org/2000/svg" class="bg-book-icon h-40 w-40 bottom-20 right-20 animate-float-reverse" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
    </svg>

    <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl p-8 z-10 relative bg-opacity-95 backdrop-blur-sm my-4 border border-[#E2E8F0]">

        <div class="text-center mb-6 pt-2">
            <h2 class="text-3xl font-bold text-[#1A202C]">Daftar Akun Baru</h2>
            <p class="text-sm text-[#718096] mt-2">Isi data diri Anda untuk bergabung</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-500 text-red-700 p-3 text-sm mb-5 rounded shadow-sm">
                <p class="font-bold mb-1">Perhatian!</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="space-y-4 max-h-[65vh] overflow-y-auto custom-scroll pr-2">
            @csrf

            <div>
                <label class="block text-sm font-medium text-[#1A202C] mb-1 ml-1">NIS</label>
                <input type="number" name="nis" required value="{{ old('nis') }}"
                    class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#667EEA] focus:border-[#667EEA] transition duration-200 placeholder-[#718096] bg-[#F7FAFC] hover:bg-white"
                    placeholder="Nomor Induk Siswa">
            </div>

            <div>
                <label class="block text-sm font-medium text-[#1A202C] mb-1 ml-1">Nama Lengkap</label>
                <input type="text" name="nama_anggota" required value="{{ old('nama_anggota') }}"
                    class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#667EEA] focus:border-[#667EEA] transition duration-200 placeholder-[#718096] bg-[#F7FAFC] hover:bg-white"
                    placeholder="Nama sesuai absen">
            </div>

            <div>
                <label class="block text-sm font-medium text-[#1A202C] mb-1 ml-1">Username</label>
                <input type="text" name="username" required value="{{ old('username') }}"
                    class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#667EEA] focus:border-[#667EEA] transition duration-200 placeholder-[#718096] bg-[#F7FAFC] hover:bg-white"
                    placeholder="Username unik">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-[#1A202C] mb-1 ml-1">Kelas</label>
                    <select name="kelas" required class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#667EEA] focus:border-[#667EEA] bg-[#F7FAFC]">
                        <option value="" disabled selected>Pilih...</option>
                        @foreach($kelas as $k)
                            <option value="{{ $k->nama_kelas }}">{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-[#1A202C] mb-1 ml-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" required class="w-full px-4 py-3 rounded-lg border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#667EEA] focus:border-[#667EEA] bg-[#F7FAFC]">
                        <option value="" disabled selected>Pilih...</option>
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-[#1A202C] mb-1 ml-1">Password</label>
                <div class="relative">
                    <input type="password" name="password" id="regPassword" required minlength="8"
                        class="w-full px-4 py-3 pr-12 rounded-lg border border-[#E2E8F0] focus:outline-none focus:ring-2 focus:ring-[#667EEA] focus:border-[#667EEA] transition duration-200 placeholder-[#718096] bg-[#F7FAFC] hover:bg-white"
                        placeholder="Min. 8 karakter">

                    <button type="button" onclick="toggleRegPassword()"
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#718096] hover:text-[#667EEA] focus:outline-none cursor-pointer">
                        <svg id="eyeOpenReg" class="h-5 w-5 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg id="eyeClosedReg" class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.542-7a10.059 10.059 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                        </svg>
                    </button>
                </div>
                <p class="text-xs text-[#718096] mt-1 ml-1">* Minimal 8 karakter</p>
            </div>

            <div class="pt-2">
                <button type="submit"
                    class="w-full bg-[#1A202C] text-white font-semibold py-3 rounded-lg hover:bg-[#2D3748] focus:outline-none focus:ring-2 focus:ring-[#1A202C] focus:ring-offset-2 shadow-lg transition duration-300 transform hover:-translate-y-1">
                    Daftar Sekarang
                </button>
            </div>
        </form>

        <div class="text-center mt-6">
            <p class="text-sm text-[#718096]">Sudah punya akun?
                <a href="{{ route('login') }}" class="text-[#667EEA] font-semibold hover:text-[#5a67d8] hover:underline transition">Masuk di sini</a>
            </p>
        </div>

    </div>

    <script>
        function toggleRegPassword() {
            const input = document.getElementById('regPassword');
            const open = document.getElementById('eyeOpenReg');
            const closed = document.getElementById('eyeClosedReg');

            if (input.type === 'password') {
                input.type = 'text';
                open.classList.remove('hidden');
                closed.classList.add('hidden');
            } else {
                input.type = 'password';
                open.classList.add('hidden');
                closed.classList.remove('hidden');
            }
        }
    </script>

</body>
</html>
