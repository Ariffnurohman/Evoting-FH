@extends('layouts.app')

@section('title', 'Rekapitulasi & Pengesahan Hasil')
@section('page_title', 'Rekapitulasi & Pengesahan Hasil Pemilihan')
@section('page_subtitle', 'Penghitungan perolehan suara sah BEM dan BLM, verifikasi integritas kotak suara, serta pengesahan publikasi.')

@section('content')
    @php
        $bemElection = $bemRecap['election'];
        $blmElection = $blmRecap['election'];
        $isIntegrityValid = $bemRecap['isBalanced'] && $blmRecap['isBalanced'];
    @endphp

    <!-- Ringkasan Statistik & Integritas Surat Suara -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Daftar Pemilih Tetap</p>
            <p class="text-3xl font-bold text-[#0B1F3A] mt-2">{{ number_format($activeVotersCount) }}</p>
            <p class="text-xs text-slate-500 mt-1">Mahasiswa aktif berhak memilih</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Suara Sah BEM</p>
            <p class="text-3xl font-bold text-[#0B1F3A] mt-2">{{ number_format($bemRecap['totalBallots']) }}</p>
            <p class="text-xs text-slate-500 mt-1">
                Partisipasi: <strong class="text-[#0B1F3A]">{{ $bemRecap['participationRate'] }}%</strong> ({{ $bemRecap['notVotedCount'] }} belum memilih)
            </p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Suara Sah BLM</p>
            <p class="text-3xl font-bold text-[#0B1F3A] mt-2">{{ number_format($blmRecap['totalBallots']) }}</p>
            <p class="text-xs text-slate-500 mt-1">
                Partisipasi: <strong class="text-[#0B1F3A]">{{ $blmRecap['participationRate'] }}%</strong> ({{ $blmRecap['notVotedCount'] }} belum memilih)
            </p>
        </div>

        <div class="bg-[#0B1F3A] text-white rounded-2xl p-5 border border-[#C9A227]/30 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#C9A227]">Integritas Kotak Suara</p>
            <p class="text-xl font-bold text-white mt-2">
                {{ $isIntegrityValid ? 'Valid & Seimbang' : 'Perlu Pemeriksaan' }}
            </p>
            <p class="text-xs text-slate-300 mt-1.5 leading-relaxed">
                Surat suara anonim (`ballots`) cocok dengan kehadiran pemilih.
            </p>
        </div>
    </div>

    <!-- PANEL PENGESAHAN & PUBLIKASI HASIL RESMI -->
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4">
            <div>
                <h2 class="text-sm font-bold text-[#0B1F3A]">Pengesahan &amp; Publikasi Hasil Resmi</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Hasil suara hanya tampil di Portal Publik setelah pemilihan berstatus <strong>CLOSED</strong> dan disahkan secara resmi.
                </p>
            </div>
            <a href="{{ route('home') }}" target="_blank"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-[#0B1F3A] text-[#0B1F3A] hover:bg-[#0B1F3A] hover:text-white text-xs font-semibold transition shrink-0">
                <span>Buka Portal Publik</span>
                <span>&nearr;</span>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Kontrol Pengesahan BEM -->
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4 flex flex-col justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0B1F3A]">01. Pemilihan Ketua &amp; Wakil Ketua BEM</p>
                    @if ($bemElection)
                        <p class="text-xs text-slate-600 mt-1">
                            Status Saat Ini: <strong>{{ strtoupper($bemElection->status) }}</strong> &bull;
                            Publikasi:
                            @if ($bemElection->results_published_at)
                                <span class="text-emerald-700 font-semibold">Disahkan ({{ $bemElection->results_published_at->translatedFormat('d M Y, H:i') }} WIB)</span>
                            @else
                                <span class="text-amber-700 font-semibold">Belum Disahkan</span>
                            @endif
                        </p>
                    @else
                        <p class="text-xs text-slate-500 mt-1">Periode BEM belum dibuat.</p>
                    @endif
                </div>

                @if ($bemElection)
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($bemElection->results_published_at)
                            <form method="POST" action="{{ route('admin.results.unpublish', $bemElection) }}"
                                  onsubmit="return confirm('Cabut publikasi hasil BEM dari Portal Publik?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-4 py-2 rounded-xl border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100 text-xs font-semibold transition cursor-pointer">
                                    Cabut Publikasi BEM
                                </button>
                            </form>
                        @elseif ($bemElection->status === 'closed')
                            <form method="POST" action="{{ route('admin.results.publish', $bemElection) }}"
                                  onsubmit="return confirm('Sahkan dan publikasikan hasil resmi Pemilihan BEM ke Portal Publik sekarang?')">
                                @csrf
                                <button type="submit"
                                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                                    Sahkan &amp; Publikasikan Hasil BEM
                                </button>
                            </form>
                        @else
                            <a href="{{ route('admin.elections.index') }}"
                               class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-semibold transition">
                                Tutup Jadwal BEM Terlebih Dahulu &rarr;
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            <!-- Kontrol Pengesahan BLM -->
            <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-4 flex flex-col justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#0B1F3A]">02. Pemilihan Anggota BLM</p>
                    @if ($blmElection)
                        <p class="text-xs text-slate-600 mt-1">
                            Status Saat Ini: <strong>{{ strtoupper($blmElection->status) }}</strong> &bull;
                            Publikasi:
                            @if ($blmElection->results_published_at)
                                <span class="text-emerald-700 font-semibold">Disahkan ({{ $blmElection->results_published_at->translatedFormat('d M Y, H:i') }} WIB)</span>
                            @else
                                <span class="text-amber-700 font-semibold">Belum Disahkan</span>
                            @endif
                        </p>
                    @else
                        <p class="text-xs text-slate-500 mt-1">Periode BLM belum dibuat.</p>
                    @endif
                </div>

                @if ($blmElection)
                    <div class="flex flex-wrap items-center gap-2">
                        @if ($blmElection->results_published_at)
                            <form method="POST" action="{{ route('admin.results.unpublish', $blmElection) }}"
                                  onsubmit="return confirm('Cabut publikasi hasil BLM dari Portal Publik?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="px-4 py-2 rounded-xl border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100 text-xs font-semibold transition cursor-pointer">
                                    Cabut Publikasi BLM
                                </button>
                            </form>
                        @elseif ($blmElection->status === 'closed')
                            <form method="POST" action="{{ route('admin.results.publish', $blmElection) }}"
                                  onsubmit="return confirm('Sahkan dan publikasikan hasil resmi Pemilihan BLM ke Portal Publik sekarang?')">
                                @csrf
                                <button type="submit"
                                        class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                                    Sahkan &amp; Publikasikan Hasil BLM
                                </button>
                            </form>
                        @else
                            <a href="{{ route('admin.elections.index') }}"
                               class="px-4 py-2 rounded-xl bg-slate-200 hover:bg-slate-300 text-slate-700 text-xs font-semibold transition">
                                Tutup Jadwal BLM Terlebih Dahulu &rarr;
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- REKAPITULASI 01: PEMILIHAN KETUA & WAKIL KETUA BEM -->
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="bg-[#0B1F3A] px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#C9A227]">Rekapitulasi 01</span>
                <h2 class="text-base font-bold text-white">
                    {{ $bemElection?->name ?? 'Pemilihan Ketua & Wakil Ketua BEM' }}
                    @if($bemElection) ({{ $bemElection->academic_year }}) @endif
                </h2>
            </div>

            @if ($bemElection)
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-white border border-white/15">
                        Status: {{ strtoupper($bemElection->status) }}
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $bemElection->results_published_at ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-200' }}">
                        {{ $bemElection->results_published_at ? 'Sudah Dipublikasikan' : 'Belum Dipublikasikan' }}
                    </span>
                </div>
            @endif
        </div>

        <div class="p-6">
            @if (! $bemElection || $bemRecap['candidates']->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 p-8 text-center text-xs text-slate-500">
                    Belum ada data pasangan calon terverifikasi pada Pemilihan BEM.
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                    <div class="lg:col-span-2 overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500 text-xs uppercase">
                                    <th class="py-3 pr-3">No. Urut</th>
                                    <th class="py-3 px-3">Pasangan Calon</th>
                                    <th class="py-3 px-3 text-right">Perolehan Suara</th>
                                    <th class="py-3 pl-3 text-right">Persentase</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($bemRecap['candidates'] as $candidate)
                                    @php
                                        $isLeading = $bemRecap['leadingCandidateId'] === $candidate->id;
                                    @endphp
                                    <tr class="{{ $isLeading ? 'bg-amber-50/50' : '' }}">
                                        <td class="py-4 pr-3 font-extrabold text-[#0B1F3A] whitespace-nowrap">
                                            {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}
                                        </td>
                                        <td class="py-4 px-3">
                                            <div class="flex items-center gap-3">
                                                @if ($candidate->photo)
                                                    <img src="{{ asset('storage/' . $candidate->photo) }}" alt="Foto" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                                                @endif
                                                <div>
                                                    <p class="font-bold text-[#0B1F3A]">
                                                        {{ $candidate->chairman_name ?? $candidate->name }}
                                                        @if ($isLeading)
                                                            <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#C9A227] text-[#0B1F3A]">
                                                                Suara Tertinggi
                                                            </span>
                                                        @endif
                                                    </p>
                                                    @if ($candidate->vice_chairman_name)
                                                        <p class="text-xs text-slate-500">Wakil: {{ $candidate->vice_chairman_name }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-4 px-3 text-right font-bold text-[#0B1F3A] whitespace-nowrap">
                                            {{ number_format($candidate->votes_count) }} suara
                                        </td>
                                        <td class="py-4 pl-3 text-right whitespace-nowrap w-36">
                                            <span class="font-bold text-[#0B1F3A]">{{ $candidate->vote_percentage }}%</span>
                                            <div class="w-full bg-slate-200 rounded-full h-1.5 mt-1.5 overflow-hidden">
                                                <div class="bg-[#0B1F3A] h-1.5 rounded-full" style="width: {{ min(100, $candidate->vote_percentage) }}%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="border-t-2 border-slate-200 bg-slate-50 font-bold text-xs text-[#0B1F3A]">
                                    <td colspan="2" class="py-3 px-3">Total Suara Sah Masuk</td>
                                    <td class="py-3 px-3 text-right">{{ number_format($bemRecap['totalBallots']) }} suara</td>
                                    <td class="py-3 pl-3 text-right">{{ $bemRecap['totalBallots'] > 0 ? '100%' : '0%' }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/80">
                        <p class="text-xs font-bold text-[#0B1F3A] mb-3 text-center">Grafik Perolehan Suara BEM</p>
                        <div class="relative h-56">
                            <canvas id="bemResultChart"></canvas>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- REKAPITULASI 02: PEMILIHAN ANGGOTA BLM -->
    <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="bg-[#0B1F3A] px-6 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <span class="text-[11px] font-bold uppercase tracking-wider text-[#C9A227]">Rekapitulasi 02</span>
                <h2 class="text-base font-bold text-white">
                    {{ $blmElection?->name ?? 'Pemilihan Anggota BLM' }}
                    @if($blmElection) ({{ $blmElection->academic_year }}) @endif
                </h2>
            </div>

            @if ($blmElection)
                <div class="flex items-center gap-2">
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-white border border-white/15">
                        Status: {{ strtoupper($blmElection->status) }}
                    </span>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $blmElection->results_published_at ? 'bg-emerald-500/20 text-emerald-300' : 'bg-amber-500/20 text-amber-200' }}">
                        {{ $blmElection->results_published_at ? 'Sudah Dipublikasikan' : 'Belum Dipublikasikan' }}
                    </span>
                </div>
            @endif
        </div>

        <div class="p-6">
            @if (! $blmElection || $blmRecap['candidates']->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 p-8 text-center text-xs text-slate-500">
                    Belum ada data calon anggota terverifikasi pada Pemilihan BLM.
                </div>
            @else
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                    <div class="lg:col-span-2 overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500 text-xs uppercase">
                                    <th class="py-3 pr-3">No. Urut</th>
                                    <th class="py-3 px-3">Calon Anggota BLM</th>
                                    <th class="py-3 px-3 text-right">Perolehan Suara</th>
                                    <th class="py-3 pl-3 text-right">Persentase</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($blmRecap['candidates'] as $candidate)
                                    @php
                                        $isLeading = $blmRecap['leadingCandidateId'] === $candidate->id;
                                    @endphp
                                    <tr class="{{ $isLeading ? 'bg-amber-50/50' : '' }}">
                                        <td class="py-4 pr-3 font-extrabold text-[#0B1F3A] whitespace-nowrap">
                                            {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}
                                        </td>
                                        <td class="py-4 px-3">
                                            <div class="flex items-center gap-3">
                                                @if ($candidate->photo)
                                                    <img src="{{ asset('storage/' . $candidate->photo) }}" alt="Foto" class="w-10 h-10 rounded-xl object-cover border border-slate-200 shrink-0">
                                                @endif
                                                <p class="font-bold text-[#0B1F3A]">
                                                    {{ $candidate->name }}
                                                    @if ($isLeading)
                                                        <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#C9A227] text-[#0B1F3A]">
                                                            Suara Tertinggi
                                                        </span>
                                                    @endif
                                                </p>
                                            </div>
                                        </td>
                                        <td class="py-4 px-3 text-right font-bold text-[#0B1F3A] whitespace-nowrap">
                                            {{ number_format($candidate->votes_count) }} suara
                                        </td>
                                        <td class="py-4 pl-3 text-right whitespace-nowrap w-36">
                                            <span class="font-bold text-[#0B1F3A]">{{ $candidate->vote_percentage }}%</span>
                                            <div class="w-full bg-slate-200 rounded-full h-1.5 mt-1.5 overflow-hidden">
                                                <div class="bg-[#C9A227] h-1.5 rounded-full" style="width: {{ min(100, $candidate->vote_percentage) }}%"></div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="border-t-2 border-slate-200 bg-slate-50 font-bold text-xs text-[#0B1F3A]">
                                    <td colspan="2" class="py-3 px-3">Total Suara Sah Masuk</td>
                                    <td class="py-3 px-3 text-right">{{ number_format($blmRecap['totalBallots']) }} suara</td>
                                    <td class="py-3 pl-3 text-right">{{ $blmRecap['totalBallots'] > 0 ? '100%' : '0%' }}</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="bg-slate-50 rounded-2xl p-4 border border-slate-200/80">
                        <p class="text-xs font-bold text-[#0B1F3A] mb-3 text-center">Grafik Perolehan Suara BLM</p>
                        <div class="relative h-56">
                            <canvas id="blmResultChart"></canvas>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const bemLabels = {{ \Illuminate\Support\Js::from($bemRecap['candidates']->map(fn($c) => 'No. ' . str_pad((string)$c->candidate_number, 2, '0', STR_PAD_LEFT) . ' ' . ($c->chairman_name ?? $c->name))->values()) }};
        const bemVotes = {{ \Illuminate\Support\Js::from($bemRecap['candidates']->pluck('votes_count')->values()) }};

        const bemCanvas = document.getElementById('bemResultChart');
        if (bemCanvas && bemLabels.length > 0) {
            new Chart(bemCanvas, {
                type: 'bar',
                data: {
                    labels: bemLabels,
                    datasets: [{
                        label: 'Jumlah Suara',
                        data: bemVotes,
                        backgroundColor: ['#0B1F3A', '#C9A227', '#1E3A5F', '#D4AF37'],
                        borderRadius: 8,
                        barThickness: 32,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#E2E8F0' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }

        const blmLabels = {{ \Illuminate\Support\Js::from($blmRecap['candidates']->map(fn($c) => 'No. ' . str_pad((string)$c->candidate_number, 2, '0', STR_PAD_LEFT) . ' ' . $c->name)->values()) }};
        const blmVotes = {{ \Illuminate\Support\Js::from($blmRecap['candidates']->pluck('votes_count')->values()) }};

        const blmCanvas = document.getElementById('blmResultChart');
        if (blmCanvas && blmLabels.length > 0) {
            new Chart(blmCanvas, {
                type: 'bar',
                data: {
                    labels: blmLabels,
                    datasets: [{
                        label: 'Jumlah Suara',
                        data: blmVotes,
                        backgroundColor: ['#C9A227', '#0B1F3A', '#D4AF37', '#1E3A5F'],
                        borderRadius: 8,
                        barThickness: 32,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#E2E8F0' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    });
</script>
@endpush