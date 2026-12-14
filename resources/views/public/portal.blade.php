<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Resmi E-Voting BEM &amp; BLM Fakultas Hukum UNSIKA</title>
    <link rel="icon" href="{{ asset('images/logo-fh.jpeg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-display { font-family: 'Libre Baskerville', Georgia, 'Times New Roman', serif; }

        /* Muncul saat di-scroll */
        .rv { opacity: 0; transform: translateY(22px); transition: opacity .8s cubic-bezier(.2,.7,.2,1), transform .8s cubic-bezier(.2,.7,.2,1); transition-delay: var(--d, 0ms); }
        .rv[data-rv="left"] { transform: translateX(-32px); }
        .rv[data-rv="right"] { transform: translateX(32px); }
        .rv[data-rv="zoom"] { transform: scale(.94); }
        .rv.in { opacity: 1; transform: none; }

        /* Urutan pembuka hero (hanya sekali saat halaman dimuat) */
        .hero-in { opacity: 0; transform: translateY(18px); animation: heroUp .9s cubic-bezier(.2,.7,.2,1) forwards; animation-delay: var(--d, 0ms); }
        @keyframes heroUp { to { opacity: 1; transform: none; } }
        @keyframes float { 50% { transform: translateY(-9px); } }
        .float { animation: float 6s ease-in-out infinite; }
        @keyframes drift { 50% { transform: translate(28px, -18px) scale(1.08); } }
        .blob { position: absolute; border-radius: 9999px; filter: blur(80px); opacity: .28; animation: drift 16s ease-in-out infinite; }
        .hero-grid { background-image: linear-gradient(rgba(255,255,255,.045) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.045) 1px, transparent 1px); background-size: 44px 44px; -webkit-mask-image: radial-gradient(ellipse at 30% 40%, #000 30%, transparent 75%); mask-image: radial-gradient(ellipse at 30% 40%, #000 30%, transparent 75%); }

        /* Garis emas di bawah judul bagian */
        .ul-gold { position: relative; padding-bottom: .75rem; }
        .ul-gold::after { content: ""; position: absolute; left: 0; bottom: 0; height: 3px; width: 0; border-radius: 2px; background: #C9A227; transition: width .9s .35s ease; }
        .ul-gold.in::after { width: 56px; }

        /* Bar persentase suara */
        .bar > i { display: block; height: 100%; width: 0; border-radius: 9999px; background: linear-gradient(90deg, #0B1F3A, #C9A227); transition: width 1.4s cubic-bezier(.2,.7,.2,1) .35s; }
        .in .bar > i { width: var(--w); }

        .lift { transition: transform .3s ease, box-shadow .3s ease; }
        .lift:hover { transform: translateY(-5px); box-shadow: 0 18px 38px -18px rgba(11,31,58,.4); }

        /* Modal */
        #publicVisionModal.flex > div { animation: pop .28s cubic-bezier(.2,.8,.2,1); }
        @keyframes pop { from { opacity: 0; transform: translateY(14px) scale(.97); } }

        a:focus-visible, button:focus-visible { outline: 2px solid #C9A227; outline-offset: 3px; }

        @media (prefers-reduced-motion: reduce) {
            .rv, .hero-in { opacity: 1 !important; transform: none !important; animation: none !important; transition: none !important; }
            .float, .blob { animation: none; }
            .bar > i { transition: none; }
        }
    </style>
    <noscript><style>.rv, .hero-in { opacity: 1; transform: none; } .bar > i { width: var(--w); }</style></noscript>
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    @php
        $dashboardUrl = auth()->check()
            ? match (auth()->user()->role) {
                'admin' => route('admin.dashboard'),
                'committee' => route('committee.dashboard'),
                'student' => route('student.dashboard'),
                default => route('login'),
            }
            : route('login');

        // Satu definisi untuk BEM dan BLM agar tampilan keduanya selalu konsisten (Pasangan Calon Ketua & Wakil Ketua).
        $sections = [
            ['key' => 'bem', 'label' => 'Pemilihan BEM', 'fallback' => 'Pemilihan Ketua & Wakil Ketua BEM', 'heading' => 'Pasangan calon Ketua & Wakil Ketua BEM',
             'resultTitle' => 'Hasil resmi Ketua & Wakil Ketua BEM', 'prefix' => 'Paslon BEM', 'candidateLabel' => 'Pasangan Calon', 'chart' => 'publicBemChart',
             'election' => $bemElection, 'published' => $isBemPublished, 'recap' => $bemRecap, 'candidates' => $bemCandidates],
            ['key' => 'blm', 'label' => 'Pemilihan BLM', 'fallback' => 'Pemilihan Ketua & Wakil Ketua BLM', 'heading' => 'Pasangan calon Ketua & Wakil Ketua BLM',
             'resultTitle' => 'Hasil resmi Ketua & Wakil Ketua BLM', 'prefix' => 'Paslon BLM', 'candidateLabel' => 'Pasangan Calon', 'chart' => 'publicBlmChart',
             'election' => $blmElection, 'published' => $isBlmPublished, 'recap' => $blmRecap, 'candidates' => $blmCandidates],
        ];

        $charts = collect($sections)->filter(fn ($s) => $s['published'] && $s['recap'])->map(fn ($s) => [
            'id' => $s['chart'],
            'labels' => $s['recap']['candidates']->map(fn ($c) => 'No. ' . str_pad((string) $c->candidate_number, 2, '0', STR_PAD_LEFT))->values(),
            'votes' => $s['recap']['candidates']->pluck('votes_count')->values(),
        ])->values();
    @endphp

    <div id="sp" class="fixed top-0 left-0 z-50 h-[3px] w-full origin-left scale-x-0 bg-[#C9A227]"></div>

    <!-- Navbar -->
    <header id="nav" class="bg-[#0B1F3A]/95 backdrop-blur text-white sticky top-0 z-40 border-b border-[#C9A227]/30 transition-shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="#top" class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/logo-unsika.jpg') }}" alt="Logo UNSIKA Fakultas Hukum" class="w-10 h-10 rounded-full bg-white object-contain p-0.5 shrink-0">
                <img src="{{ asset('images/logo-fh.jpeg') }}" alt="Logo KPUM Fakultas Hukum" class="w-10 h-10 rounded-full bg-white object-contain p-0.5 shrink-0 -ml-1.5">
                <div class="min-w-0 hidden sm:block">
                    <p class="text-sm font-bold leading-tight truncate">E-Voting Fakultas Hukum</p>
                    <p class="text-[11px] text-[#C9A227] leading-tight">Pemilihan Raya BEM &amp; BLM</p>
                </div>
            </a>
            <div class="flex items-center gap-5">
                <nav class="hidden lg:flex items-center gap-5 text-sm font-medium text-slate-200">
                    <a href="#jadwal" class="hover:text-[#C9A227] transition">Jadwal</a>
                    <a href="#keunggulan" class="hover:text-[#C9A227] transition">Keunggulan</a>
                    <a href="#cara-voting" class="hover:text-[#C9A227] transition">Cara Voting</a>
                    <a href="#kandidat" class="hover:text-[#C9A227] transition">Kandidat</a>
                    <a href="#hasil-resmi" class="hover:text-[#C9A227] transition">Hasil Resmi</a>
                    @if ($announcements->isNotEmpty())
                        <a href="#pengumuman" class="hover:text-[#C9A227] transition">Pengumuman</a>
                    @endif
                </nav>
                <a href="{{ $dashboardUrl }}" class="px-4 py-2 rounded-lg bg-[#C9A227] hover:bg-[#d8b238] text-[#0B1F3A] text-sm font-bold transition">
                    {{ auth()->check() ? 'Dashboard saya' : 'Masuk' }}
                </a>
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section id="top" class="relative overflow-hidden bg-[#0B1F3A] text-white border-b-4 border-[#C9A227]">
        <div class="blob w-96 h-96 bg-[#C9A227] -top-24 -left-24"></div>
        <div class="blob w-[28rem] h-[28rem] bg-[#1E4FA8] -bottom-40 right-0" style="animation-delay:-6s"></div>
        <div class="hero-grid absolute inset-0"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 grid grid-cols-1 lg:grid-cols-5 gap-12 items-center">
            <div class="lg:col-span-3 space-y-6">
                <div class="hero-in flex items-center gap-4" style="--d:0ms">
                    <img src="{{ asset('images/logo-unsika.jpg') }}" alt="Logo UNSIKA Fakultas Hukum" class="w-16 h-16 rounded-full bg-white object-contain p-1 shadow-lg shrink-0">
                    <span class="h-10 w-px bg-[#C9A227]/60"></span>
                    <div>
                        <p class="text-sm font-semibold text-white leading-tight">Universitas Singaperbangsa Karawang</p>
                        <p class="text-sm text-[#C9A227] leading-tight">Fakultas Hukum</p>
                    </div>
                </div>

                <h1 class="hero-in font-display text-3xl sm:text-5xl font-bold leading-[1.15]" style="--d:150ms">
                    Pemilihan Raya Ketua &amp; Wakil Ketua BEM serta BLM Fakultas Hukum
                </h1>
                <p class="hero-in text-base text-slate-300 max-w-xl leading-relaxed" style="--d:300ms">
                    Gunakan hak pilih Anda secara langsung, bebas, dan rahasia melalui bilik suara elektronik. Pantau jadwal hitung mundur, kenali para kandidat, dan lihat hasil resmi setelah disahkan.
                </p>
                <div class="hero-in flex flex-wrap items-center gap-3 pt-1" style="--d:450ms">
                    <a href="{{ $dashboardUrl }}" class="px-6 py-3 rounded-lg bg-[#C9A227] hover:bg-[#d8b238] text-[#0B1F3A] text-sm font-bold shadow-lg shadow-black/20 transition">
                        {{ auth()->check() ? 'Buka bilik suara' : 'Masuk dengan NIM' }}
                    </a>
                    @guest
                        <a href="{{ route('voter.reregister.request') }}" class="px-6 py-3 rounded-lg bg-white/10 hover:bg-white/20 border border-[#C9A227]/50 text-white text-sm font-semibold transition">
                            Registrasi Ulang DPS
                        </a>
                    @endguest
                    <a href="#kandidat" class="px-6 py-3 rounded-lg border border-white/25 hover:bg-white/10 text-white text-sm font-semibold transition">
                        Kenali kandidat
                    </a>
                </div>
            </div>

            <div class="hero-in lg:col-span-2" style="--d:350ms">
                <div class="float rounded-3xl bg-white/[0.07] backdrop-blur border border-white/15 p-8 text-center shadow-2xl shadow-black/30">
                    <img src="{{ asset('images/logo-fh.jpeg') }}" alt="Logo Komisi Pemilihan Umum Mahasiswa Fakultas Hukum" class="w-36 h-36 mx-auto rounded-full bg-white object-contain p-1.5 shadow-lg ring-4 ring-[#C9A227]/40">
                    <p class="mt-6 text-sm text-slate-300">Daftar pemilih tetap</p>
                    <p class="font-display text-5xl font-bold text-white" data-count="{{ (int) $activeVotersCount }}">{{ number_format($activeVotersCount) }}</p>
                    <p class="mt-1 text-sm text-slate-300">mahasiswa aktif yang berhak memilih</p>
                </div>
            </div>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-24">

        <!-- Jadwal & Hitung Mundur Menuju Pemilihan -->
        <section id="jadwal" class="scroll-mt-24 space-y-8">
            <div class="rv ul-gold">
                <p class="text-sm font-semibold text-[#9A7B10]">Tahapan &amp; hitung mundur pelaksanaan</p>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#0B1F3A]">Jadwal dan waktu menuju pemilihan</h2>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach ($sections as $s)
                    @php
                        $e = $s['election'];
                        $phase = $e?->phase ?? 'unscheduled';

                        [$stLabel, $stClass] = match ($phase) {
                            'upcoming' => ['Menuju pemilihan', 'bg-amber-100 text-amber-800 border border-amber-200'],
                            'ongoing' => ['Sedang berlangsung', 'bg-emerald-100 text-emerald-800 border border-emerald-200'],
                            'ended' => ['Pemilihan selesai', 'bg-slate-200 text-slate-700'],
                            default => ['Tahap persiapan', 'bg-slate-100 text-slate-600'],
                        };

                        $targetIso = match ($phase) {
                            'upcoming' => $e?->starts_at?->toIso8601String(),
                            'ongoing' => $e?->ends_at?->toIso8601String(),
                            default => null,
                        };
                    @endphp
                    <div class="rv" data-rv="{{ $loop->first ? 'left' : 'right' }}">
                        <div class="lift h-full bg-white rounded-2xl p-6 border border-slate-200/80 border-t-4 border-t-[#C9A227] shadow-sm flex flex-col justify-between space-y-5"
                             data-countdown-card
                             data-phase="{{ $phase }}"
                             data-target="{{ $targetIso ?? '' }}">
                            <div class="space-y-3">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-sm font-bold text-[#0B1F3A]">{{ $s['label'] }}</span>
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $stClass }}">
                                        @if ($phase === 'ongoing')
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        @elseif ($phase === 'upcoming')
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-ping"></span>
                                        @endif
                                        {{ $stLabel }}
                                    </span>
                                </div>

                                <h3 class="font-display text-lg font-bold text-[#0B1F3A] leading-snug">
                                    {{ $e?->name ?? $s['fallback'] }}
                                </h3>

                                <!-- Kotak Hitung Mundur Real-Time -->
                                @if ($targetIso && in_array($phase, ['upcoming', 'ongoing'], true))
                                    <div class="pt-1 space-y-2.5">
                                        <p class="text-xs font-semibold text-slate-500">
                                            {{ $phase === 'upcoming' ? 'Hitung mundur menuju pembukaan bilik suara:' : 'Sisa waktu pemungutan suara sebelum ditutup:' }}
                                        </p>
                                        <div class="grid grid-cols-4 gap-2.5 text-center">
                                            <div class="rounded-xl bg-slate-50 border border-slate-200/90 py-3 px-2">
                                                <span class="block font-display text-2xl sm:text-3xl font-bold text-[#0B1F3A]" data-days>00</span>
                                                <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mt-1">Hari</span>
                                            </div>
                                            <div class="rounded-xl bg-slate-50 border border-slate-200/90 py-3 px-2">
                                                <span class="block font-display text-2xl sm:text-3xl font-bold text-[#0B1F3A]" data-hours>00</span>
                                                <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mt-1">Jam</span>
                                            </div>
                                            <div class="rounded-xl bg-slate-50 border border-slate-200/90 py-3 px-2">
                                                <span class="block font-display text-2xl sm:text-3xl font-bold text-[#0B1F3A]" data-minutes>00</span>
                                                <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-500 mt-1">Menit</span>
                                            </div>
                                            <div class="rounded-xl bg-[#0B1F3A] border border-[#C9A227]/40 py-3 px-2">
                                                <span class="block font-display text-2xl sm:text-3xl font-bold text-[#C9A227]" data-seconds>00</span>
                                                <span class="block text-[11px] font-semibold uppercase tracking-wider text-slate-300 mt-1">Detik</span>
                                            </div>
                                        </div>
                                    </div>
                                @elseif ($phase === 'ongoing')
                                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-xs text-emerald-800">
                                        Pemungutan suara sedang berlangsung. Silakan masuk menggunakan akun DPT Anda untuk memilih.
                                    </div>
                                @elseif ($phase === 'ended')
                                    <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-600">
                                        {{ $s['published'] ? 'Pemilihan telah selesai dan hasil resmi telah dipublikasikan.' : 'Masa pemungutan suara telah berakhir. Menunggu pengesahan hasil resmi.' }}
                                    </div>
                                @else
                                    <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 p-4 text-xs text-slate-500">
                                        Jadwal pelaksanaan pemilihan sedang dipersiapkan oleh panitia.
                                    </div>
                                @endif
                            </div>

                            <!-- Informasi Tanggal Mulai & Berakhir -->
                            <div class="pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-slate-600">
                                <div class="rounded-lg bg-slate-50 px-3 py-2">
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Waktu Mulai</span>
                                    <span class="font-semibold text-[#0B1F3A]">
                                        {{ $e?->starts_at ? $e->starts_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Menunggu jadwal' }}
                                    </span>
                                </div>
                                <div class="rounded-lg bg-slate-50 px-3 py-2">
                                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400">Waktu Selesai</span>
                                    <span class="font-semibold text-[#0B1F3A]">
                                        {{ $e?->ends_at ? $e->ends_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Menunggu jadwal' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Keunggulan Sistem E-Voting (6 Fitur Utama) -->
        <section id="keunggulan" class="scroll-mt-24 space-y-10">
            <div class="rv ul-gold">
                <p class="text-sm font-semibold text-[#9A7B10]">Jadi lebih mudah &amp; transparan</p>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#0B1F3A]">Voting Dengan E-Voting FH UNSIKA</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- 1. Meningkatkan Kepercayaan -->
                <div class="rv" style="--d:0ms">
                    <div class="lift h-full bg-white rounded-2xl border border-slate-200/80 p-8 text-center shadow-sm flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl bg-[#0B1F3A] text-[#C9A227] flex items-center justify-center shadow-md mb-5 ring-4 ring-[#C9A227]/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-[#0B1F3A] mb-2">Meningkatkan Kepercayaan</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Dengan sistem daring terenkripsi dan jejak audit panitia yang transparan, integritas setiap suara mahasiswa tetap terjaga.
                        </p>
                    </div>
                </div>

                <!-- 2. Mudah Dalam Melakukan Voting -->
                <div class="rv" style="--d:90ms">
                    <div class="lift h-full bg-white rounded-2xl border border-slate-200/80 p-8 text-center shadow-sm flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl bg-[#0B1F3A] text-[#C9A227] flex items-center justify-center shadow-md mb-5 ring-4 ring-[#C9A227]/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-[#0B1F3A] mb-2">Mudah Dalam Melakukan Voting</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Mahasiswa cukup masuk menggunakan akun NIM terdaftar untuk menyalurkan hak pilih tanpa perlu datang ke lokasi TPS fisik.
                        </p>
                    </div>
                </div>

                <!-- 3. Mengurangi Penumpukan -->
                <div class="rv" style="--d:180ms">
                    <div class="lift h-full bg-white rounded-2xl border border-slate-200/80 p-8 text-center shadow-sm flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl bg-[#0B1F3A] text-[#C9A227] flex items-center justify-center shadow-md mb-5 ring-4 ring-[#C9A227]/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-[#0B1F3A] mb-2">Mengurangi Penumpukan</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Pelaksanaan pemilihan menjadi lebih tertib dan efisien karena seluruh pemilih dapat mengakses bilik suara kapan saja sesuai jadwal.
                        </p>
                    </div>
                </div>

                <!-- 4. Real Time -->
                <div class="rv" style="--d:270ms">
                    <div class="lift h-full bg-white rounded-2xl border border-slate-200/80 p-8 text-center shadow-sm flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl bg-[#0B1F3A] text-[#C9A227] flex items-center justify-center shadow-md mb-5 ring-4 ring-[#C9A227]/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-[#0B1F3A] mb-2">Real Time</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Tingkat partisipasi pemilih terpantau secara langsung dan hasil rekapitulasi resmi ditampilkan segera setelah disahkan.
                        </p>
                    </div>
                </div>

                <!-- 5. Terdata Dengan Akurat -->
                <div class="rv" style="--d:360ms">
                    <div class="lift h-full bg-white rounded-2xl border border-slate-200/80 p-8 text-center shadow-sm flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl bg-[#0B1F3A] text-[#C9A227] flex items-center justify-center shadow-md mb-5 ring-4 ring-[#C9A227]/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                            </svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-[#0B1F3A] mb-2">Terdata Dengan Akurat</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Data Daftar Pemilih Tetap (DPT) terverifikasi berdasarkan NIM mahasiswa aktif sehingga mencegah pemungutan suara ganda.
                        </p>
                    </div>
                </div>

                <!-- 6. Memudahkan Penghitungan -->
                <div class="rv" style="--d:450ms">
                    <div class="lift h-full bg-white rounded-2xl border border-slate-200/80 p-8 text-center shadow-sm flex flex-col items-center">
                        <div class="w-16 h-16 rounded-2xl bg-[#0B1F3A] text-[#C9A227] flex items-center justify-center shadow-md mb-5 ring-4 ring-[#C9A227]/20">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                            </svg>
                        </div>
                        <h3 class="font-display text-lg font-bold text-[#0B1F3A] mb-2">Memudahkan Penghitungan</h3>
                        <p class="text-sm text-slate-600 leading-relaxed">
                            Sistem merekapitulasi suara sah secara otomatis dan presisi untuk pemilihan Ketua &amp; Wakil Ketua BEM maupun BLM.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Cara Mengikuti Voting! -->
        <section id="cara-voting" class="scroll-mt-24">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-8 sm:p-12">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <!-- Kolom Kiri: Langkah-Langkah Voting -->
                    <div class="lg:col-span-6 space-y-6 rv" data-rv="left">
                        <div class="ul-gold in">
                            <p class="text-sm font-semibold text-[#9A7B10]">Panduan pemilih</p>
                            <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#0B1F3A]">Cara Mengikuti Voting!</h2>
                        </div>

                        <p class="text-sm text-slate-600 leading-relaxed">
                            Pastikan Anda sudah memiliki akun dan terdaftar dalam Daftar Pemilih Tetap (DPT) sistem e-voting Fakultas Hukum UNSIKA. Jika belum terdaftar, silakan lakukan <a href="{{ route('voter.reregister.request') }}" class="font-semibold text-[#0B1F3A] underline decoration-[#C9A227] decoration-2 underline-offset-2 hover:text-[#9A7B10]">Registrasi Ulang DPS</a> atau hubungi panitia KPUM.
                        </p>

                        <ol class="space-y-4">
                            @php
                                $steps = [
                                    ['title' => 'Login', 'desc' => 'Masuk ke sistem menggunakan NIM dan kata sandi akun pemilih Anda.'],
                                    ['title' => 'Pilih Menu Voting', 'desc' => 'Akses bilik suara untuk pemilihan Ketua & Wakil Ketua BEM serta BLM.'],
                                    ['title' => 'Pilih Kandidat', 'desc' => 'Tinjau profil serta visi misi pasangan calon sebelum menentukan pilihan.'],
                                    ['title' => 'Klik Tombol Voting', 'desc' => 'Konfirmasi dan kirimkan suara sah Anda secara langsung dan rahasia.'],
                                    ['title' => 'Selesai', 'desc' => 'Suara Anda tercatat aman dan bukti partisipasi otomatis diterbitkan.'],
                                ];
                            @endphp

                            @foreach ($steps as $idx => $step)
                                <li class="flex items-start gap-4">
                                    <span class="mt-0.5 w-7 h-7 rounded-full border-2 border-[#0B1F3A] bg-[#C9A227]/15 text-[#0B1F3A] flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-sm font-bold text-[#0B1F3A]">{{ $idx + 1 }}. {{ $step['title'] }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5 leading-relaxed">{{ $step['desc'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>

                        <div class="pt-2 flex flex-wrap items-center gap-3">
                            <a href="{{ $dashboardUrl }}" class="px-5 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-bold shadow-sm transition">
                                {{ auth()->check() ? 'Ke Bilik Suara Sekarang' : 'Mulai Login Pemilih' }}
                            </a>
                            @guest
                                <a href="{{ route('voter.reregister.request') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 hover:border-[#0B1F3A] text-slate-700 hover:text-[#0B1F3A] text-xs font-semibold transition">
                                    Cek / Ajukan DPS
                                </a>
                            @endguest
                        </div>
                    </div>

                    <!-- Kolom Kanan: Ilustrasi Vektor Digital E-Voting -->
                    <div class="lg:col-span-6 flex items-center justify-center rv" data-rv="right">
                        <svg viewBox="0 0 520 380" class="w-full max-w-md h-auto drop-shadow-sm" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M98 115C134 55 225 32 308 52C391 72 465 132 468 205C471 278 403 338 316 346C229 354 118 332 76 268C34 204 62 175 98 115Z" fill="#EEF3FA"/>
                            <circle cx="425" cy="92" r="24" fill="#C9A227" fill-opacity="0.22"/>
                            <circle cx="92" cy="295" r="18" fill="#0B1F3A" fill-opacity="0.1"/>

                            <rect x="118" y="76" width="256" height="176" rx="16" fill="#0B1F3A"/>
                            <rect x="130" y="88" width="232" height="142" rx="10" fill="#FFFFFF"/>
                            <rect x="130" y="88" width="232" height="24" rx="10" fill="#163560"/>
                            <circle cx="145" cy="100" r="3.5" fill="#C9A227"/>
                            <circle cx="156" cy="100" r="3.5" fill="#94A3B8"/>
                            <circle cx="167" cy="100" r="3.5" fill="#94A3B8"/>

                            <rect x="146" y="124" width="92" height="92" rx="10" fill="#F8FAFC" stroke="#CBD5E1" stroke-width="2"/>
                            <circle cx="192" cy="152" r="14" fill="#0B1F3A"/>
                            <rect x="164" y="174" width="56" height="8" rx="4" fill="#0B1F3A"/>
                            <rect x="172" y="188" width="40" height="6" rx="3" fill="#94A3B8"/>
                            <rect x="168" y="200" width="48" height="10" rx="5" fill="#C9A227"/>

                            <rect x="254" y="124" width="92" height="92" rx="10" fill="#FFFBEB" stroke="#C9A227" stroke-width="2.5"/>
                            <circle cx="300" cy="152" r="14" fill="#1E4FA8"/>
                            <rect x="272" y="174" width="56" height="8" rx="4" fill="#0B1F3A"/>
                            <rect x="280" y="188" width="40" height="6" rx="3" fill="#94A3B8"/>
                            <rect x="276" y="200" width="48" height="10" rx="5" fill="#0B1F3A"/>
                            <circle cx="336" cy="134" r="11" fill="#10B981"/>
                            <path d="M331 134L334.5 137.5L341.5 130.5" stroke="#FFFFFF" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>

                            <path d="M226 252H266L274 282H218L226 252Z" fill="#1E3A5F"/>
                            <rect x="192" y="280" width="108" height="10" rx="5" fill="#0B1F3A"/>

                            <g>
                                <rect x="348" y="54" width="112" height="78" rx="14" fill="#FFFFFF" stroke="#E2E8F0" stroke-width="2"/>
                                <rect x="368" y="96" width="14" height="22" rx="4" fill="#CBD5E1"/>
                                <rect x="390" y="82" width="14" height="36" rx="4" fill="#C9A227"/>
                                <rect x="412" y="70" width="14" height="48" rx="4" fill="#0B1F3A"/>
                                <rect x="434" y="88" width="14" height="30" rx="4" fill="#1E4FA8"/>
                            </g>

                            <g>
                                <rect x="362" y="168" width="84" height="148" rx="16" fill="#0B1F3A"/>
                                <rect x="369" y="180" width="70" height="122" rx="10" fill="#FFFFFF"/>
                                <rect x="394" y="173" width="20" height="3" rx="1.5" fill="#64748B"/>
                                <circle cx="404" cy="222" r="20" fill="#FEF3C7"/>
                                <path d="M395 222L401 228L414 215" stroke="#0B1F3A" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
                                <rect x="382" y="252" width="44" height="8" rx="4" fill="#0B1F3A"/>
                                <rect x="388" y="266" width="32" height="6" rx="3" fill="#94A3B8"/>
                                <rect x="380" y="280" width="48" height="14" rx="7" fill="#C9A227"/>
                            </g>

                            <g>
                                <rect x="74" y="206" width="88" height="92" rx="14" fill="#FFFFFF" stroke="#CBD5E1" stroke-width="2"/>
                                <rect x="92" y="224" width="52" height="8" rx="4" fill="#0B1F3A"/>
                                <path d="M104 228L112 192L136 198L128 228H104Z" fill="#C9A227"/>
                                <circle cx="118" cy="264" r="16" fill="#0B1F3A"/>
                                <path d="M111 264L116 269L125 259" stroke="#C9A227" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </g>

                            <line x1="64" y1="318" x2="458" y2="318" stroke="#CBD5E1" stroke-width="3" stroke-linecap="round"/>
                        </svg>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kandidat -->
        <section id="kandidat" class="scroll-mt-24 space-y-12">
            <div class="rv ul-gold">
                <p class="text-sm font-semibold text-[#9A7B10]">Profil peserta pemilihan</p>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#0B1F3A]">Pasangan calon resmi BEM dan BLM</h2>
            </div>

            @foreach ($sections as $s)
                <div class="space-y-5">
                    <h3 class="rv font-display text-lg font-bold text-[#0B1F3A]">{{ $s['heading'] }}</h3>

                    @if ($s['candidates']->isEmpty())
                        <div class="rv bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center text-sm text-slate-500">
                            Belum ada pasangan calon yang diverifikasi panitia.
                        </div>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach ($s['candidates'] as $c)
                                @php
                                    $num = str_pad((string) $c->candidate_number, 2, '0', STR_PAD_LEFT);
                                    $name = $c->chairman_name ?? $c->name;
                                @endphp
                                <div class="rv" data-rv="zoom" style="--d:{{ ($loop->index % 3) * 110 }}ms">
                                    <div class="lift h-full bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
                                        <div class="p-6 flex items-center gap-4">
                                            @if ($c->photo)
                                                <div class="w-32 h-24 rounded-xl bg-slate-100 border-2 border-[#C9A227] overflow-hidden shrink-0">
                                                    <img src="{{ asset('storage/' . $c->photo) }}" alt="Foto {{ $name }}" loading="lazy" class="w-full h-full object-cover object-top">
                                                </div>
                                            @else
                                                <div class="w-32 h-24 rounded-xl bg-[#0B1F3A] text-[#C9A227] font-display font-bold text-2xl flex items-center justify-center shrink-0">{{ $num }}</div>
                                            @endif
                                            <div class="min-w-0">
                                                <span class="inline-block px-2 py-0.5 rounded-md bg-[#C9A227]/20 text-[#0B1F3A] text-xs font-bold mb-1">Nomor urut {{ $num }}</span>
                                                <p class="text-base font-bold text-[#0B1F3A] leading-snug">{{ $name }}</p>
                                                <p class="text-sm text-slate-500">{{ $c->vice_chairman_name ? 'Wakil: ' . $c->vice_chairman_name : $s['candidateLabel'] }}</p>
                                            </div>
                                        </div>
                                        <div class="px-6 py-3 bg-slate-50 border-t border-slate-100">
                                            <button type="button"
                                                    onclick="openPublicVisionModal({{ \Illuminate\Support\Js::from($s['prefix'] . ' No. ' . $num . ' — ' . ($c->vice_chairman_name ? $name . ' & ' . $c->vice_chairman_name : $name)) }}, {{ \Illuminate\Support\Js::from($c->vision) }}, {{ \Illuminate\Support\Js::from($c->mission) }})"
                                                    class="text-sm font-semibold text-[#0B1F3A] hover:text-[#9A7B10] transition cursor-pointer">
                                                Baca visi dan misi
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </section>

        <!-- Hasil resmi -->
        <section id="hasil-resmi" class="scroll-mt-24 space-y-8">
            <div class="rv ul-gold">
                <p class="text-sm font-semibold text-[#9A7B10]">Pengumuman resmi</p>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#0B1F3A]">Hasil perolehan suara</h2>
                <p class="text-sm text-slate-500 mt-1 max-w-2xl">Hasil dipublikasikan setelah pemungutan suara ditutup dan disahkan secara resmi.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach ($sections as $s)
                    @php $r = $s['recap']; @endphp
                    <div class="rv" style="--d:{{ $loop->index * 120 }}ms">
                        <div class="h-full bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between gap-3">
                                <h3 class="text-sm font-bold text-white">{{ $s['resultTitle'] }}</h3>
                                @if ($s['published'])
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#C9A227] text-[#0B1F3A] shrink-0">Sah dan dipublikasikan</span>
                                @endif
                            </div>

                            <div class="p-6">
                                @if ($s['published'] && $r)
                                    <div class="space-y-5">
                                        <div class="relative h-52"><canvas id="{{ $s['chart'] }}"></canvas></div>

                                        <div class="divide-y divide-slate-100 text-sm">
                                            @foreach ($r['candidates'] as $c)
                                                @php $win = $r['leadingCandidateId'] === $c->id; @endphp
                                                <div class="rv py-3 space-y-2 {{ $win ? 'bg-amber-50/70 -mx-3 px-3 rounded-xl' : '' }}" style="--d:{{ $loop->index * 90 }}ms">
                                                    <div class="flex items-start justify-between gap-3">
                                                        <div class="min-w-0">
                                                            <p class="font-bold text-[#0B1F3A]">
                                                                No. {{ str_pad((string) $c->candidate_number, 2, '0', STR_PAD_LEFT) }} &mdash; {{ $c->chairman_name ?? $c->name }}
                                                                @if ($win)<span class="ml-1 px-2 py-0.5 rounded-full text-xs font-bold bg-[#C9A227] text-[#0B1F3A]">Suara terbanyak</span>@endif
                                                            </p>
                                                            @if ($c->vice_chairman_name)<p class="text-slate-500">Wakil: {{ $c->vice_chairman_name }}</p>@endif
                                                        </div>
                                                        <div class="text-right shrink-0">
                                                            <p class="font-bold text-[#0B1F3A]">{{ number_format($c->votes_count) }} suara</p>
                                                            <p class="text-slate-500">{{ $c->vote_percentage }}%</p>
                                                        </div>
                                                    </div>
                                                    <div class="bar h-2 rounded-full bg-slate-100 overflow-hidden" style="--w:{{ min(100, max(0, (float) $c->vote_percentage)) }}%"><i></i></div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="pt-3 border-t border-slate-200 flex items-center justify-between text-sm text-slate-600">
                                            <span>Total suara sah: <strong>{{ number_format($r['totalBallots']) }}</strong></span>
                                            <span>Partisipasi: <strong>{{ $r['participationRate'] }}%</strong></span>
                                        </div>
                                    </div>
                                @else
                                    <div class="py-10 text-center space-y-2">
                                        <p class="font-semibold text-slate-700">Hasil {{ $s['label'] }} belum dipublikasikan</p>
                                        <p class="text-sm text-slate-500 max-w-sm mx-auto leading-relaxed">Perolehan suara akan muncul di sini setelah pemungutan suara ditutup dan disahkan.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Pengumuman -->
        @if ($announcements->isNotEmpty())
            <section id="pengumuman" class="scroll-mt-24 space-y-8">
                <div class="rv ul-gold">
                    <p class="text-sm font-semibold text-[#9A7B10]">Papan informasi</p>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#0B1F3A]">Pengumuman pemilihan</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($announcements as $a)
                        <article class="rv" style="--d:{{ ($loop->index % 3) * 110 }}ms">
                            <div class="lift h-full bg-white rounded-2xl border border-slate-200/80 border-l-4 border-l-[#C9A227] shadow-sm p-6 space-y-2">
                                <p class="text-xs font-semibold text-[#9A7B10]">{{ ($a->published_at ?? $a->created_at)?->translatedFormat('d M Y') }}</p>
                                <h3 class="font-display text-base font-bold text-[#0B1F3A] leading-snug">{{ $a->title }}</h3>
                                <p class="text-sm text-slate-600 leading-relaxed whitespace-pre-line">{{ $a->content }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <!-- Footer Informatif Kampus UNSIKA & Fakultas Hukum UNSIKA -->
    <footer class="relative overflow-hidden bg-[#0B1F3A] text-slate-300 border-t-4 border-[#C9A227]">
        <div class="pointer-events-none absolute -bottom-24 -left-24 w-96 h-96 rounded-full bg-[#163560]/60 blur-2xl"></div>
        <div class="pointer-events-none absolute -top-24 right-0 w-96 h-96 rounded-full bg-[#C9A227]/10 blur-3xl"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/15">

                <!-- Kolom 1: Identitas, Alamat, Kontak & Media Sosial Resmi UNSIKA / FH UNSIKA -->
                <div class="lg:col-span-5 space-y-5">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('images/logo-unsika.jpg') }}" alt="Logo UNSIKA" class="w-12 h-12 rounded-full bg-white object-contain p-0.5 shrink-0">
                        <img src="{{ asset('images/logo-fh.jpeg') }}" alt="Logo FH UNSIKA" class="w-12 h-12 rounded-full bg-white object-contain p-0.5 shrink-0 -ml-2">
                        <div>
                            <p class="font-display text-base font-bold text-white leading-snug">Fakultas Hukum UNSIKA</p>
                            <p class="text-xs text-[#C9A227]">Universitas Singaperbangsa Karawang</p>
                        </div>
                    </div>

                    <p class="text-sm text-slate-300 leading-relaxed">
                        Jl. HS. Ronggowaluyo, Puseurjaya, Kec. Telukjambe Timur,<br>
                        Kabupaten Karawang, Jawa Barat 41361 — Indonesia
                    </p>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs text-slate-300">
                        <div class="space-y-1.5">
                            <p class="flex items-center gap-2">
                                <span class="text-[#C9A227] font-semibold">Telp UNSIKA:</span>
                                <span>(0267) 641177</span>
                            </p>
                            <p class="flex items-center gap-2">
                                <span class="text-[#C9A227] font-semibold">Layanan FH:</span>
                                <span>+62 822-4966-9090</span>
                            </p>
                        </div>
                        <div class="space-y-1.5">
                            <p class="flex items-center gap-2">
                                <span class="text-[#C9A227] font-semibold">Email FH:</span>
                                <a href="mailto:fh@unsika.ac.id" class="hover:text-[#C9A227] transition">fh@unsika.ac.id</a>
                            </p>
                            <p class="flex items-center gap-2">
                                <span class="text-[#C9A227] font-semibold">Email Kampus:</span>
                                <a href="mailto:info@unsika.ac.id" class="hover:text-[#C9A227] transition">info@unsika.ac.id</a>
                            </p>
                        </div>
                    </div>

                    <div class="pt-1 space-y-2.5">
                        <p class="text-xs font-bold uppercase tracking-wider text-white">Kanal &amp; Media Sosial Resmi</p>
                        <div class="flex items-center gap-3">
                            <a href="https://unsika.ac.id" target="_blank" rel="noopener noreferrer" aria-label="Website Resmi UNSIKA" title="Website Resmi UNSIKA"
                               class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#C9A227] text-white hover:text-[#0B1F3A] flex items-center justify-center transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                </svg>
                            </a>
                            <a href="https://www.instagram.com/official.unsika" target="_blank" rel="noopener noreferrer" aria-label="Instagram Official UNSIKA" title="Instagram @official.unsika"
                               class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#C9A227] text-white hover:text-[#0B1F3A] flex items-center justify-center transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>
                            </a>
                            <a href="https://www.facebook.com/unsikaofficial" target="_blank" rel="noopener noreferrer" aria-label="Facebook UNSIKA" title="Facebook Universitas Singaperbangsa Karawang"
                               class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#C9A227] text-white hover:text-[#0B1F3A] flex items-center justify-center transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M22.675 0h-21.35c-.732 0-1.325.593-1.325 1.325v21.351c0 .731.593 1.324 1.325 1.324h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.325v-21.35c0-.732-.593-1.325-1.325-1.325z"/>
                                </svg>
                            </a>
                            <a href="https://x.com/UnsikaOfficial" target="_blank" rel="noopener noreferrer" aria-label="X Twitter UNSIKA" title="X @UnsikaOfficial"
                               class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#C9A227] text-white hover:text-[#0B1F3A] flex items-center justify-center transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                </svg>
                            </a>
                            <a href="https://www.youtube.com/@UNSIKAOfficial" target="_blank" rel="noopener noreferrer" aria-label="YouTube UNSIKA Official" title="YouTube UNSIKA Official"
                               class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#C9A227] text-white hover:text-[#0B1F3A] flex items-center justify-center transition">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Kolom 2: Navigasi Portal E-Voting -->
                <div class="lg:col-span-2 space-y-3">
                    <h3 class="text-sm font-bold text-white tracking-wide">Navigasi Portal</h3>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li><a href="#top" class="hover:text-[#C9A227] transition">Beranda</a></li>
                        <li><a href="#jadwal" class="hover:text-[#C9A227] transition">Jadwal Pemilihan</a></li>
                        <li><a href="#keunggulan" class="hover:text-[#C9A227] transition">Keunggulan Sistem</a></li>
                        <li><a href="#cara-voting" class="hover:text-[#C9A227] transition">Cara Mengikuti Voting</a></li>
                        <li><a href="#kandidat" class="hover:text-[#C9A227] transition">Pasangan Calon</a></li>
                        <li><a href="#hasil-resmi" class="hover:text-[#C9A227] transition">Hasil Resmi</a></li>
                    </ul>
                </div>

                <!-- Kolom 3: Kampus & Fakultas Hukum -->
                <div class="lg:col-span-3 space-y-3">
                    <h3 class="text-sm font-bold text-white tracking-wide">Kampus &amp; Fakultas</h3>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li>
                            <a href="https://unsika.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#C9A227] transition">
                                Website Resmi UNSIKA
                            </a>
                        </li>
                        <li>
                            <a href="https://fh.unsika.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#C9A227] transition">
                                Fakultas Hukum UNSIKA
                            </a>
                        </li>
                        <li>
                            <a href="https://journal-fh.unsika.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#C9A227] transition">
                                Jurnal Hukum De Juncto Delicti
                            </a>
                        </li>
                        <li>
                            <a href="https://pmb.unsika.ac.id" target="_blank" rel="noopener noreferrer" class="hover:text-[#C9A227] transition">
                                Penerimaan Mahasiswa Baru
                            </a>
                        </li>
                        <li class="pt-1 text-xs text-slate-400 leading-relaxed">
                            Program Studi: S1 Ilmu Hukum &amp; S2 Magister Ilmu Hukum — Fakultas Hukum UNSIKA.
                        </li>
                    </ul>
                </div>

                <!-- Kolom 4: Layanan Pemilih -->
                <div class="lg:col-span-2 space-y-3">
                    <h3 class="text-sm font-bold text-white tracking-wide">Layanan Pemilih</h3>
                    <ul class="space-y-2.5 text-sm text-slate-300">
                        <li>
                            <a href="{{ $dashboardUrl }}" class="hover:text-[#C9A227] transition">
                                {{ auth()->check() ? 'Dashboard Saya' : 'Masuk dengan NIM' }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('voter.reregister.request') }}" class="hover:text-[#C9A227] transition">
                                Registrasi Ulang DPS
                            </a>
                        </li>
                        @if ($announcements->isNotEmpty())
                            <li>
                                <a href="#pengumuman" class="hover:text-[#C9A227] transition">
                                    Pengumuman KPUM
                                </a>
                            </li>
                        @endif
                        <li>
                            <a href="mailto:fh@unsika.ac.id" class="hover:text-[#C9A227] transition">
                                Bantuan &amp; Pengaduan
                            </a>
                        </li>
                    </ul>
                </div>

            </div>

            <!-- Baris Hak Cipta Bawah -->
            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
                <p>&copy; {{ date('Y') }} Komisi Pemilihan Umum Mahasiswa (KPUM) Fakultas Hukum — Universitas Singaperbangsa Karawang.</p>
                <p class="text-[#C9A227] font-medium">Luber &amp; Jurdil • Demokrasi Mahasiswa FH UNSIKA</p>
            </div>
        </div>
    </footer>

    <!-- Modal visi dan misi -->
    <div id="publicVisionModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-labelledby="publicModalTitle">
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-xl border border-slate-200 overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h3 id="publicModalTitle" class="text-sm font-bold text-white pr-4">Visi &amp; misi pasangan calon</h3>
                <button type="button" onclick="closePublicVisionModal()" aria-label="Tutup" class="text-slate-300 hover:text-white p-1 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto text-sm">
                <div>
                    <p class="text-sm font-bold text-[#9A7B10] mb-1">Visi</p>
                    <div id="publicModalVision" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 leading-relaxed whitespace-pre-line"></div>
                </div>
                <div>
                    <p class="text-sm font-bold text-[#9A7B10] mb-1">Misi</p>
                    <div id="publicModalMission" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 leading-relaxed whitespace-pre-line"></div>
                </div>
            </div>
            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 text-right">
                <button type="button" onclick="closePublicVisionModal()" class="px-5 py-2 rounded-lg bg-[#0B1F3A] text-white text-sm font-semibold hover:bg-[#132F56] transition cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        const modal = document.getElementById('publicVisionModal');
        function openPublicVisionModal(title, vision, mission) {
            document.getElementById('publicModalTitle').textContent = title;
            document.getElementById('publicModalVision').textContent = vision || '-';
            document.getElementById('publicModalMission').textContent = mission || '-';
            modal.classList.remove('hidden'); modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        }
        function closePublicVisionModal() {
            modal.classList.add('hidden'); modal.classList.remove('flex');
            document.body.style.overflow = '';
        }
        modal.addEventListener('click', e => { if (e.target === modal) closePublicVisionModal(); });
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closePublicVisionModal(); });

        document.addEventListener('DOMContentLoaded', () => {
            const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;

            document.querySelectorAll('[data-countdown-card]').forEach(card => {
                const targetStr = card.getAttribute('data-target');
                if (!targetStr) return;

                const targetTime = new Date(targetStr).getTime();
                const daysEl = card.querySelector('[data-days]');
                const hoursEl = card.querySelector('[data-hours]');
                const minutesEl = card.querySelector('[data-minutes]');
                const secondsEl = card.querySelector('[data-seconds]');

                if (!daysEl || !hoursEl || !minutesEl || !secondsEl) return;

                const pad = num => String(num).padStart(2, '0');

                const updateTimer = () => {
                    const diff = targetTime - Date.now();
                    if (diff <= 0) {
                        daysEl.textContent = '00';
                        hoursEl.textContent = '00';
                        minutesEl.textContent = '00';
                        secondsEl.textContent = '00';
                        clearInterval(intervalId);
                        setTimeout(() => window.location.reload(), 1200);
                        return;
                    }

                    const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((diff % (1000 * 60)) / 1000);

                    daysEl.textContent = pad(days);
                    hoursEl.textContent = pad(hours);
                    minutesEl.textContent = pad(minutes);
                    secondsEl.textContent = pad(seconds);
                };

                updateTimer();
                const intervalId = setInterval(updateTimer, 1000);
            });

            const reveal = new IntersectionObserver(entries => entries.forEach(en => {
                if (en.isIntersecting) { en.target.classList.add('in'); reveal.unobserve(en.target); }
            }), { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
            document.querySelectorAll('.rv').forEach(el => reveal.observe(el));

            document.querySelectorAll('[data-count]').forEach(el => {
                const target = parseInt(el.dataset.count, 10) || 0;
                if (reduce || target === 0) return;
                const start = performance.now(), dur = 1600;
                const tick = now => {
                    const p = Math.min((now - start) / dur, 1);
                    el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))).toLocaleString('id-ID');
                    if (p < 1) requestAnimationFrame(tick);
                };
                el.textContent = '0';
                setTimeout(() => requestAnimationFrame(tick), 600);
            });

            const sp = document.getElementById('sp'), nav = document.getElementById('nav');
            const onScroll = () => {
                const h = document.documentElement.scrollHeight - innerHeight;
                sp.style.transform = 'scaleX(' + (h > 0 ? scrollY / h : 0) + ')';
                nav.classList.toggle('shadow-lg', scrollY > 10);
            };
            addEventListener('scroll', onScroll, { passive: true }); onScroll();

            const charts = {{ \Illuminate\Support\Js::from($charts) }};
            const colors = ['#0B1F3A', '#C9A227', '#1E3A5F', '#8A6D0B', '#3B5B8C'];
            const chartObs = new IntersectionObserver(entries => entries.forEach(en => {
                if (!en.isIntersecting) return;
                chartObs.unobserve(en.target);
                const cfg = charts.find(c => c.id === en.target.id);
                if (!cfg) return;
                new Chart(en.target, {
                    type: 'bar',
                    data: { labels: cfg.labels, datasets: [{ label: 'Suara sah', data: cfg.votes, backgroundColor: colors, borderRadius: 8, barThickness: 32 }] },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        animation: reduce ? false : { duration: 1200, easing: 'easeOutQuart' },
                        plugins: { legend: { display: false } },
                        scales: { y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#F1F5F9' } }, x: { grid: { display: false } } }
                    }
                });
            }), { threshold: 0.3 });
            charts.forEach(c => { const el = document.getElementById(c.id); if (el) chartObs.observe(el); });
        });
    </script>
</body>
</html>