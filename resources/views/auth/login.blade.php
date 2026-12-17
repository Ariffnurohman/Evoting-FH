@extends('layouts.guest')

@section('title', 'Masuk Sistem — E-Voting BEM & BLM Fakultas Hukum UNSIKA')

@section('content')
    <div class="w-full max-w-5xl mx-auto">
        <!-- Tautan Kembali ke Portal -->
        <div class="mb-4 flex items-center justify-between">
            <a href="{{ url('/') }}"
                class="inline-flex items-center gap-2 text-xs font-semibold text-slate-600 hover:text-[#0B1F3A] transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Portal Resmi</span>
            </a>

            <span class="hidden sm:inline-flex items-center gap-1.5 text-xs font-semibold text-[#0B1F3A]">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Sistem Bilik Suara Terenkripsi
            </span>
        </div>

        <!-- Kontainer Utama Split Card -->
        <div class="bg-white rounded-3xl shadow-xl shadow-slate-900/10 border border-slate-200/90 overflow-hidden grid grid-cols-1 lg:grid-cols-12">

            <!-- Panel Kiri: Identitas Resmi Kampus & KPUM FH UNSIKA -->
            <div class="lg:col-span-5 relative overflow-hidden bg-[#0B1F3A] text-white p-8 sm:p-10 flex flex-col justify-between border-b-4 lg:border-b-0 lg:border-r-4 border-[#C9A227]">
                <!-- Dekorasi Latar Halus -->
                <div class="pointer-events-none absolute -top-20 -left-20 w-64 h-64 rounded-full bg-[#C9A227]/15 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-24 -right-16 w-72 h-72 rounded-full bg-[#1E4FA8]/30 blur-2xl"></div>

                <div class="relative space-y-6">
                    <!-- Logo UNSIKA & KPUM FH -->
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('images/logo-unsika.jpg') }}" alt="Logo UNSIKA"
                            class="w-12 h-12 rounded-full bg-white object-contain p-0.5 shadow-md ring-2 ring-[#C9A227]/50">
                        <img src="{{ asset('images/logo-fh.jpeg') }}" alt="Logo KPUM FH UNSIKA"
                            class="w-12 h-12 rounded-full bg-white object-contain p-0.5 shadow-md ring-2 ring-[#C9A227]/50 -ml-2">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wider text-[#C9A227]">KPUM Fakultas Hukum</p>
                            <p class="text-xs text-slate-300">Universitas Singaperbangsa Karawang</p>
                        </div>
                    </div>

                    <div class="space-y-2.5 pt-2">
                        <span class="inline-block px-3 py-1 rounded-full bg-white/10 border border-[#C9A227]/40 text-[11px] font-semibold tracking-wider uppercase text-[#C9A227]">
                            Pemilihan Raya Mahasiswa
                        </span>
                        <h1 class="text-2xl sm:text-3xl font-bold leading-snug tracking-tight text-white">
                            E-Voting Ketua &amp; Wakil Ketua BEM serta BLM
                        </h1>
                        <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                            Salurkan hak pilih Anda secara langsung, umum, bebas, dan rahasia melalui bilik suara elektronik resmi Fakultas Hukum UNSIKA.
                        </p>
                    </div>
                </div>

                <!-- Panduan Akses & Jaminan Keamanan -->
                <div class="relative mt-8 pt-6 border-t border-white/15 space-y-3 text-xs">
                    <p class="font-bold uppercase tracking-wider text-[#C9A227] text-[11px]">Petunjuk Akses Akun</p>
                    <div class="space-y-2 text-slate-200">
                        <div class="flex items-start gap-2.5">
                            <span class="mt-0.5 w-4 h-4 rounded-full bg-[#C9A227] text-[#0B1F3A] font-extrabold text-[10px] flex items-center justify-center shrink-0">1</span>
                            <p><strong>Mahasiswa (Pemilih):</strong> Masuk menggunakan <strong>NIM</strong> aktif yang terdaftar di DPT.</p>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <span class="mt-0.5 w-4 h-4 rounded-full bg-[#C9A227] text-[#0B1F3A] font-extrabold text-[10px] flex items-center justify-center shrink-0">2</span>
                            <p><strong>Panitia &amp; Admin:</strong> Masuk menggunakan alamat <strong>Email</strong> resmi pengelola.</p>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <span class="mt-0.5 w-4 h-4 rounded-full bg-[#C9A227] text-[#0B1F3A] font-extrabold text-[10px] flex items-center justify-center shrink-0">3</span>
                            <p>Selesaikan verifikasi keamanan <strong>Cloudflare</strong> sebelum menekan tombol masuk.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel Kanan: Formulir Login -->
            <div class="lg:col-span-7 p-7 sm:p-10 flex flex-col justify-center">
                <div class="max-w-md w-full mx-auto space-y-6">
                    <div>
                        <h2 class="text-xl sm:text-2xl font-bold text-[#0B1F3A]">Masuk ke Bilik Suara</h2>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">
                            Masukkan identitas akun dan kata sandi Anda di bawah ini.
                        </p>
                    </div>

                    @if (session('status'))
                        <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-medium text-emerald-800">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-700">
                            <p class="font-bold mb-1">Autentikasi Gagal</p>
                            <ul class="list-disc list-inside space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                        @csrf

                        <!-- Input NIM atau Email -->
                        <div>
                            <label for="login" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                                NIM atau Email <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                </span>
                                <input id="login" type="text" name="login" value="{{ old('login') }}" required autofocus
                                    autocomplete="username" placeholder="Contoh: 2310631010001 atau panitia@fh.unsika.ac.id"
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white pl-10 pr-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none transition">
                            </div>
                        </div>

                        <!-- Input Password -->
                        <div>
                            <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                                Kata Sandi <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                    </svg>
                                </span>
                                <input id="password" type="password" name="password" required autocomplete="current-password"
                                    placeholder="Masukkan kata sandi Anda"
                                    class="w-full rounded-xl border border-slate-300 bg-slate-50/50 focus:bg-white pl-10 pr-11 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none transition">
                                <button type="button" id="togglePassword" aria-label="Tampilkan password"
                                    class="absolute inset-y-0 right-0 flex items-center px-3.5 text-slate-400 hover:text-[#0B1F3A] transition cursor-pointer">
                                    <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                    <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 hidden" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Ingat Sesi -->
                        <div class="flex items-center justify-between pt-0.5">
                            <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer select-none">
                                <input type="checkbox" name="remember"
                                    class="rounded border-slate-300 text-[#0B1F3A] focus:ring-[#0B1F3A]">
                                <span>Ingat sesi saya</span>
                            </label>
                        </div>

                        <!-- Widget Verifikasi Cloudflare Turnstile -->
                        <div class="pt-1 space-y-1.5">
                            <div class="rounded-xl bg-slate-50 border border-slate-200/90 p-3 flex flex-col items-center justify-center">
                                <div class="cf-turnstile"
                                    data-sitekey="{{ config('services.turnstile.site_key') }}"
                                    data-theme="light"
                                    data-language="id"></div>
                            </div>
                            @error('cf-turnstile-response')
                                <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tombol Submit -->
                        <button type="submit"
                            class="w-full rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white font-bold text-sm py-3 px-4 shadow-md shadow-[#0B1F3A]/20 transition flex items-center justify-center gap-2 cursor-pointer">
                            <span>Masuk ke Sistem</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#C9A227]" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </form>

                    <!-- Kotak Registrasi Ulang DPS -->
                    <div class="rounded-2xl bg-amber-50/70 border border-[#C9A227]/40 p-4 text-center space-y-1.5">
                        <p class="text-xs text-slate-700">
                            Terdaftar di <strong>DPS (Daftar Pemilih Sementara)</strong> dan belum memiliki kata sandi?
                        </p>
                        <a href="{{ route('voter.reregister.request') }}"
                            class="inline-flex items-center gap-1 text-xs font-bold text-[#0B1F3A] hover:text-[#9A7B10] underline decoration-[#C9A227] decoration-2 underline-offset-2 transition">
                            <span>Registrasi Ulang &amp; Verifikasi OTP Gmail</span>
                            <span>&rarr;</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function () {
                    const isPassword = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                    eyeOpen?.classList.toggle('hidden', isPassword);
                    eyeClosed?.classList.toggle('hidden', !isPassword);
                });
            }
        });
    </script>

    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    
@endsection