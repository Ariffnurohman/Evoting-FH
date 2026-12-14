@extends('layouts.guest')

@section('title', 'Login Pemilih & Panitia')

@section('content')
    <div class="w-full max-w-md">
        <!-- Header Identitas -->
        <div class="text-center mb-7">
            <div
                class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-[#0B1F3A] text-[#C9A227] shadow-lg mb-4 border border-[#C9A227]/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                </svg>
            </div>
            <span
                class="inline-block px-3 py-1 text-[11px] font-semibold tracking-wider uppercase rounded-full bg-[#0B1F3A]/10 text-[#0B1F3A] mb-2">
                Fakultas Hukum
            </span>
            <h1 class="text-2xl font-bold text-[#0B1F3A] tracking-tight">
                Sistem E-Voting BEM & BLM
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Silakan masuk menggunakan akun resmi Anda untuk melanjutkan.
            </p>
        </div>

        <!-- Card Form Login -->
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200/80 overflow-hidden">
            <div class="p-6 sm:p-8">
                @if (session('status'))
                    <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        <p class="font-semibold mb-1">Autentikasi Gagal</p>
                        <ul class="list-disc list-inside space-y-0.5 text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                    @csrf

                    <!-- Input NIM atau Email -->
                    <div>
                        <label for="login" class="block text-sm font-semibold text-[#0B1F3A] mb-1.5">
                            NIM atau Email
                        </label>
                        <input id="login" type="text" name="login" value="{{ old('login') }}" required autofocus
                            autocomplete="username" placeholder="Contoh: 230001 atau admin@evoting.test"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none transition">
                    </div>

                    <!-- Input Password -->
                    <div>
                        <label for="password" class="block text-sm font-semibold text-[#0B1F3A] mb-1.5">
                            Password
                        </label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                placeholder="Masukkan password Anda"
                                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 pr-11 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none transition">
                            <button type="button" id="togglePassword" aria-label="Tampilkan password"
                                class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 hover:text-[#0B1F3A] transition">
                                <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    
                    <div class="mt-5 pt-4 border-t border-slate-200 text-center">
                        <p class="text-xs text-slate-600">
                            Terdaftar di <strong>DPS (Daftar Pemilih Sementara)</strong> dan belum membuat password?
                        </p>
                        <a href="{{ route('voter.reregister.request') }}"
                            class="inline-block mt-1.5 text-xs font-bold text-[#0B1F3A] underline hover:text-[#C9A227] transition">
                            Registrasi Ulang &amp; Verifikasi OTP Gmail &rarr;
                        </a>
                    </div>

                    <!-- Ingat Saya -->
                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer select-none">
                            <input type="checkbox" name="remember"
                                class="rounded border-slate-300 text-[#0B1F3A] focus:ring-[#0B1F3A]">
                            <span>Ingat sesi saya</span>
                        </label>
                    </div>

                    <!-- Tombol Submit -->
                    <button type="submit"
                        class="w-full rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white font-semibold text-sm py-3 px-4 shadow-sm transition flex items-center justify-center gap-2 cursor-pointer">
                        <span>Masuk ke Sistem</span>
                        <span class="w-1.5 h-1.5 rounded-full bg-[#C9A227]"></span>
                    </button>
                </form>
            </div>

            <!-- Panduan Singkat -->
            <div class="bg-slate-50 px-6 py-4 border-t border-slate-200/80 text-xs text-slate-600 space-y-1">
                <p class="font-semibold text-[#0B1F3A]">Petunjuk Akses:</p>
                <p>&bull; <strong>Mahasiswa:</strong> Gunakan <strong>NIM</strong> aktif yang terdaftar.</p>
                <p>&bull; <strong>Admin & Panitia:</strong> Gunakan alamat <strong>Email</strong> resmi.</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                });
            }
        });
    </script>
@endsection