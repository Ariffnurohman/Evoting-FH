@extends('layouts.app')

@section('title', 'Rekapitulasi Hasil Pemilihan')
@section('page_title', 'Rekapitulasi Hasil Pemilihan (Panitia)')
@section('page_subtitle', 'Pemantauan perolehan suara sah BEM dan BLM sesuai kewenangan Panitia Pemilihan.')

@section('content')
    @php
        $bemElection = $bemRecap['election'];
        $blmElection = $blmRecap['election'];
    @endphp

    <!-- Ringkasan Statistik -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Pemilih Tetap</p>
            <p class="text-3xl font-bold text-[#0B1F3A] mt-2">{{ number_format($activeVotersCount) }}</p>
            <p class="text-xs text-slate-500 mt-1">Mahasiswa aktif berhak memilih</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Suara Masuk BEM</p>
            <p class="text-3xl font-bold text-[#0B1F3A] mt-2">{{ number_format($bemRecap['totalBallots']) }}</p>
            <p class="text-xs text-slate-500 mt-1">Partisipasi {{ $bemRecap['participationRate'] }}%</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Suara Masuk BLM</p>
            <p class="text-3xl font-bold text-[#0B1F3A] mt-2">{{ number_format($blmRecap['totalBallots']) }}</p>
            <p class="text-xs text-slate-500 mt-1">Partisipasi {{ $blmRecap['participationRate'] }}%</p>
        </div>
    </div>

    <!-- Rekapitulasi BEM & BLM -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Rekap BEM -->
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h2 class="text-sm font-bold text-white">Perolehan Suara BEM</h2>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#C9A227] text-[#0B1F3A]">
                    Total: {{ number_format($bemRecap['totalBallots']) }} suara
                </span>
            </div>

            <div class="p-6 space-y-5">
                @if (! $bemElection || $bemRecap['candidates']->isEmpty())
                    <p class="text-xs text-slate-500 text-center py-6">Belum ada data kandidat terverifikasi.</p>
                @else
                    <div class="relative h-52">
                        <canvas id="committeeBemChart"></canvas>
                    </div>

                    <div class="divide-y divide-slate-100 text-xs">
                        @foreach ($bemRecap['candidates'] as $candidate)
                            <div class="py-3 flex items-center justify-between gap-3">
                                <div>
                                    <p class="font-bold text-[#0B1F3A]">
                                        No. {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }} — {{ $candidate->chairman_name ?? $candidate->name }}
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
                @endif
            </div>
        </section>

        <!-- Rekap BLM -->
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h2 class="text-sm font-bold text-white">Perolehan Suara BLM</h2>
                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#C9A227] text-[#0B1F3A]">
                    Total: {{ number_format($blmRecap['totalBallots']) }} suara
                </span>
            </div>

            <div class="p-6 space-y-5">
                @if (! $blmElection || $blmRecap['candidates']->isEmpty())
                    <p class="text-xs text-slate-500 text-center py-6">Belum ada data kandidat terverifikasi.</p>
                @else
                    <div class="relative h-52">
                        <canvas id="committeeBlmChart"></canvas>
                    </div>

                    <div class="divide-y divide-slate-100 text-xs">
                        @foreach ($blmRecap['candidates'] as $candidate)
                            <div class="py-3 flex items-center justify-between gap-3">
                                <p class="font-bold text-[#0B1F3A]">
                                    No. {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }} — {{ $candidate->name }}
                                </p>
                                <div class="text-right shrink-0">
                                    <p class="font-bold text-[#0B1F3A]">{{ number_format($candidate->votes_count) }} suara</p>
                                    <p class="text-slate-500">{{ $candidate->vote_percentage }}%</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>

    <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-600">
        <strong>Catatan Kewenangan:</strong> Data rekapitulasi bersifat <em>read-only</em>. Sistem tidak menyediakan fitur ubah maupun hapus suara yang telah masuk, dan pengesahan publikasi hasil dilakukan oleh Administrator setelah pemilihan ditutup.
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const bemLabels = {{ \Illuminate\Support\Js::from($bemRecap['candidates']->map(fn($c) => 'No. ' . str_pad((string)$c->candidate_number, 2, '0', STR_PAD_LEFT))->values()) }};
        const bemVotes = {{ \Illuminate\Support\Js::from($bemRecap['candidates']->pluck('votes_count')->values()) }};

        const bemEl = document.getElementById('committeeBemChart');
        if (bemEl && bemLabels.length > 0) {
            new Chart(bemEl, {
                type: 'bar',
                data: {
                    labels: bemLabels,
                    datasets: [{
                        label: 'Suara',
                        data: bemVotes,
                        backgroundColor: '#0B1F3A',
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

        const blmLabels = {{ \Illuminate\Support\Js::from($blmRecap['candidates']->map(fn($c) => 'No. ' . str_pad((string)$c->candidate_number, 2, '0', STR_PAD_LEFT))->values()) }};
        const blmVotes = {{ \Illuminate\Support\Js::from($blmRecap['candidates']->pluck('votes_count')->values()) }};

        const blmEl = document.getElementById('committeeBlmChart');
        if (blmEl && blmLabels.length > 0) {
            new Chart(blmEl, {
                type: 'bar',
                data: {
                    labels: blmLabels,
                    datasets: [{
                        label: 'Suara',
                        data: blmVotes,
                        backgroundColor: '#C9A227',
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
    });
</script>
@endpush