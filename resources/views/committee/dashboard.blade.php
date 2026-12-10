@extends('layouts.app')

@section('title', 'Dashboard Panitia')
@section('page_title', 'Dashboard Panitia Pemilihan')
@section('page_subtitle', 'Verifikasi kandidat BEM & BLM, monitoring kehadiran pemilih, dan informasi jadwal pemilihan.')

@section('content')
    @php
        $statusMeta = function (?string $status): array {
            return match (strtolower((string) $status)) {
                'open' => [
                    'label' => 'Berlangsung (Data Kandidat Dikunci)',
                    'short' => 'Berlangsung',
                    'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                    'locked' => true,
                ],
                'scheduled' => [
                    'label' => 'Terjadwal',
                    'short' => 'Terjadwal',
                    'class' => 'bg-amber-100 text-amber-800 border-amber-200',
                    'locked' => false,
                ],
                'closed' => [
                    'label' => 'Ditutup (Data Dikunci)',
                    'short' => 'Ditutup',
                    'class' => 'bg-slate-200 text-slate-700 border-slate-300',
                    'locked' => true,
                ],
                'draft' => [
                    'label' => 'Draft Persiapan',
                    'short' => 'Draft',
                    'class' => 'bg-blue-100 text-blue-800 border-blue-200',
                    'locked' => false,
                ],
                default => [
                    'label' => 'Belum Diatur Admin',
                    'short' => 'Belum Diatur',
                    'class' => 'bg-slate-100 text-slate-500 border-slate-200',
                    'locked' => false,
                ],
            };
        };

        $bemMeta = $statusMeta($bemElection?->status);
        $blmMeta = $statusMeta($blmElection?->status);
    @endphp

    <!-- Kartu Ringkasan Operasional Panitia -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <!-- Kandidat BEM -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kandidat BEM</span>
                <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full border {{ $bemMeta['class'] }}">
                    {{ $bemMeta['short'] }}
                </span>
            </div>
            <p class="text-3xl font-bold text-[#0B1F3A]">{{ number_format($bemVerifiedCandidates) }} <span class="text-sm font-normal text-slate-500">/ {{ number_format($bemTotalCandidates) }}</span></p>
            <p class="text-xs text-slate-500 mt-1">
                Terverifikasi &bull; <span class="font-semibold text-amber-700">{{ $bemPendingCandidates }} menunggu verifikasi</span>
            </p>
        </div>

        <!-- Kandidat BLM -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kandidat BLM</span>
                <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full border {{ $blmMeta['class'] }}">
                    {{ $blmMeta['short'] }}
                </span>
            </div>
            <p class="text-3xl font-bold text-[#0B1F3A]">{{ number_format($blmVerifiedCandidates) }} <span class="text-sm font-normal text-slate-500">/ {{ number_format($blmTotalCandidates) }}</span></p>
            <p class="text-xs text-slate-500 mt-1">
                Terverifikasi &bull; <span class="font-semibold text-amber-700">{{ $blmPendingCandidates }} menunggu verifikasi</span>
            </p>
        </div>

        <!-- Partisipasi Pemilih BEM -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pemilih BEM</span>
                <span class="text-xs font-bold text-[#0B1F3A] bg-[#C9A227]/20 px-2.5 py-0.5 rounded-full">
                    {{ $bemParticipationRate }}%
                </span>
            </div>
            <p class="text-3xl font-bold text-[#0B1F3A]">{{ number_format($bemVotedCount) }}</p>
            <p class="text-xs text-slate-500 mt-1">
                Sudah memilih &bull; {{ number_format($bemNotVotedCount) }} belum memilih
            </p>
        </div>

        <!-- Partisipasi Pemilih BLM -->
        <div class="bg-[#0B1F3A] text-white rounded-2xl p-5 border border-[#C9A227]/30 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-semibold uppercase tracking-wider text-[#C9A227]">Pemilih BLM</span>
                <span class="text-xs font-bold text-[#0B1F3A] bg-[#C9A227] px-2.5 py-0.5 rounded-full">
                    {{ $blmParticipationRate }}%
                </span>
            </div>
            <p class="text-3xl font-bold text-white">{{ number_format($blmVotedCount) }}</p>
            <p class="text-xs text-slate-300 mt-1">
                Sudah memilih &bull; {{ number_format($blmNotVotedCount) }} belum memilih
            </p>
        </div>
    </div>

    <!-- Grafik Monitoring Pemilih & Status Jadwal Pemilihan -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Chart Monitoring Kehadiran Pemilih -->
        <div class="lg:col-span-2 bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                <div>
                    <h2 class="text-base font-bold text-[#0B1F3A]">Monitoring Kehadiran Pemilih</h2>
                    <p class="text-xs text-slate-500">Total Daftar Pemilih Tetap (Mahasiswa Aktif): <strong>{{ number_format($activeStudentsCount) }}</strong> mahasiswa</p>
                </div>
            </div>
            <div class="relative h-64">
                <canvas id="committeeVoterChart"></canvas>
            </div>
        </div>

        <!-- Jadwal & Status Kunci Data Kandidat -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
            <div>
                <h2 class="text-base font-bold text-[#0B1F3A]">Jadwal & Status Penguncian</h2>
                <p class="text-xs text-slate-500">Data kandidat dikunci otomatis saat pemilihan dibuka</p>
            </div>

            <!-- Jadwal BEM -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/80 space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0B1F3A]">Pemilihan BEM</span>
                    <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full border {{ $bemMeta['class'] }}">
                        {{ $bemMeta['short'] }}
                    </span>
                </div>
                @if ($bemElection)
                    <p class="text-sm font-semibold text-slate-800">{{ $bemElection->name }}</p>
                    <p class="text-xs text-slate-500">
                        Mulai: {{ $bemElection->starts_at ? \Illuminate\Support\Carbon::parse($bemElection->starts_at)->format('d M Y H:i') : 'Belum diatur' }}
                    </p>
                    <p class="text-xs text-slate-500">
                        Selesai: {{ $bemElection->ends_at ? \Illuminate\Support\Carbon::parse($bemElection->ends_at)->format('d M Y H:i') : 'Belum diatur' }}
                    </p>
                    <p class="text-[11px] pt-1 font-medium {{ $bemMeta['locked'] ? 'text-red-600' : 'text-emerald-700' }}">
                        {{ $bemMeta['locked'] ? 'Data kandidat terkunci (tidak dapat diubah).' : 'Data kandidat dapat dikelola & diverifikasi.' }}
                    </p>
                @else
                    <p class="text-xs text-slate-500">Periode pemilihan BEM belum dibuat oleh Admin.</p>
                @endif
            </div>

            <!-- Jadwal BLM -->
            <div class="p-4 rounded-xl border border-slate-200 bg-slate-50/80 space-y-1.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0B1F3A]">Pemilihan BLM</span>
                    <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full border {{ $blmMeta['class'] }}">
                        {{ $blmMeta['short'] }}
                    </span>
                </div>
                @if ($blmElection)
                    <p class="text-sm font-semibold text-slate-800">{{ $blmElection->name }}</p>
                    <p class="text-xs text-slate-500">
                        Mulai: {{ $blmElection->starts_at ? \Illuminate\Support\Carbon::parse($blmElection->starts_at)->format('d M Y H:i') : 'Belum diatur' }}
                    </p>
                    <p class="text-xs text-slate-500">
                        Selesai: {{ $blmElection->ends_at ? \Illuminate\Support\Carbon::parse($blmElection->ends_at)->format('d M Y H:i') : 'Belum diatur' }}
                    </p>
                    <p class="text-[11px] pt-1 font-medium {{ $blmMeta['locked'] ? 'text-red-600' : 'text-emerald-700' }}">
                        {{ $blmMeta['locked'] ? 'Data kandidat terkunci (tidak dapat diubah).' : 'Data kandidat dapat dikelola & diverifikasi.' }}
                    </p>
                @else
                    <p class="text-xs text-slate-500">Periode pemilihan BLM belum dibuat oleh Admin.</p>
                @endif
            </div>
        </div>
    </div>

    <!-- Daftar Ringkas Status Verifikasi Kandidat BEM & BLM -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Tabel Ringkas Kandidat BEM -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-[#0B1F3A]">Daftar Pasangan Calon BEM</h2>
                    <p class="text-xs text-slate-500">Kandidat yang tampil di bilik suara hanya yang berstatus terverifikasi</p>
                </div>
            </div>

            @if ($bemCandidates->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 p-6 text-center text-xs text-slate-500">
                    Belum ada pasangan calon BEM yang didaftarkan.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500 uppercase">
                                <th class="py-2.5 pr-3">No.</th>
                                <th class="py-2.5 px-3">Ketua & Wakil Ketua</th>
                                <th class="py-2.5 pl-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($bemCandidates as $candidate)
                                <tr>
                                    <td class="py-3 pr-3 font-bold text-[#0B1F3A]">{{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="py-3 px-3">
                                        <p class="font-semibold text-slate-800">{{ $candidate->chairman_name ?? $candidate->name }}</p>
                                        @if ($candidate->vice_chairman_name)
                                            <p class="text-slate-500">Wakil: {{ $candidate->vice_chairman_name }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3 pl-3 text-right">
                                        @if ($candidate->status === 'verified')
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">Terverifikasi</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">Menunggu Verifikasi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- Tabel Ringkas Kandidat BLM -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-[#0B1F3A]">Daftar Calon Anggota BLM</h2>
                    <p class="text-xs text-slate-500">Kandidat perseorangan yang terdaftar pada pemilihan BLM</p>
                </div>
            </div>

            @if ($blmCandidates->isEmpty())
                <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 p-6 text-center text-xs text-slate-500">
                    Belum ada calon anggota BLM yang didaftarkan.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500 uppercase">
                                <th class="py-2.5 pr-3">No.</th>
                                <th class="py-2.5 px-3">Nama Calon Anggota</th>
                                <th class="py-2.5 pl-3 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($blmCandidates as $candidate)
                                <tr>
                                    <td class="py-3 pr-3 font-bold text-[#0B1F3A]">{{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}</td>
                                    <td class="py-3 px-3 font-semibold text-slate-800">{{ $candidate->name }}</td>
                                    <td class="py-3 pl-3 text-right">
                                        @if ($candidate->status === 'verified')
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">Terverifikasi</span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">Menunggu Verifikasi</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('committeeVoterChart');
        if (ctx) {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: ['Pemilihan BEM', 'Pemilihan BLM'],
                    datasets: [
                        {
                            label: 'Sudah Memilih',
                            data: [{{ $bemVotedCount }}, {{ $blmVotedCount }}],
                            backgroundColor: '#0B1F3A',
                            borderRadius: 8,
                            barThickness: 38,
                        },
                        {
                            label: 'Belum Memilih',
                            data: [{{ $bemNotVotedCount }}, {{ $blmNotVotedCount }}],
                            backgroundColor: '#C9A227',
                            borderRadius: 8,
                            barThickness: 38,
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
    });
</script>
@endpush