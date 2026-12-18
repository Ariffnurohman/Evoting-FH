<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Resmi E-Voting BEM KM FH &amp; BLM KM FH UNSIKA</title>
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

        /* Garis marun-hitam di bawah judul bagian */
        .ul-gold { position: relative; padding-bottom: .75rem; }
        .ul-gold::after { content: ""; position: absolute; left: 0; bottom: 0; height: 3px; width: 0; border-radius: 2px; background: #6B111C; transition: width .9s .35s ease; }
        .ul-gold.in::after { width: 56px; }

        /* Bar persentase suara */
        .bar > i { display: block; height: 100%; width: 0; border-radius: 9999px; background: linear-gradient(90deg, #141418, #6B111C); transition: width 1.4s cubic-bezier(.2,.7,.2,1) .35s; }
        .in .bar > i { width: var(--w); }

        .lift { transition: transform .3s ease, box-shadow .3s ease; }
        .lift:hover { transform: translateY(-5px); box-shadow: 0 18px 38px -18px rgba(107,17,28,.35); }

        /* Modal */
        #publicVisionModal.flex > div { animation: pop .28s cubic-bezier(.2,.8,.2,1); }
        @keyframes pop { from { opacity: 0; transform: translateY(14px) scale(.97); } }

        a:focus-visible, button:focus-visible { outline: 2px solid #8B1A28; outline-offset: 3px; }

        @media (prefers-reduced-motion: reduce) {
            .rv, .hero-in { opacity: 1 !important; transform: none !important; animation: none !important; transition: none !important; }
            .float, .blob { animation: none; }
            .bar > i { transition: none; }
        }
    </style>
    <noscript><style>.rv, .hero-in { opacity: 1; transform: none; } .bar > i { width: var(--w); }</style></noscript>
</head>
<body class="bg-zinc-100 text-zinc-800 antialiased">
    @php
        $dashboardUrl = auth()->check()
            ? match (auth()->user()->role) {
                'admin' => route('admin.dashboard'),
                'committee' => route('committee.dashboard'),
                'student' => route('student.dashboard'),
                default => route('login'),
            }
            : route('login');

        $sections = [
            [
                'key' => 'bem',
                'label' => 'Pemilihan BEM',
                'fallback' => 'Pemilihan Ketua & Wakil Ketua BEM KM FH',
                'heading' => 'Pasangan calon Ketua & Wakil Ketua BEM KM FH',
                'resultTitle' => 'Persentase hasil Ketua & Wakil Ketua BEM KM FH',
                'prefix' => 'Paslon BEM',
                'candidateLabel' => 'Pasangan Calon',
                'chart' => 'publicBemChart',
                'election' => $bemElection,
                'published' => (bool) ($isBemPublished ?? false),
                'recap' => $bemRecap,
                'candidates' => $bemCandidates,
            ],
            [
                'key' => 'blm',
                'label' => 'Pemilihan BLM',
                'fallback' => 'Pemilihan Anggota BLM KM FH',
                'heading' => 'Calon Anggota BLM KM FH',
                'resultTitle' => 'Persentase hasil Anggota BLM KM FH',
                'prefix' => 'Calon BLM',
                'candidateLabel' => 'Calon Anggota',
                'chart' => 'publicBlmChart',
                'election' => $blmElection,
                'published' => (bool) ($isBlmPublished ?? false),
                'recap' => $blmRecap,
                'candidates' => $blmCandidates,
            ],
        ];

        $hasAnySchedule = $bemElection || $blmElection;

        // Portal publik hanya memakai persentase setelah dipublikasikan (tanpa angka suara mentah)
        $charts = collect($sections)
            ->filter(fn ($s) => $s['published'] && $s['recap'])
            ->map(fn ($s) => [
                'id' => $s['chart'],
                'key' => $s['key'],
                'labels' => collect($s['recap']['candidates'] ?? [])->map(fn ($c) => 'No. ' . str_pad((string) $c->candidate_number, 2, '0', STR_PAD_LEFT))->values(),
                'percentages' => collect($s['recap']['candidates'] ?? [])->map(fn ($c) => (float) ($c->vote_percentage ?? 0))->values(),
            ])
            ->values();
    @endphp

    <div id="sp" class="fixed top-0 left-0 z-50 h-[3px] w-full origin-left scale-x-0 bg-[#6B111C]"></div>

    <!-- Navbar -->
    <header id="nav" class="bg-[#111114]/95 backdrop-blur text-white sticky top-0 z-40 border-b border-[#6B111C]/70 transition-shadow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="#top" class="flex items-center gap-3 min-w-0">
                <img src="{{ asset('images/logo-unsika.jpg') }}" alt="Logo UNSIKA Fakultas Hukum" class="w-10 h-10 rounded-full bg-white object-contain p-0.5 shrink-0">
                <img src="{{ asset('images/logo-fh.jpeg') }}" alt="Logo KPUM Fakultas Hukum" class="w-10 h-10 rounded-full bg-white object-contain p-0.5 shrink-0 -ml-1.5">
                <div class="min-w-0 hidden sm:block">
                    <p class="text-sm font-bold leading-tight truncate">KPUM FH UNSIKA</p>
                    <p class="text-[11px] text-rose-300 leading-tight">Pemilihan Raya BEM &amp; BLM</p>
                </div>
            </a>
            <div class="flex items-center gap-5">
                <nav class="hidden lg:flex items-center gap-5 text-sm font-medium text-zinc-200">
                    @if ($hasAnySchedule)
                        <a href="#jadwal" class="hover:text-rose-300 transition">Jadwal</a>
                    @endif
                    <a href="#keunggulan" class="hover:text-rose-300 transition">Keunggulan</a>
                    <a href="#cara-voting" class="hover:text-rose-300 transition">Cara Voting</a>
                    <a href="#kandidat" class="hover:text-rose-300 transition">Kandidat</a>
                    <a href="#hasil-resmi" class="hover:text-rose-300 transition">Hasil Resmi</a>
                    @if ($announcements->isNotEmpty())
                        <a href="#pengumuman" class="hover:text-rose-300 transition">Pengumuman</a>
                    @endif
                </nav>
                <a href="{{ $dashboardUrl }}" class="px-4 py-2 rounded-lg bg-[#6B111C] hover:bg-[#841624] text-white text-sm font-bold border border-rose-300/20 transition">
                    {{ auth()->check() ? 'Dashboard saya' : 'Masuk' }}
                </a>
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section id="top" class="relative overflow-hidden bg-gradient-to-br from-[#141418] via-[#2A090E] to-[#0D0D10] text-white border-b-4 border-[#6B111C]">
        <div class="blob w-96 h-96 bg-[#6B111C] -top-24 -left-24"></div>
        <div class="blob w-[28rem] h-[28rem] bg-[#3A0A12] -bottom-40 right-0" style="animation-delay:-6s"></div>
        <div class="hero-grid absolute inset-0"></div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 sm:py-24 grid grid-cols-1 lg:grid-cols-5 gap-12 items-center">
            <div class="lg:col-span-3 space-y-6">
                <div class="hero-in flex items-center gap-4" style="--d:0ms">
                    <img src="{{ asset('images/logo-unsika.jpg') }}" alt="Logo UNSIKA Fakultas Hukum" class="w-16 h-16 rounded-full bg-white object-contain p-1 shadow-lg shrink-0">
                    <span class="h-10 w-px bg-rose-300/50"></span>
                    <div>
                        <p class="text-sm font-semibold text-white leading-tight">Universitas Singaperbangsa Karawang</p>
                        <p class="text-sm text-rose-300 leading-tight">Fakultas Hukum &bull; KPUM FH UNSIKA</p>
                    </div>
                </div>

                <h1 class="hero-in font-display text-3xl sm:text-5xl font-bold leading-[1.15]" style="--d:150ms">
                    Pemilihan Raya Ketua &amp; Wakil Ketua BEM KM FH serta Anggota BLM KM FH
                </h1>
                <p class="hero-in text-base text-zinc-300 max-w-xl leading-relaxed" style="--d:300ms">
                    Gunakan hak pilih Anda secara langsung, bebas, dan rahasia melalui bilik suara elektronik. Pantau jadwal hitung mundur, kenali para calon, dan ikuti informasi resmi KPUM &amp; BAWASRA FH UNSIKA.
                </p>
                <div class="hero-in flex flex-wrap items-center gap-3 pt-1" style="--d:450ms">
                    <a href="{{ $dashboardUrl }}" class="px-6 py-3 rounded-lg bg-[#6B111C] hover:bg-[#841624] text-white text-sm font-bold shadow-lg shadow-black/30 border border-rose-300/20 transition">
                        {{ auth()->check() ? 'Buka bilik suara' : 'Masuk dengan NIM' }}
                    </a>
                    @guest
                        <a href="{{ route('voter.reregister.request') }}" class="px-6 py-3 rounded-lg bg-white/10 hover:bg-white/20 border border-rose-300/40 text-white text-sm font-semibold transition">
                            Registrasi Ulang DPS
                        </a>
                    @endguest
                    <a href="#kandidat" class="px-6 py-3 rounded-lg border border-white/25 hover:bg-white/10 text-white text-sm font-semibold transition">
                        Kenali kandidat
                    </a>
                </div>
            </div>

            <!-- Kartu Utama Bergaya Portal Resmi -->
            <div class="lg:col-span-2 hero-in" style="--d:350ms">
                <div class="float relative w-full max-w-md mx-auto rounded-3xl overflow-hidden shadow-2xl border border-rose-300/20 bg-gradient-to-br from-[#3B0C14] via-[#17171C] to-[#0B0B0D] p-6 sm:p-8 text-white">
                    <div class="pointer-events-none absolute -top-20 -right-20 w-56 h-56 rounded-full bg-[#6B111C]/35 blur-3xl"></div>
                    <div class="pointer-events-none absolute -bottom-16 -right-16 w-48 h-48 rounded-full border border-white/10"></div>

                    <div class="relative z-10 flex items-center justify-between text-[11px] font-bold tracking-[0.18em] uppercase text-zinc-200/90">
                        <span>KPUM FH UNSIKA</span>
                        <span class="text-rose-300">Portal Resmi</span>
                    </div>

                    <div class="relative z-10 my-8 flex items-center justify-center gap-4">
                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full p-1 bg-white/10 border-2 border-rose-300/70 shadow-lg flex items-center justify-center backdrop-blur-sm">
                            <img src="{{ asset('images/logo-unsika.jpg') }}"
                                 alt="Logo Universitas Singaperbangsa Karawang"
                                 class="w-full h-full object-contain rounded-full bg-white p-1.5">
                        </div>

                        <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-full p-1 bg-white/10 border-2 border-[#841624] shadow-lg flex items-center justify-center backdrop-blur-sm">
                            <img src="{{ asset('images/logo-fh.jpeg') }}"
                                 alt="Logo KPUM Fakultas Hukum UNSIKA"
                                 class="w-full h-full object-contain rounded-full bg-white p-0.5">
                        </div>
                    </div>

                    <div class="relative z-10 text-center">
                        <p class="text-[11px] font-semibold tracking-[0.22em] uppercase text-rose-300 mb-2">
                            Demokrasi Mahasiswa
                        </p>

                        <h2 class="font-display text-2xl sm:text-3xl font-bold leading-tight tracking-tight text-white">
                            Satu Suara, Sejuta<br>Harapan.
                        </h2>

                        <p class="mt-2.5 text-xs sm:text-sm text-zinc-300">
                            Partisipasi, transparansi, dan integritas.
                        </p>

                        <div class="mt-5 inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs text-zinc-200 backdrop-blur-sm">
                            <span>Daftar Pemilih Tetap:</span>
                            <strong class="text-white text-sm font-bold" data-count="{{ $dptCount ?? ($activeVotersCount ?? 0) }}">{{ $dptCount ?? ($activeVotersCount ?? 0) }}</strong>
                        </div>
                    </div>

                    <div class="relative z-10 mt-8 pt-4 border-t border-white/10 flex items-center justify-between text-[11px] font-bold tracking-[0.18em] uppercase text-zinc-200/90">
                        <span>Fakultas Hukum</span>
                        <span>UNSIKA</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 space-y-24">

        <!-- Jadwal & Hitung Mundur Menuju Pemilihan -->
        @if ($hasAnySchedule)
            <section id="jadwal" class="scroll-mt-24 space-y-8">
                <div class="rv ul-gold">
                    <p class="text-sm font-semibold text-[#6B111C]">Tahapan &amp; hitung mundur pelaksanaan</p>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#141418]">Jadwal dan waktu menuju pemilihan</h2>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    @foreach ($sections as $s)
                        @if ($s['election'])
                            @php
                                $e = $s['election'];
                                $phase = $e->phase ?? 'unscheduled';

                                [$stLabel, $stClass] = match ($phase) {
                                    'upcoming' => ['Menuju pemilihan', 'bg-rose-50 text-[#6B111C] border border-rose-200'],
                                    'ongoing' => ['Sedang berlangsung', 'bg-emerald-100 text-emerald-800 border border-emerald-200'],
                                    'ended' => ['Pemilihan selesai', 'bg-zinc-200 text-zinc-700'],
                                    default => ['Tahap persiapan', 'bg-zinc-100 text-zinc-600'],
                                };

                                $targetIso = match ($phase) {
                                    'upcoming' => $e->starts_at?->toIso8601String(),
                                    'ongoing' => $e->ends_at?->toIso8601String(),
                                    default => null,
                                };
                            @endphp
                            <div class="rv" data-rv="{{ $loop->first ? 'left' : 'right' }}">
                                <div class="lift h-full bg-white rounded-2xl p-6 border border-zinc-200/90 border-t-4 border-t-[#6B111C] shadow-sm flex flex-col justify-between space-y-5"
                                     data-countdown-card
                                     data-phase="{{ $phase }}"
                                     data-target="{{ $targetIso ?? '' }}">
                                    <div class="space-y-3">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-sm font-bold text-[#141418]">{{ $s['label'] }}</span>
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ $stClass }}">
                                                @if ($phase === 'ongoing')
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                                @elseif ($phase === 'upcoming')
                                                    <span class="w-1.5 h-1.5 rounded-full bg-[#6B111C] animate-ping"></span>
                                                @endif
                                                {{ $stLabel }}
                                            </span>
                                        </div>

                                        <h3 class="font-display text-lg font-bold text-[#141418] leading-snug">
                                            {{ $e->name ?? $s['fallback'] }}
                                        </h3>

                                        @if ($targetIso && in_array($phase, ['upcoming', 'ongoing'], true))
                                            <div class="pt-1 space-y-2.5">
                                                <p class="text-xs font-semibold text-zinc-500">
                                                    {{ $phase === 'upcoming' ? 'Hitung mundur menuju pembukaan bilik suara:' : 'Sisa waktu pemungutan suara sebelum ditutup:' }}
                                                </p>
                                                <div class="grid grid-cols-4 gap-2.5 text-center">
                                                    <div class="rounded-xl bg-zinc-50 border border-zinc-200/90 py-3 px-2">
                                                        <span class="block font-display text-2xl sm:text-3xl font-bold text-[#141418]" data-days>00</span>
                                                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mt-1">Hari</span>
                                                    </div>
                                                    <div class="rounded-xl bg-zinc-50 border border-zinc-200/90 py-3 px-2">
                                                        <span class="block font-display text-2xl sm:text-3xl font-bold text-[#141418]" data-hours>00</span>
                                                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mt-1">Jam</span>
                                                    </div>
                                                    <div class="rounded-xl bg-zinc-50 border border-zinc-200/90 py-3 px-2">
                                                        <span class="block font-display text-2xl sm:text-3xl font-bold text-[#141418]" data-minutes>00</span>
                                                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-500 mt-1">Menit</span>
                                                    </div>
                                                    <div class="rounded-xl bg-[#141418] border border-[#6B111C] py-3 px-2">
                                                        <span class="block font-display text-2xl sm:text-3xl font-bold text-rose-300" data-seconds>00</span>
                                                        <span class="block text-[11px] font-semibold uppercase tracking-wider text-zinc-300 mt-1">Detik</span>
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif ($phase === 'ongoing')
                                            <div class="rounded-xl bg-emerald-50 border border-emerald-200 p-4 text-xs text-emerald-800">
                                                Pemungutan suara sedang berlangsung. Silakan masuk menggunakan akun DPT Anda untuk memilih.
                                            </div>
                                        @elseif ($phase === 'ended')
                                            <div class="rounded-xl bg-zinc-50 border border-zinc-200 p-4 text-xs text-zinc-600">
                                                {{ $s['published'] ? 'Pemilihan telah selesai dan persentase hasil telah dipublikasikan.' : 'Masa pemungutan suara telah berakhir. Rekapitulasi suara diproses pada pleno KPUM.' }}
                                            </div>
                                        @else
                                            <div class="rounded-xl bg-zinc-50 border border-dashed border-zinc-300 p-4 text-xs text-zinc-500">
                                                Jadwal pelaksanaan pemilihan sedang dipersiapkan oleh panitia.
                                            </div>
                                        @endif
                                    </div>

                                    <div class="pt-3 border-t border-zinc-100 grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs text-zinc-600">
                                        <div class="rounded-lg bg-zinc-50 px-3 py-2">
                                            <span class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400">Waktu Mulai</span>
                                            <span class="font-semibold text-[#141418]">
                                                {{ $e->starts_at ? $e->starts_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Menunggu jadwal' }}
                                            </span>
                                        </div>
                                        <div class="rounded-lg bg-zinc-50 px-3 py-2">
                                            <span class="block text-[10px] font-bold uppercase tracking-wider text-zinc-400">Waktu Selesai</span>
                                            <span class="font-semibold text-[#141418]">
                                                {{ $e->ends_at ? $e->ends_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Menunggu jadwal' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        @endif

        <!-- Keunggulan Sistem E-Voting -->
        <section id="keunggulan" class="scroll-mt-24 space-y-10">
            <div class="rv ul-gold">
                <p class="text-sm font-semibold text-[#6B111C]">Jadi lebih mudah &amp; transparan</p>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#141418]">Voting Dengan E-Voting FH UNSIKA</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @php
                    $features = [
                        ['title' => 'Meningkatkan Kepercayaan', 'desc' => 'Dengan sistem daring terenkripsi dan jejak audit panitia yang transparan, integritas setiap suara mahasiswa tetap terjaga.'],
                        ['title' => 'Mudah Dalam Melakukan Voting', 'desc' => 'Mahasiswa cukup masuk menggunakan akun NIM terdaftar untuk menyalurkan hak pilih tanpa perlu datang ke lokasi TPS fisik.'],
                        ['title' => 'Mengurangi Penumpukan', 'desc' => 'Pelaksanaan pemilihan menjadi lebih tertib dan efisien karena seluruh pemilih dapat mengakses bilik suara sesuai jadwal.'],
                        ['title' => 'Terjaga Hingga Pleno', 'desc' => 'Perolehan suara mentah dikelola di dashboard Admin KPUM dan dipublikasikan sesuai ketetapan pleno.'],
                        ['title' => 'Terdata Dengan Akurat', 'desc' => 'Data Daftar Pemilih Tetap (DPT) terverifikasi berdasarkan NIM mahasiswa aktif Ilmu Hukum angkatan 23–26.'],
                        ['title' => 'Memudahkan Penghitungan', 'desc' => 'Sistem merekapitulasi suara sah beserta persentasenya secara otomatis dan presisi untuk BEM KM FH maupun BLM KM FH.'],
                    ];
                @endphp

                @foreach ($features as $idx => $feat)
                    <div class="rv" style="--d:{{ $idx * 90 }}ms">
                        <div class="lift h-full bg-white rounded-2xl border border-zinc-200/90 p-8 text-center shadow-sm flex flex-col items-center">
                            <div class="w-16 h-16 rounded-2xl bg-[#141418] text-rose-300 flex items-center justify-center shadow-md mb-5 ring-4 ring-[#6B111C]/20">
                                <span class="font-display text-xl font-bold">{{ str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <h3 class="font-display text-lg font-bold text-[#141418] mb-2">{{ $feat['title'] }}</h3>
                            <p class="text-sm text-zinc-600 leading-relaxed">{{ $feat['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <!-- Cara Mengikuti Voting! -->
        <section id="cara-voting" class="scroll-mt-24">
            <div class="bg-white rounded-3xl border border-zinc-200/90 shadow-sm p-8 sm:p-12">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
                    <div class="lg:col-span-6 space-y-6 rv" data-rv="left">
                        <div class="ul-gold in">
                            <p class="text-sm font-semibold text-[#6B111C]">Panduan pemilih</p>
                            <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#141418]">Cara Mengikuti Voting!</h2>
                        </div>

                        <p class="text-sm text-zinc-600 leading-relaxed">
                            Pastikan Anda sudah terdaftar dalam Daftar Pemilih Tetap (DPT) Prodi Ilmu Hukum FH UNSIKA. Jika belum terdaftar, silakan lakukan <a href="{{ route('voter.reregister.request') }}" class="font-semibold text-[#6B111C] underline decoration-[#6B111C] decoration-2 underline-offset-2 hover:text-[#141418]">Registrasi Ulang DPS</a> atau hubungi KPUM &amp; BAWASRA FH UNSIKA.
                        </p>

                        <ol class="space-y-4">
                            @php
                                $steps = [
                                    ['title' => 'Login', 'desc' => 'Masuk ke sistem menggunakan NIM dan kata sandi akun pemilih Anda.'],
                                    ['title' => 'Pilih Menu Voting', 'desc' => 'Akses bilik suara untuk pemilihan Ketua & Wakil Ketua BEM KM FH serta Anggota BLM KM FH.'],
                                    ['title' => 'Pilih Kandidat', 'desc' => 'Tinjau profil serta visi misi calon sebelum menentukan pilihan.'],
                                    ['title' => 'Klik Tombol Voting', 'desc' => 'Konfirmasi dan kirimkan suara sah Anda secara langsung dan rahasia.'],
                                    ['title' => 'Selesai', 'desc' => 'Suara Anda tercatat aman dan bukti partisipasi otomatis diterbitkan.'],
                                ];
                            @endphp

                            @foreach ($steps as $idx => $step)
                                <li class="flex items-start gap-4">
                                    <span class="mt-0.5 w-7 h-7 rounded-full border-2 border-[#6B111C] bg-[#6B111C]/10 text-[#6B111C] flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 stroke-[2.5]" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </span>
                                    <div>
                                        <p class="text-sm font-bold text-[#141418]">{{ $idx + 1 }}. {{ $step['title'] }}</p>
                                        <p class="text-xs text-zinc-500 mt-0.5 leading-relaxed">{{ $step['desc'] }}</p>
                                    </div>
                                </li>
                            @endforeach
                        </ol>

                        <div class="pt-2 flex flex-wrap items-center gap-3">
                            <a href="{{ $dashboardUrl }}" class="px-5 py-2.5 rounded-xl bg-[#6B111C] hover:bg-[#841624] text-white text-xs font-bold shadow-sm transition">
                                {{ auth()->check() ? 'Ke Bilik Suara Sekarang' : 'Mulai Login Pemilih' }}
                            </a>
                            @guest
                                <a href="{{ route('voter.reregister.request') }}" class="px-5 py-2.5 rounded-xl border border-zinc-300 hover:border-[#141418] text-zinc-700 hover:text-[#141418] text-xs font-semibold transition">
                                    Cek / Ajukan DPS
                                </a>
                            @endguest
                        </div>
                    </div>

                    <div class="lg:col-span-6 flex items-center justify-center rv" data-rv="right">
                        <div class="w-full max-w-md rounded-2xl bg-gradient-to-br from-[#141418] to-[#3B0C14] p-8 text-white border border-[#6B111C]/50 shadow-lg space-y-5">
                            <p class="text-xs font-bold uppercase tracking-widest text-rose-300">Ketentuan Hak Pilih</p>
                            <h3 class="font-display text-2xl font-bold leading-snug">Satu Mahasiswa, Seluruh Surat Suara Aktif</h3>
                            <ul class="space-y-3 text-sm text-zinc-200">
                                <li class="flex items-center gap-2.5"><span class="w-2 h-2 rounded-full bg-rose-300"></span>Program Studi: Ilmu Hukum</li>
                                <li class="flex items-center gap-2.5"><span class="w-2 h-2 rounded-full bg-rose-300"></span>Angkatan: 2023, 2024, 2025, 2026</li>
                                <li class="flex items-center gap-2.5"><span class="w-2 h-2 rounded-full bg-rose-300"></span>Tanpa syarat ambang batas (quorum)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kandidat -->
        <section id="kandidat" class="scroll-mt-24 space-y-12">
            <div class="rv ul-gold">
                <p class="text-sm font-semibold text-[#6B111C]">Profil peserta pemilihan</p>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#141418]">Peserta resmi BEM KM FH &amp; BLM KM FH</h2>
            </div>

            @foreach ($sections as $s)
                <div class="space-y-5">
                    <h3 class="rv font-display text-lg font-bold text-[#141418]">{{ $s['heading'] }}</h3>

                    @if ($s['candidates']->isEmpty())
                        <div class="rv bg-white rounded-2xl border border-dashed border-zinc-300 p-8 text-center text-sm text-zinc-500">
                            Belum ada calon yang diverifikasi panitia.
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                            @foreach ($s['candidates'] as $c)
                                @php
                                    $num = str_pad((string) $c->candidate_number, 2, '0', STR_PAD_LEFT);
                                    $name = $c->chairman_name ?? $c->name;
                                    $pairName = $c->vice_chairman_name ? $name . ' & ' . $c->vice_chairman_name : $name;
                                @endphp
                                <div class="rv" data-rv="zoom" style="--d:{{ ($loop->index % 4) * 90 }}ms">
                                    <div class="lift h-full bg-white rounded-2xl border border-zinc-200/90 shadow-sm overflow-hidden flex flex-col justify-between">
                                        <div>
                                            <div class="p-4 pb-0">
                                                @if ($c->photo)
                                                    <div class="w-full aspect-[3/4] rounded-xl bg-zinc-100 border border-zinc-200/90 overflow-hidden">
                                                        <img src="{{ asset('storage/' . $c->photo) }}"
                                                             alt="Foto {{ $pairName }}"
                                                             loading="lazy"
                                                             class="w-full h-full object-cover object-top">
                                                    </div>
                                                @else
                                                    <div class="w-full aspect-[3/4] rounded-xl bg-gradient-to-br from-[#3B0C14] to-[#141418] text-rose-300 font-display font-bold text-4xl flex items-center justify-center border border-[#6B111C]/40">
                                                        {{ $num }}
                                                    </div>
                                                @endif
                                            </div>

                                            <div class="p-5 pt-4 text-center space-y-1">
                                                <p class="text-xs font-bold text-[#6B111C]">No. {{ $num }}</p>
                                                <p class="text-sm sm:text-base font-bold text-[#141418] leading-snug">{{ $pairName }}</p>
                                                <p class="text-xs text-zinc-500">
                                                    {{ $c->vice_chairman_name ? 'Calon Ketua & Wakil Ketua' : $s['candidateLabel'] }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="px-5 py-3 bg-zinc-50 border-t border-zinc-100 text-center">
                                            <button type="button"
                                                    onclick="openPublicVisionModal({{ \Illuminate\Support\Js::from($s['prefix'] . ' No. ' . $num . ' — ' . $pairName) }}, {{ \Illuminate\Support\Js::from($c->vision) }}, {{ \Illuminate\Support\Js::from($c->mission) }})"
                                                    class="text-xs sm:text-sm font-semibold text-[#6B111C] hover:text-[#141418] transition cursor-pointer">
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

        <!-- Hasil resmi (Persentase saja saat sudah dipublikasikan; angka suara di Admin saat pleno) -->
        <section id="hasil-resmi" class="scroll-mt-24 space-y-8">
            <div class="rv ul-gold">
                <p class="text-sm font-semibold text-[#6B111C]">Pengumuman pleno KPUM</p>
                <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#141418]">Persentase perolehan suara</h2>
                <p class="text-sm text-zinc-500 mt-1 max-w-2xl">Jumlah suara rinci diumumkan manual oleh Admin saat pleno. Portal publik hanya menampilkan persentase setelah disahkan.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach ($sections as $s)
                    @php
                        $r = $s['recap'];
                        $canShowPercentage = $s['published'] && $r;
                    @endphp
                    <div class="rv" style="--d:{{ $loop->index * 120 }}ms">
                        <div class="h-full bg-white rounded-2xl border border-zinc-200/90 shadow-sm overflow-hidden">
                            <div class="bg-[#141418] px-6 py-4 flex items-center justify-between gap-3 border-b border-[#6B111C]">
                                <h3 class="text-sm font-bold text-white">{{ $s['resultTitle'] }}</h3>
                                @if ($canShowPercentage)
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-[#6B111C] text-white shrink-0">Persentase Resmi</span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold bg-zinc-800 text-zinc-300 shrink-0">Menunggu Pleno</span>
                                @endif
                            </div>

                            <div class="p-6">
                                @if ($canShowPercentage)
                                    <div class="space-y-5">
                                        <div class="relative h-52"><canvas id="{{ $s['chart'] }}"></canvas></div>

                                        <div class="divide-y divide-zinc-100 text-sm">
                                            @foreach ($r['candidates'] as $c)
                                                @php
                                                    $win = ((int) ($r['totalBallots'] ?? 0)) > 0 && (($r['leadingCandidateId'] ?? null) === $c->id);
                                                    $pct = (float) ($c->vote_percentage ?? 0);
                                                @endphp
                                                <div class="rv py-3 space-y-2 {{ $win ? 'bg-rose-50/70 -mx-3 px-3 rounded-xl' : '' }}" style="--d:{{ $loop->index * 90 }}ms">
                                                    <div class="flex items-start justify-between gap-3">
                                                        <div class="min-w-0">
                                                            <p class="font-bold text-[#141418]">
                                                                No. {{ str_pad((string) $c->candidate_number, 2, '0', STR_PAD_LEFT) }} &mdash; {{ $c->chairman_name ?? $c->name }}
                                                                @if ($win)
                                                                    <span class="ml-1 px-2 py-0.5 rounded-full text-xs font-bold bg-[#6B111C] text-white">Persentase tertinggi</span>
                                                                @endif
                                                            </p>
                                                            @if ($c->vice_chairman_name)<p class="text-zinc-500">Wakil: {{ $c->vice_chairman_name }}</p>@endif
                                                        </div>
                                                        <div class="text-right shrink-0">
                                                            <p class="text-lg font-bold text-[#6B111C]">{{ $pct }}%</p>
                                                            <p class="text-[11px] text-zinc-500">Persentase suara</p>
                                                        </div>
                                                    </div>
                                                    <div class="bar h-2.5 rounded-full bg-zinc-100 overflow-hidden" style="--w:{{ min(100, max(0, $pct)) }}%"><i></i></div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="pt-3 border-t border-zinc-200 flex items-center justify-between text-sm text-zinc-600">
                                            <span>Partisipasi pemilih: <strong class="text-[#141418]">{{ $r['participationRate'] ?? 0 }}%</strong></span>
                                            <span class="text-xs text-zinc-400">Hasil resmi pleno</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="py-10 text-center space-y-2">
                                        <p class="font-semibold text-zinc-700">Hasil {{ $s['label'] }} diumumkan saat pleno</p>
                                        <p class="text-sm text-zinc-500 max-w-sm mx-auto leading-relaxed">Angka suara hanya tersedia di dashboard Admin KPUM untuk pleno, dan persentase tampil setelah disahkan.</p>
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
                    <p class="text-sm font-semibold text-[#6B111C]">Papan informasi</p>
                    <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#141418]">Pengumuman pemilihan</h2>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($announcements as $a)
                        @php
                            $hasDrive = ! empty($a->drive_url) && \Illuminate\Support\Str::startsWith(trim((string) $a->drive_url), 'https://');
                            $docTitle = trim((string) ($a->document_label ?? '')) !== '' ? $a->document_label : 'Buka Dokumen di Google Drive';
                        @endphp
                        <article class="rv" style="--d:{{ ($loop->index % 3) * 110 }}ms">
                            <div class="lift h-full bg-white rounded-2xl border border-zinc-200/90 border-l-4 border-l-[#6B111C] shadow-sm overflow-hidden flex flex-col justify-between">
                                <div>
                                    @if (! empty($a->image))
                                        <a href="{{ asset('storage/' . $a->image) }}" target="_blank" rel="noopener noreferrer" class="block bg-zinc-100 border-b border-zinc-100 overflow-hidden">
                                            <img src="{{ asset('storage/' . $a->image) }}" alt="{{ $a->title }}" loading="lazy" class="w-full h-48 object-cover hover:scale-[1.02] transition-transform duration-300">
                                        </a>
                                    @endif
                                    <div class="p-6 space-y-2">
                                        <p class="text-xs font-semibold text-[#6B111C]">{{ ($a->published_at ?? $a->created_at)?->translatedFormat('d M Y') }}</p>
                                        <h3 class="font-display text-base font-bold text-[#141418] leading-snug">{{ $a->title }}</h3>
                                        <p class="text-sm text-zinc-600 leading-relaxed whitespace-pre-line">{{ $a->content }}</p>
                                    </div>
                                </div>
                                @if ($hasDrive)
                                    <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-100">
                                        <a href="{{ $a->drive_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-xs font-bold text-[#6B111C] hover:text-[#141418] transition">
                                            <span>{{ $docTitle }}</span>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    <!-- Footer -->
    <footer class="relative overflow-hidden bg-[#111114] text-zinc-300 border-t-4 border-[#6B111C]">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-14 pb-10">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/15">
                <div class="lg:col-span-5 space-y-4">
                    <div class="flex items-center gap-3.5">
                        <img src="{{ asset('images/logo-unsika.jpg') }}" alt="Logo UNSIKA" class="w-12 h-12 rounded-full bg-white object-contain p-0.5 shrink-0">
                        <img src="{{ asset('images/logo-fh.jpeg') }}" alt="Logo FH UNSIKA" class="w-12 h-12 rounded-full bg-white object-contain p-0.5 shrink-0 -ml-2">
                        <div>
                            <p class="font-display text-base font-bold text-white leading-snug">KPUM FH UNSIKA</p>
                            <p class="text-xs text-rose-300">Fakultas Hukum &bull; BAWASRA FH UNSIKA</p>
                        </div>
                    </div>
                    <p class="text-sm text-zinc-300 leading-relaxed">
                        Jl. HS. Ronggowaluyo, Puseurjaya, Kec. Telukjambe Timur, Kab. Karawang, Jawa Barat 41361.
                    </p>
                    <p class="text-xs text-zinc-400">Domain resmi: kpum-fhunsika.my.id</p>
                </div>

                <div class="lg:col-span-3 space-y-2.5 text-sm">
                    <h3 class="font-bold text-white">Navigasi</h3>
                    <ul class="space-y-2">
                        <li><a href="#top" class="hover:text-rose-300 transition">Beranda</a></li>
                        <li><a href="#kandidat" class="hover:text-rose-300 transition">Pasangan Calon</a></li>
                        <li><a href="#hasil-resmi" class="hover:text-rose-300 transition">Hasil Resmi</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-4 space-y-2.5 text-sm">
                    <h3 class="font-bold text-white">Layanan Pemilih</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ $dashboardUrl }}" class="hover:text-rose-300 transition">{{ auth()->check() ? 'Dashboard Saya' : 'Masuk dengan NIM' }}</a></li>
                        <li><a href="{{ route('voter.reregister.request') }}" class="hover:text-rose-300 transition">Registrasi Ulang DPS</a></li>
                        <li><a href="mailto:fh@unsika.ac.id" class="hover:text-rose-300 transition">fh@unsika.ac.id</a></li>
                    </ul>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-zinc-400">
                <p>&copy; {{ date('Y') }} KPUM FH UNSIKA &amp; BAWASRA FH UNSIKA.</p>
                <p class="text-rose-300 font-medium">Luber &amp; Jurdil &bull; kpum-fhunsika.my.id</p>
            </div>
        </div>
    </footer>

    <!-- Modal visi dan misi -->
    <div id="publicVisionModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/70 backdrop-blur-sm p-4" role="dialog" aria-modal="true" aria-labelledby="publicModalTitle">
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-xl border border-zinc-200 overflow-hidden">
            <div class="bg-[#141418] px-6 py-4 flex items-center justify-between border-b border-[#6B111C]">
                <h3 id="publicModalTitle" class="text-sm font-bold text-white pr-4">Visi &amp; misi</h3>
                <button type="button" onclick="closePublicVisionModal()" aria-label="Tutup" class="text-zinc-300 hover:text-white p-1 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
            <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto text-sm">
                <div>
                    <p class="text-sm font-bold text-[#6B111C] mb-1">Visi</p>
                    <div id="publicModalVision" class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-200 text-zinc-700 leading-relaxed whitespace-pre-line"></div>
                </div>
                <div>
                    <p class="text-sm font-bold text-[#6B111C] mb-1">Misi</p>
                    <div id="publicModalMission" class="p-3.5 rounded-xl bg-zinc-50 border border-zinc-200 text-zinc-700 leading-relaxed whitespace-pre-line"></div>
                </div>
            </div>
            <div class="px-6 py-3.5 bg-zinc-50 border-t border-zinc-200 text-right">
                <button type="button" onclick="closePublicVisionModal()" class="px-5 py-2 rounded-lg bg-[#6B111C] text-white text-sm font-semibold hover:bg-[#841624] transition cursor-pointer">Tutup</button>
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
                        daysEl.textContent = hoursEl.textContent = minutesEl.textContent = secondsEl.textContent = '00';
                        clearInterval(intervalId);
                        setTimeout(() => window.location.reload(), 1200);
                        return;
                    }
                    daysEl.textContent = pad(Math.floor(diff / 86400000));
                    hoursEl.textContent = pad(Math.floor((diff % 86400000) / 3600000));
                    minutesEl.textContent = pad(Math.floor((diff % 3600000) / 60000));
                    secondsEl.textContent = pad(Math.floor((diff % 60000) / 1000));
                };
                updateTimer();
                const intervalId = setInterval(updateTimer, 1000);
            });

            const reveal = new IntersectionObserver(entries => entries.forEach(en => {
                if (en.isIntersecting) {
                    en.target.classList.add('in');
                    reveal.unobserve(en.target);
                }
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
            const colors = ['#6B111C', '#141418', '#991B2B', '#3F3F46', '#4C0D15'];
            const chartObs = new IntersectionObserver(entries => entries.forEach(en => {
                if (!en.isIntersecting) return;
                chartObs.unobserve(en.target);
                const cfg = charts.find(c => c.id === en.target.id);
                if (!cfg) return;
                new Chart(en.target, {
                    type: 'bar',
                    data: {
                        labels: cfg.labels,
                        datasets: [{ label: 'Persentase suara', data: cfg.percentages, backgroundColor: colors, borderRadius: 8, barThickness: 32 }]
                    },
                    options: {
                        responsive: true, maintainAspectRatio: false,
                        animation: reduce ? false : { duration: 1200, easing: 'easeOutQuart' },
                        plugins: {
                            legend: { display: false },
                            tooltip: { callbacks: { label: ctx => ` ${Number(ctx.parsed.y ?? 0)}%` } }
                        },
                        scales: {
                            y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' }, grid: { color: '#F4F4F5' } },
                            x: { grid: { display: false } }
                        }
                    }
                });
            }), { threshold: 0.3 });
            charts.forEach(c => { const el = document.getElementById(c.id); if (el) chartObs.observe(el); });
        });
    </script>

    @include('partials.chatbot')
</body>
</html>