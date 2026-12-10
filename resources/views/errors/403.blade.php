<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 — Akses Ditolak | E-Voting BEM & BLM Fakultas Hukum</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased flex flex-col justify-between">
    <div class="h-1.5 w-full bg-gradient-to-r from-[#0B1F3A] via-[#C9A227] to-[#0B1F3A]"></div>

    <main class="flex-grow flex items-center justify-center px-4 py-12">
        <div class="w-full max-w-lg bg-white rounded-2xl shadow-sm border border-slate-200 p-8 text-center">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-red-50 text-red-600 border border-red-200 mb-5">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
            </div>

            <p class="text-xs font-bold tracking-widest uppercase text-[#C9A227] mb-1">
                Kode Error 403
            </p>
            <h1 class="text-2xl font-bold text-[#0B1F3A] mb-2">
                Akses Halaman Ditolak
            </h1>
            <p class="text-sm text-slate-600 leading-relaxed mb-6">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk membuka halaman ini. Aktivitas ini telah dicatat oleh sistem keamanan.' }}
            </p>

            @php
                $dashboardRoute = match (auth()->user()?->role) {
                    'admin' => route('admin.dashboard'),
                    'committee' => route('committee.dashboard'),
                    'student' => route('student.dashboard'),
                    default => route('login'),
                };
            @endphp

            <a
                href="{{ $dashboardRoute }}"
                class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-sm font-semibold px-6 py-3 shadow-sm transition"
            >
                <span>Kembali ke Halaman Utama Saya</span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#C9A227]"></span>
            </a>
        </div>
    </main>

    <footer class="py-5 text-center text-xs text-slate-500 border-t border-slate-200 bg-white">
        <p>&copy; {{ date('Y') }} Komisi Pemilihan Umum Mahasiswa — Fakultas Hukum.</p>
    </footer>
</body>
</html>