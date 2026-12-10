@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Administrator')
@section('page_subtitle', 'Ringkasan statistik pemilih, kandidat, jadwal pemilihan, dan log sistem.')

@section('content')
    @php
        $statusBadge = function (?string $status): array {
            return match (strtolower((string) $status)) {
                'open' => ['label' => 'Berlangsung', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
                'scheduled' => ['label' => 'Terjadwal', 'class' => 'bg-amber-100 text-amber-800 border-amber-200'],
                'closed' => ['label' => 'Ditutup', 'class' => 'bg-slate-200 text-slate-700 border-slate-300'],
                'draft' => ['label' => 'Draft', 'class' => 'bg-blue-100 text-blue-800 border-blue-200'],
                default => ['label' => 'Belum Diatur', 'class' => 'bg-slate-100 text-slate-500 border-slate-200'],
            };
        };

        $bemBadge = $statusBadge($bemElection?->status);
        $blmBadge = $statusBadge($blmElection?->status);
    @endphp

    <!-- Kartu Ringkasan Utama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <!-- Total Mahasiswa Aktif -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Mahasiswa Aktif</span>
                <span class="w-9 h-9 rounded-xl bg-[#0B1F3A] text-[#C9A227] flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </span>
            </div>
            <p class="text-3xl font-bold text-[#0B1F3A]">{{ number_format($activeStudentsCount) }}</p>
            <p class="text-xs text-slate-500 mt-1">Dari total {{ number_format($totalStudentsCount) }} akun mahasiswa &bull; {{ $activeCommitteeCount }} panitia aktif</p>
        </div>

        <!-- Kandidat BEM -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Paslon BEM</span>
                <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full border {{ $bemBadge['class'] }}">
                    {{ $bemBadge['label'] }}
                </span>
            </div>
            <p class="text-3xl font-bold text-[#0B1F3A]">{{ number_format($bemVerifiedCandidates) }}</p>
            <p class="text-xs text-slate-500 mt-1">Terverifikasi dari {{ number_format($bemTotalCandidates) }} paslon terdaftar</p>
        </div>

        <!-- Kandidat BLM -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kandidat BLM</span>
                <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full border {{ $blmBadge['class'] }}">
                    {{ $blmBadge['label'] }}
                </span>
            </div>
            <p class="text-3xl font-bold text-[#0B1F3A]">{{ number_format($blmVerifiedCandidates) }}</p>
            <p class="text-xs text-slate-500 mt-1">Terverifikasi dari {{ number_format($blmTotalCandidates) }} calon terdaftar</p>
        </div>

        <!-- Tingkat Partisipasi -->
        <div class="bg-[#0B1F3A] text-white rounded-2xl p-5 border border-[#C9A227]/30 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#C9A227]">Partisipasi Voting</span>
                <span class="w-2 h-2 rounded-full bg-[#C9A227]"></span>
            </div>
            <div class="flex items-baseline justify-between gap-2">
                <div>
                    <p class="text-2xl font-bold text-white">{{ $bemParticipationRate }}%</p>
                    <p class="text-[11px] text-slate-300">BEM ({{ $bemVotedCount }} suara)</p>
                </div>
                <div class="h-8 w-px bg-white/15"></div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-white">{{ $blmParticipationRate }}%</p>
                    <p class="text-[11px] text-slate-300">BLM ({{ $blmVotedCount }} suara)</p>
                </div>
            </div>
            <p class="text-[11px] text-slate-300 mt-2">Belum memilih: {{ $bemNotVotedCount }} (BEM) / {{ $blmNotVotedCount }} (BLM)</p>
        </div>
    </div>

    <!-- Bagian Grafik Statistik (Chart.js) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Bar Chart Partisipasi -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-[#0B1F3A]">Statistik Partisipasi Mahasiswa</h2>
                    <p class="text-xs text-slate-500">Perbandingan mahasiswa yang sudah memilih dan belum memilih pada BEM & BLM</p>
                </div>
            </div>
            <div class="relative h-64">
                <canvas id="participationBarChart"></canvas>
            </div>
        </div>

        <!-- Doughnut Chart Rasio BEM -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between">
            <div>
                <h2 class="text-base font-bold text-[#0B1F3A]">Rasio Kehadiran Pemilih</h2>
                <p class="text-xs text-slate-500 mb-4">Persentase hak suara yang telah digunakan</p>
            </div>
            <div class="relative h-52">
                <canvas id="participationDoughnutChart"></canvas>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 grid grid-cols-2 gap-2 text-center text-xs">
                <div class="p-2 rounded-xl bg-slate-50">
                    <p class="text-slate-500">Suara Masuk BEM</p>
                    <p class="font-bold text-[#0B1F3A] text-sm">{{ $bemVotedCount }} / {{ $activeStudentsCount }}</p>
                </div>
                <div class="p-2 rounded-xl bg-slate-50">
                    <p class="text-slate-500">Suara Masuk BLM</p>
                    <p class="font-bold text-[#C9A227] text-sm">{{ $blmVotedCount }} / {{ $activeStudentsCount }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Jadwal Pemilihan & Audit Log -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Status Periode Pemilihan -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
            <div>
                <h2 class="text-base font-bold text-[#0B1F3A]">Periode Pemilihan Aktif</h2>
                <p class="text-xs text-slate-500">Status jadwal penyelenggaraan BEM dan BLM</p>
            </div>

            <!-- Card BEM -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70">
                <div class="flex items-center justify-between gap-2 mb-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0B1F3A]">Pemilihan Ketua & Wakil Ketua BEM</span>
                    <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full border {{ $bemBadge['class'] }}">
                        {{ $bemBadge['label'] }}
                    </span>
                </div>
                @if ($bemElection)
                    <p class="text-sm font-semibold text-slate-800">{{ $bemElection->name }} ({{ $bemElection->academic_year }})</p>
                    <p class="text-xs text-slate-500 mt-1">
                        Jadwal: {{ $bemElection->starts_at?->format('d M Y H:i') ?? 'Belum diatur' }} — {{ $bemElection->ends_at?->format('d M Y H:i') ?? 'Belum diatur' }}
                    </p>
                @else
                    <p class="text-xs text-slate-500 mt-1">Belum ada periode pemilihan BEM yang dibuat.</p>
                @endif
            </div>

            <!-- Card BLM -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/70">
                <div class="flex items-center justify-between gap-2 mb-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0B1F3A]">Pemilihan Anggota BLM</span>
                    <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full border {{ $blmBadge['class'] }}">
                        {{ $blmBadge['label'] }}
                    </span>
                </div>
                @if ($blmElection)
                    <p class="text-sm font-semibold text-slate-800">{{ $blmElection->name }} ({{ $blmElection->academic_year }})</p>
                    <p class="text-xs text-slate-500 mt-1">
                        Jadwal: {{ $blmElection->starts_at?->format('d M Y H:i') ?? 'Belum diatur' }} — {{ $blmElection->ends_at?->format('d M Y H:i') ?? 'Belum diatur' }}
                    </p>
                @else
                    <p class="text-xs text-slate-500 mt-1">Belum ada periode pemilihan BLM yang dibuat.</p>
                @endif
            </div>
        </div>

        <!-- Audit Log Terbaru -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            <div class="mb-4">
                <h2 class="text-base font-bold text-[#0B1F3A]">Audit Log Aktivitas Terbaru</h2>
                <p class="text-xs text-slate-500">Catatan keamanan & aktivitas sistem (tanpa identitas pilihan suara)</p>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($recentLogs as $log)
                    <div class="py-3 first:pt-0 last:pb-0 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-[#0B1F3A]">
                                {{ $log->user?->name ?? 'Sistem' }}
                                <span class="ml-1.5 px-2 py-0.5 rounded bg-slate-100 text-slate-600 text-[10px] font-medium">
                                    {{ $log->activity }}
                                </span>
                            </p>
                            <p class="text-xs text-slate-600 mt-0.5 break-words">{{ $log->description }}</p>
                        </div>
                        <span class="text-[11px] text-slate-400 whitespace-nowrap shrink-0">
                            {{ $log->created_at?->diffForHumans() }}
                        </span>
                    </div>
                @empty
                    <p class="text-xs text-slate-500 py-4 text-center">Belum ada catatan aktivitas sistem.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const barCtx = document.getElementById('participationBarChart');
        if (barCtx) {
            new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels: ['Pemilihan BEM', 'Pemilihan BLM'],
                    datasets: [
                        {
                            label: 'Sudah Memilih',
                            data: [{{ $bemVotedCount }}, {{ $blmVotedCount }}],
                            backgroundColor: '#0B1F3A',
                            borderRadius: 8,
                            barThickness: 36,
                        },
                        {
                            label: 'Belum Memilih',
                            data: [{{ $bemNotVotedCount }}, {{ $blmNotVotedCount }}],
                            backgroundColor: '#C9A227',
                            borderRadius: 8,
                            barThickness: 36,
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 16 }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                            grid: { color: '#F1F5F9' }
                        },
                        x: {
                            grid: { display: false }
                        }
                    }
                }
            });
        }

        const doughnutCtx = document.getElementById('participationDoughnutChart');
        if (doughnutCtx) {
            const totalVoted = {{ $bemVotedCount + $blmVotedCount }};
            const totalNotVoted = {{ $bemNotVotedCount + $blmNotVotedCount }};
            const hasData = (totalVoted + totalNotVoted) > 0;

            new Chart(doughnutCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Suara Digunakan', 'Belum Digunakan'],
                    datasets: [{
                        data: hasData ? [totalVoted, totalNotVoted] : [0, 1],
                        backgroundColor: ['#0B1F3A', '#E2E8F0'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '70%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, padding: 14 }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush