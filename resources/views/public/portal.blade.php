<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Resmi E-Voting BEM &amp; BLM Fakultas Hukum</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
    @endphp

    <!-- Top Navbar -->
    <header class="bg-[#0B1F3A] text-white sticky top-0 z-30 border-b border-[#C9A227]/30 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#C9A227]/15 border border-[#C9A227]/50 flex items-center justify-center text-[#C9A227] shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-bold tracking-tight text-white">E-VOTING FAKULTAS HUKUM</p>
                    <p class="text-[11px] text-[#C9A227]">Pemilihan Raya BEM &amp; BLM</p>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <nav class="hidden md:flex items-center gap-6 text-xs font-semibold text-slate-200">
                    <a href="#jadwal" class="hover:text-[#C9A227] transition">Jadwal</a>
                    <a href="#kandidat" class="hover:text-[#C9A227] transition">Kandidat</a>
                    <a href="#hasil-resmi" class="hover:text-[#C9A227] transition">Hasil Resmi</a>
                </nav>

                <a href="{{ $dashboardUrl }}"
                   class="px-4 py-2 rounded-xl bg-[#C9A227] hover:bg-[#b5901f] text-[#0B1F3A] text-xs font-bold shadow-sm transition">
                    {{ auth()->check() ? 'Dashboard Saya' : 'Masuk ke Sistem' }}
                </a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section class="bg-[#0B1F3A] text-white border-b-4 border-[#C9A227]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-16 grid grid-cols-1 lg:grid-cols-3 gap-8 items-center">
            <div class="lg:col-span-2 space-y-4">
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-[#C9A227]/15 text-[#C9A227] border border-[#C9A227]/40">
                    Portal Informasi &amp; Transparansi Pemilihan Mahasiswa
                </span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-white leading-tight">
                    Pemilihan Raya Ketua BEM &amp; Anggota BLM Fakultas Hukum
                </h1>
                <p class="text-sm sm:text-base text-slate-300 max-w-2xl leading-relaxed">
                    Sistem pemungutan suara elektronik yang langsung, umum, bebas, rahasia, jujur, dan adil. Mahasiswa aktif dapat menggunakan hak pilih melalui bilik suara terenkripsi, dan publik dapat memantau hasil resmi setelah pengesahan.
                </p>

                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="{{ $dashboardUrl }}"
                       class="px-6 py-3 rounded-xl bg-[#C9A227] hover:bg-[#b5901f] text-[#0B1F3A] text-xs sm:text-sm font-bold shadow transition">
                        {{ auth()->check() ? 'Buka Bilik Suara / Dashboard' : 'Login Mahasiswa Pemilih' }}
                    </a>
                    <a href="#hasil-resmi"
                       class="px-6 py-3 rounded-xl bg-white/10 hover:bg-white/15 border border-white/20 text-white text-xs sm:text-sm font-semibold transition">
                        Lihat Pengumuman Hasil
                    </a>
                </div>
            </div>

            <div class="bg-white/5 border border-white/15 rounded-2xl p-6 space-y-4">
                <p class="text-xs font-bold uppercase tracking-wider text-[#C9A227]">Data Pemilih Terdaftar</p>
                <p class="text-4xl font-extrabold text-white">{{ number_format($activeVotersCount) }}</p>
                <p class="text-xs text-slate-300 leading-relaxed">
                    Mahasiswa aktif Program Studi Ilmu Hukum yang terdaftar dalam Daftar Pemilih Tetap (DPT).
                </p>
            </div>
        </div>
    </section>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-14">
        <!-- SECTION 1: STATUS & JADWAL PEMILIHAN -->
        <section id="jadwal" class="space-y-5">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#C9A227]">Tahapan Pelaksanaan</p>
                <h2 class="text-2xl font-bold text-[#0B1F3A]">Jadwal &amp; Status Pemilihan</h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Kartu Status BEM -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#0B1F3A]">01. Pemilihan BEM</span>
                        @if ($bemElection?->status === 'open')
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Sedang Berlangsung</span>
                        @elseif ($bemElection?->status === 'closed')
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-200 text-slate-700">Pemilihan Ditutup</span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Tahap Persiapan</span>
                        @endif
                    </div>
                    <h3 class="text-lg font-bold text-[#0B1F3A]">{{ $bemElection?->name ?? 'Pemilihan Ketua & Wakil Ketua BEM' }}</h3>
                    <p class="text-xs text-slate-500">
                        Jadwal:
                        {{ $bemElection?->starts_at ? $bemElection->starts_at->translatedFormat('d M Y, H:i') : 'Menunggu Pembukaan' }}
                        &mdash;
                        {{ $bemElection?->ends_at ? $bemElection->ends_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Selesai' }}
                    </p>
                </div>

                <!-- Kartu Status BLM -->
                <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-bold uppercase tracking-wider text-[#0B1F3A]">02. Pemilihan BLM</span>
                        @if ($blmElection?->status === 'open')
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">Sedang Berlangsung</span>
                        @elseif ($blmElection?->status === 'closed')
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-slate-200 text-slate-700">Pemilihan Ditutup</span>
                        @else
                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">Tahap Persiapan</span>
                        @endif
                    </div>
                    <h3 class="text-lg font-bold text-[#0B1F3A]">{{ $blmElection?->name ?? 'Pemilihan Anggota BLM' }}</h3>
                    <p class="text-xs text-slate-500">
                        Jadwal:
                        {{ $blmElection?->starts_at ? $blmElection->starts_at->translatedFormat('d M Y, H:i') : 'Menunggu Pembukaan' }}
                        &mdash;
                        {{ $blmElection?->ends_at ? $blmElection->ends_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Selesai' }}
                    </p>
                </div>
            </div>
        </section>

        <!-- SECTION 2: HASIL RESMI PEMILIHAN (HANYA TAMPIL JIKA CLOSED & DISAHKAN) -->
        <section id="hasil-resmi" class="space-y-6">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#C9A227]">Pengumuman Resmi</p>
                <h2 class="text-2xl font-bold text-[#0B1F3A]">Hasil Perolehan Suara Resmi</h2>
                <p class="text-xs text-slate-500 mt-1">
                    Hasil perolehan suara dipublikasikan secara terbuka setelah pemungutan suara ditutup dan disahkan secara resmi.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Hasil Resmi BEM -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                        <h3 class="text-sm font-bold text-white">Hasil Resmi Ketua &amp; Wakil Ketua BEM</h3>
                        @if ($isBemPublished)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#C9A227] text-[#0B1F3A]">
                                Sah &amp; Dipublikasikan
                            </span>
                        @endif
                    </div>

                    <div class="p-6">
                        @if ($isBemPublished && $bemRecap)
                            <div class="space-y-5">
                                <div class="relative h-52">
                                    <canvas id="publicBemChart"></canvas>
                                </div>

                                <div class="divide-y divide-slate-100 text-xs">
                                    @foreach ($bemRecap['candidates'] as $candidate)
                                        @php $isWinner = $bemRecap['leadingCandidateId'] === $candidate->id; @endphp
                                        <div class="py-3 flex items-center justify-between gap-3 {{ $isWinner ? 'bg-amber-50/70 -mx-3 px-3 rounded-xl' : '' }}">
                                            <div>
                                                <p class="font-bold text-[#0B1F3A]">
                                                    No. {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }} &mdash; {{ $candidate->chairman_name ?? $candidate->name }}
                                                    @if ($isWinner)
                                                        <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#C9A227] text-[#0B1F3A]">Suara Terbanyak</span>
                                                    @endif
                                                </p>
                                                @if ($candidate->vice_chairman_name)
                                                    <p class="text-slate-500">Wakil: {{ $candidate->vice_chairman_name }}</p>
                                                @endif
                                            </div>
                                            <div class="text-right shrink-0">
                                                <p class="font-bold text-[#0B1F3A]">{{ number_format($candidate->votes_count) }} suara</p>
                                                <p class="text-slate-500">{{ $candidate->vote_percentage }}%</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-xs text-slate-600">
                                    <span>Total Suara Sah: <strong>{{ number_format($bemRecap['totalBallots']) }}</strong></span>
                                    <span>Partisipasi: <strong>{{ $bemRecap['participationRate'] }}%</strong></span>
                                </div>
                            </div>
                        @else
                            <div class="py-10 text-center space-y-2">
                                <p class="text-sm font-semibold text-slate-700">Hasil Pemilihan BEM Belum Dipublikasikan</p>
                                <p class="text-xs text-slate-500 max-w-sm mx-auto leading-relaxed">
                                    Perolehan suara akan ditampilkan setelah masa pemungutan suara ditutup dan disahkan secara resmi.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Hasil Resmi BLM -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                    <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                        <h3 class="text-sm font-bold text-white">Hasil Resmi Anggota BLM</h3>
                        @if ($isBlmPublished)
                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#C9A227] text-[#0B1F3A]">
                                Sah &amp; Dipublikasikan
                            </span>
                        @endif
                    </div>

                    <div class="p-6">
                        @if ($isBlmPublished && $blmRecap)
                            <div class="space-y-5">
                                <div class="relative h-52">
                                    <canvas id="publicBlmChart"></canvas>
                                </div>

                                <div class="divide-y divide-slate-100 text-xs">
                                    @foreach ($blmRecap['candidates'] as $candidate)
                                        @php $isWinner = $blmRecap['leadingCandidateId'] === $candidate->id; @endphp
                                        <div class="py-3 flex items-center justify-between gap-3 {{ $isWinner ? 'bg-amber-50/70 -mx-3 px-3 rounded-xl' : '' }}">
                                            <p class="font-bold text-[#0B1F3A]">
                                                No. {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }} &mdash; {{ $candidate->name }}
                                                @if ($isWinner)
                                                    <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#C9A227] text-[#0B1F3A]">Suara Terbanyak</span>
                                                @endif
                                            </p>
                                            <div class="text-right shrink-0">
                                                <p class="font-bold text-[#0B1F3A]">{{ number_format($candidate->votes_count) }} suara</p>
                                                <p class="text-slate-500">{{ $candidate->vote_percentage }}%</p>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="pt-2 border-t border-slate-200 flex items-center justify-between text-xs text-slate-600">
                                    <span>Total Suara Sah: <strong>{{ number_format($blmRecap['totalBallots']) }}</strong></span>
                                    <span>Partisipasi: <strong>{{ $blmRecap['participationRate'] }}%</strong></span>
                                </div>
                            </div>
                        @else
                            <div class="py-10 text-center space-y-2">
                                <p class="text-sm font-semibold text-slate-700">Hasil Pemilihan BLM Belum Dipublikasikan</p>
                                <p class="text-xs text-slate-500 max-w-sm mx-auto leading-relaxed">
                                    Perolehan suara akan ditampilkan setelah masa pemungutan suara ditutup dan disahkan secara resmi.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 3: DAFTAR KANDIDAT TERVERIFIKASI -->
        <section id="kandidat" class="space-y-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-wider text-[#C9A227]">Profil Peserta Pemilihan</p>
                <h2 class="text-2xl font-bold text-[#0B1F3A]">Kandidat Resmi BEM &amp; BLM</h2>
            </div>

            <!-- Kandidat BEM -->
            <div class="space-y-4">
                <h3 class="text-base font-bold text-[#0B1F3A]">Pasangan Calon Ketua &amp; Wakil Ketua BEM</h3>
                @if ($bemCandidates->isEmpty())
                    <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center text-xs text-slate-500">
                        Belum ada pasangan calon BEM yang diverifikasi.
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($bemCandidates as $candidate)
                            @php $num = str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT); @endphp
                            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
                                <div class="p-6 flex items-center gap-4">
                                    @if ($candidate->photo)
                                        <img src="{{ asset('storage/' . $candidate->photo) }}" alt="Foto Paslon {{ $num }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-[#C9A227] shrink-0">
                                    @else
                                        <div class="w-16 h-16 rounded-2xl bg-[#0B1F3A] text-[#C9A227] font-extrabold text-lg flex items-center justify-center shrink-0">
                                            {{ $num }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <span class="inline-block px-2 py-0.5 rounded-md bg-[#C9A227]/20 text-[#0B1F3A] text-[11px] font-bold mb-1">No. Urut {{ $num }}</span>
                                        <p class="text-sm font-bold text-[#0B1F3A] truncate">{{ $candidate->chairman_name ?? $candidate->name }}</p>
                                        @if ($candidate->vice_chairman_name)
                                            <p class="text-xs text-slate-500 truncate">Wakil: {{ $candidate->vice_chairman_name }}</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="px-6 py-3 bg-slate-50 border-t border-slate-100">
                                    <button type="button"
                                            onclick="openPublicVisionModal({{ \Illuminate\Support\Js::from('Paslon BEM No. ' . $num . ' — ' . ($candidate->chairman_name ?? $candidate->name)) }}, {{ \Illuminate\Support\Js::from($candidate->vision) }}, {{ \Illuminate\Support\Js::from($candidate->mission) }})"
                                            class="text-xs font-semibold text-[#0B1F3A] hover:text-[#C9A227] transition cursor-pointer">
                                        Lihat Visi &amp; Misi &rarr;
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Kandidat BLM -->
            <div class="space-y-4">
                <h3 class="text-base font-bold text-[#0B1F3A]">Calon Anggota Badan Legislatif Mahasiswa (BLM)</h3>
                @if ($blmCandidates->isEmpty())
                    <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-8 text-center text-xs text-slate-500">
                        Belum ada calon anggota BLM yang diverifikasi.
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($blmCandidates as $candidate)
                            @php $num = str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT); @endphp
                            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
                                <div class="p-6 flex items-center gap-4">
                                    @if ($candidate->photo)
                                        <img src="{{ asset('storage/' . $candidate->photo) }}" alt="Foto Calon {{ $num }}" class="w-16 h-16 rounded-2xl object-cover border-2 border-[#C9A227] shrink-0">
                                    @else
                                        <div class="w-16 h-16 rounded-2xl bg-[#0B1F3A] text-[#C9A227] font-extrabold text-lg flex items-center justify-center shrink-0">
                                            {{ $num }}
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <span class="inline-block px-2 py-0.5 rounded-md bg-[#C9A227]/20 text-[#0B1F3A] text-[11px] font-bold mb-1">No. Urut {{ $num }}</span>
                                        <p class="text-sm font-bold text-[#0B1F3A] truncate">{{ $candidate->name }}</p>
                                        <p class="text-xs text-slate-500">Calon Anggota BLM</p>
                                    </div>
                                </div>
                                <div class="px-6 py-3 bg-slate-50 border-t border-slate-100">
                                    <button type="button"
                                            onclick="openPublicVisionModal({{ \Illuminate\Support\Js::from('Calon BLM No. ' . $num . ' — ' . $candidate->name) }}, {{ \Illuminate\Support\Js::from($candidate->vision) }}, {{ \Illuminate\Support\Js::from($candidate->mission) }})"
                                            class="text-xs font-semibold text-[#0B1F3A] hover:text-[#C9A227] transition cursor-pointer">
                                        Lihat Visi &amp; Misi &rarr;
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </main>
<!-- SECTION 4: PENGUMUMAN RESMI PEMILIHAN -->
        @if ($announcements->isNotEmpty())
            <section id="pengumuman" class="space-y-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#C9A227]">Papan Informasi</p>
                    <h2 class="text-2xl font-bold text-[#0B1F3A]">Pengumuman Resmi Pemilihan</h2>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($announcements as $announcement)
                        <article class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col justify-between space-y-4">
                            <div class="space-y-2">
                                <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#0B1F3A]/10 text-[#0B1F3A]">
                                    {{ ($announcement->published_at ?? $announcement->created_at)?->translatedFormat('d M Y') }}
                                </span>
                                <h3 class="text-base font-bold text-[#0B1F3A] leading-snug">{{ $announcement->title }}</h3>
                                <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $announcement->content }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
        
    <!-- Footer -->
    <footer class="bg-[#0B1F3A] text-slate-300 py-8 border-t border-[#C9A227]/30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs">
            <p>&copy; {{ date('Y') }} Komisi Pemilihan Raya Mahasiswa &mdash; Fakultas Hukum. Hak cipta dilindungi.</p>
            <a href="{{ $dashboardUrl }}" class="text-[#C9A227] hover:underline font-semibold">
                {{ auth()->check() ? 'Kembali ke Dashboard' : 'Login Sistem E-Voting' }}
            </a>
        </div>
    </footer>

    <!-- Modal Visi & Misi Publik -->
    <div id="publicVisionModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-xl border border-slate-200 overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h3 id="publicModalTitle" class="text-sm font-bold text-white pr-4">Visi &amp; Misi Kandidat</h3>
                <button type="button" onclick="closePublicVisionModal()" class="text-slate-300 hover:text-white p-1 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto text-xs sm:text-sm">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#C9A227] mb-1">Visi</p>
                    <div id="publicModalVision" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 leading-relaxed whitespace-pre-line"></div>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#C9A227] mb-1">Misi</p>
                    <div id="publicModalMission" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 leading-relaxed whitespace-pre-line"></div>
                </div>
            </div>
            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 text-right">
                <button type="button" onclick="closePublicVisionModal()" class="px-5 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-semibold hover:bg-[#132F56] transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function openPublicVisionModal(title, vision, mission) {
            const modal = document.getElementById('publicVisionModal');
            document.getElementById('publicModalTitle').textContent = title;
            document.getElementById('publicModalVision').textContent = vision || '-';
            document.getElementById('publicModalMission').textContent = mission || '-';
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closePublicVisionModal() {
            const modal = document.getElementById('publicVisionModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.addEventListener('DOMContentLoaded', function () {
            @if ($isBemPublished && $bemRecap)
                const bemLabels = {{ \Illuminate\Support\Js::from($bemRecap['candidates']->map(fn($c) => 'No. ' . str_pad((string)$c->candidate_number, 2, '0', STR_PAD_LEFT))->values()) }};
                const bemVotes = {{ \Illuminate\Support\Js::from($bemRecap['candidates']->pluck('votes_count')->values()) }};
                const bemCtx = document.getElementById('publicBemChart');
                if (bemCtx && bemLabels.length > 0) {
                    new Chart(bemCtx, {
                        type: 'bar',
                        data: {
                            labels: bemLabels,
                            datasets: [{
                                label: 'Suara Sah',
                                data: bemVotes,
                                backgroundColor: ['#0B1F3A', '#C9A227', '#1E3A5F'],
                                borderRadius: 8,
                                barThickness: 32,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#F1F5F9' } },
                                x: { grid: { display: false } }
                            }
                        }
                    });
                }
            @endif

            @if ($isBlmPublished && $blmRecap)
                const blmLabels = {{ \Illuminate\Support\Js::from($blmRecap['candidates']->map(fn($c) => 'No. ' . str_pad((string)$c->candidate_number, 2, '0', STR_PAD_LEFT))->values()) }};
                const blmVotes = {{ \Illuminate\Support\Js::from($blmRecap['candidates']->pluck('votes_count')->values()) }};
                const blmCtx = document.getElementById('publicBlmChart');
                if (blmCtx && blmLabels.length > 0) {
                    new Chart(blmCtx, {
                        type: 'bar',
                        data: {
                            labels: blmLabels,
                            datasets: [{
                                label: 'Suara Sah',
                                data: blmVotes,
                                backgroundColor: ['#C9A227', '#0B1F3A', '#D4AF37'],
                                borderRadius: 8,
                                barThickness: 32,
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#F1F5F9' } },
                                x: { grid: { display: false } }
                            }
                        }
                    });
                }
            @endif
        });
    </script>
</body>
</html>