@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('page_title', 'Dashboard Mahasiswa Pemilih')
@section('page_subtitle', 'Periksa status hak pilih Anda, jadwal pemilihan, serta profil dan visi misi kandidat BEM & BLM.')

@section('content')
    @php
        $electionMeta = function (?string $status): array {
            return match (strtolower((string) $status)) {
                'open' => [
                    'label' => 'Pemilihan Sedang Berlangsung',
                    'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                    'isOpen' => true,
                ],
                'scheduled' => [
                    'label' => 'Terjadwal (Belum Dibuka)',
                    'class' => 'bg-amber-100 text-amber-800 border-amber-200',
                    'isOpen' => false,
                ],
                'closed' => [
                    'label' => 'Pemilihan Telah Ditutup',
                    'class' => 'bg-slate-200 text-slate-700 border-slate-300',
                    'isOpen' => false,
                ],
                'draft' => [
                    'label' => 'Tahap Persiapan',
                    'class' => 'bg-blue-100 text-blue-800 border-blue-200',
                    'isOpen' => false,
                ],
                default => [
                    'label' => 'Belum Dijadwalkan',
                    'class' => 'bg-slate-100 text-slate-500 border-slate-200',
                    'isOpen' => false,
                ],
            };
        };

        $bemStatus = $electionMeta($bemElection?->status);
        $blmStatus = $electionMeta($blmElection?->status);
    @endphp

    <!-- Kartu Profil Mahasiswa -->
    <div class="bg-[#0B1F3A] text-white rounded-2xl p-6 sm:p-7 border border-[#C9A227]/30 shadow-sm relative overflow-hidden">
        <div class="absolute right-0 top-0 w-48 h-48 bg-[#C9A227]/10 rounded-full -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>

        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5 relative z-10">
            <div class="flex items-start sm:items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-[#C9A227] text-[#0B1F3A] font-extrabold text-xl flex items-center justify-center shrink-0 shadow">
                    {{ strtoupper(mb_substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                        <span class="px-2.5 py-0.5 text-[11px] font-semibold rounded-full bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                            Status Mahasiswa Aktif
                        </span>
                        <span class="text-xs text-[#C9A227] font-semibold">
                            NIM: {{ $user->nim }}
                        </span>
                    </div>
                    <h2 class="text-xl sm:text-2xl font-bold text-white tracking-tight">{{ $user->name }}</h2>
                    <p class="text-xs sm:text-sm text-slate-300 mt-0.5">
                        Program Studi {{ $user->student?->study_program ?? 'Ilmu Hukum' }} &bull; {{ $user->student?->faculty ?? 'Fakultas Hukum' }}
                    </p>
                </div>
            </div>

            <div class="bg-white/10 border border-white/15 rounded-xl px-4 py-3 text-xs text-slate-200 max-w-xs">
                <p class="font-semibold text-[#C9A227] mb-1">Jaminan Kerahasiaan Suara</p>
                <p class="leading-relaxed">Sistem hanya mencatat kehadiran partisipasi Anda dan memisahkan identitas dari pilihan kandidat.</p>
            </div>
        </div>
    </div>

    <!-- Status Voting BEM & BLM (Terpisah Secara Independen) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Kartu Status Pemilihan BEM -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between space-y-5">
            <div>
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#C9A227]">Pemilihan 01</span>
                        <h3 class="text-lg font-bold text-[#0B1F3A]">Ketua & Wakil Ketua BEM</h3>
                    </div>
                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full border {{ $bemStatus['class'] }}">
                        {{ $bemStatus['label'] }}
                    </span>
                </div>

                @if ($bemElection)
                    <p class="text-xs text-slate-600 mb-3">{{ $bemElection->name }} ({{ $bemElection->academic_year }})</p>
                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 text-xs text-slate-600 space-y-1">
                        <p><strong class="text-[#0B1F3A]">Mulai Voting:</strong> {{ $bemElection->starts_at ? \Illuminate\Support\Carbon::parse($bemElection->starts_at)->format('d M Y, H:i') . ' WIB' : 'Belum ditentukan' }}</p>
                        <p><strong class="text-[#0B1F3A]">Batas Akhir:</strong> {{ $bemElection->ends_at ? \Illuminate\Support\Carbon::parse($bemElection->ends_at)->format('d M Y, H:i') . ' WIB' : 'Belum ditentukan' }}</p>
                    </div>
                @else
                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 text-xs text-slate-500">
                        Jadwal pemilihan Ketua & Wakil Ketua BEM belum tersedia.
                    </div>
                @endif
            </div>

            <!-- Status Hak Pilih & Tombol Aksi BEM -->
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                @if ($bemParticipation)
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold text-emerald-800">Sudah Menggunakan Hak Pilih</p>
                            <p class="text-[11px] text-slate-500">
                                Tercatat pada {{ \Illuminate\Support\Carbon::parse($bemParticipation->voted_at)->format('d M Y H:i') }} WIB
                            </p>
                        </div>
                    </div>
                    <span class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-100 text-slate-500 text-xs font-semibold">
                        Hak Suara Terkunci
                    </span>
                @else
                    <div>
                        <p class="text-xs font-bold text-amber-700">Belum Menggunakan Hak Pilih</p>
                        <p class="text-[11px] text-slate-500">1 akun berhak memilih 1 pasangan calon BEM.</p>
                    </div>

                    @if ($bemStatus['isOpen'] && Route::has('student.voting.bem.index'))
                        <a href="{{ route('student.voting.bem.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-semibold shadow-sm transition">
                            <span>Mulai Voting BEM</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-[#C9A227]"></span>
                        </a>
                    @elseif ($bemStatus['isOpen'])
                        <span class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#C9A227]/20 text-[#0B1F3A] text-xs font-semibold">
                            Bilik Suara BEM (Tahap 14)
                        </span>
                    @else
                        <button type="button" disabled
                                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-slate-200 text-slate-500 text-xs font-semibold cursor-not-allowed">
                            Voting Belum Dibuka
                        </button>
                    @endif
                @endif
            </div>
        </div>

        <!-- Kartu Status Pemilihan BLM -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col justify-between space-y-5">
            <div>
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div>
                        <span class="text-[11px] font-bold uppercase tracking-wider text-[#C9A227]">Pemilihan 02</span>
                        <h3 class="text-lg font-bold text-[#0B1F3A]">Anggota BLM</h3>
                    </div>
                    <span class="px-2.5 py-1 text-[11px] font-semibold rounded-full border {{ $blmStatus['class'] }}">
                        {{ $blmStatus['label'] }}
                    </span>
                </div>

                @if ($blmElection)
                    <p class="text-xs text-slate-600 mb-3">{{ $blmElection->name }} ({{ $blmElection->academic_year }})</p>
                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 text-xs text-slate-600 space-y-1">
                        <p><strong class="text-[#0B1F3A]">Mulai Voting:</strong> {{ $blmElection->starts_at ? \Illuminate\Support\Carbon::parse($blmElection->starts_at)->format('d M Y, H:i') . ' WIB' : 'Belum ditentukan' }}</p>
                        <p><strong class="text-[#0B1F3A]">Batas Akhir:</strong> {{ $blmElection->ends_at ? \Illuminate\Support\Carbon::parse($blmElection->ends_at)->format('d M Y, H:i') . ' WIB' : 'Belum ditentukan' }}</p>
                    </div>
                @else
                    <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3.5 text-xs text-slate-500">
                        Jadwal pemilihan Anggota BLM belum tersedia.
                    </div>
                @endif
            </div>

            <!-- Status Hak Pilih & Tombol Aksi BLM -->
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                @if ($blmParticipation)
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold text-emerald-800">Sudah Menggunakan Hak Pilih</p>
                            <p class="text-[11px] text-slate-500">
                                Tercatat pada {{ \Illuminate\Support\Carbon::parse($blmParticipation->voted_at)->format('d M Y H:i') }} WIB
                            </p>
                        </div>
                    </div>
                    <span class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-100 text-slate-500 text-xs font-semibold">
                        Hak Suara Terkunci
                    </span>
                @else
                    <div>
                        <p class="text-xs font-bold text-amber-700">Belum Menggunakan Hak Pilih</p>
                        <p class="text-[11px] text-slate-500">1 akun berhak memilih 1 calon anggota BLM.</p>
                    </div>

                    @if ($blmStatus['isOpen'] && Route::has('student.voting.blm.index'))
                        <a href="{{ route('student.voting.blm.index') }}"
                           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-semibold shadow-sm transition">
                            <span>Mulai Voting BLM</span>
                            <span class="w-1.5 h-1.5 rounded-full bg-[#C9A227]"></span>
                        </a>
                    @elseif ($blmStatus['isOpen'])
                        <span class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-[#C9A227]/20 text-[#0B1F3A] text-xs font-semibold">
                            Bilik Suara BLM (Tahap 15)
                        </span>
                    @else
                        <button type="button" disabled
                                class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-slate-200 text-slate-500 text-xs font-semibold cursor-not-allowed">
                            Voting Belum Dibuka
                        </button>
                    @endif
                @endif
            </div>
        </div>
    </div>

    <!-- Daftar Pasangan Calon BEM Terverifikasi -->
    <section class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-base font-bold text-[#0B1F3A]">Pasangan Calon Ketua & Wakil Ketua BEM</h3>
                <p class="text-xs text-slate-500">Daftar pasangan calon resmi yang telah diverifikasi oleh Panitia Pemilihan.</p>
            </div>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#0B1F3A]/10 text-[#0B1F3A] self-start sm:self-auto">
                {{ $bemCandidates->count() }} Pasangan Calon
            </span>
        </div>

        @if ($bemCandidates->isEmpty())
            <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 p-8 text-center text-xs text-slate-500">
                Belum ada pasangan calon BEM yang diverifikasi untuk ditampilkan.
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                @foreach ($bemCandidates as $candidate)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 overflow-hidden flex flex-col justify-between hover:border-[#C9A227] transition">
                        <div>
                            <!-- Header Nomor Urut & Foto -->
                            <div class="relative bg-[#0B1F3A] p-5 text-center">
                                <span class="absolute top-3 left-3 px-3 py-1 rounded-lg bg-[#C9A227] text-[#0B1F3A] font-extrabold text-xs shadow">
                                    No. Urut {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                @if ($candidate->photo)
                                    <img src="{{ asset('storage/' . $candidate->photo) }}"
                                         alt="Foto Paslon {{ $candidate->candidate_number }}"
                                         class="w-24 h-24 rounded-2xl object-cover mx-auto border-2 border-[#C9A227] shadow-md mt-4">
                                @else
                                    <div class="w-24 h-24 rounded-2xl bg-white/10 border-2 border-[#C9A227]/60 text-[#C9A227] flex items-center justify-center mx-auto mt-4 text-2xl font-bold">
                                        {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}
                                    </div>
                                @endif
                            </div>

                            <!-- Nama Paslon -->
                            <div class="p-5 space-y-3">
                                <div>
                                    <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Calon Ketua BEM</p>
                                    <p class="text-sm font-bold text-[#0B1F3A]">{{ $candidate->chairman_name ?? $candidate->name }}</p>
                                </div>
                                @if ($candidate->vice_chairman_name)
                                    <div>
                                        <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Calon Wakil Ketua BEM</p>
                                        <p class="text-sm font-semibold text-slate-700">{{ $candidate->vice_chairman_name }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="px-5 pb-5">
                            <button type="button"
                                    onclick="openVisionModal('Paslon BEM No. {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }} — {{ addslashes($candidate->chairman_name ?? $candidate->name) }}', {{ \Illuminate\Support\Js::from($candidate->vision) }}, {{ \Illuminate\Support\Js::from($candidate->mission) }})"
                                    class="w-full py-2.5 px-4 rounded-xl border border-[#0B1F3A] text-[#0B1F3A] hover:bg-[#0B1F3A] hover:text-white text-xs font-semibold transition cursor-pointer">
                                Lihat Visi & Misi
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Daftar Calon Anggota BLM Terverifikasi -->
    <section class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 border-b border-slate-100 pb-4">
            <div>
                <h3 class="text-base font-bold text-[#0B1F3A]">Calon Anggota Badan Legislatif Mahasiswa (BLM)</h3>
                <p class="text-xs text-slate-500">Kandidat perseorangan yang telah diverifikasi oleh Panitia Pemilihan.</p>
            </div>
            <span class="text-xs font-semibold px-3 py-1 rounded-full bg-[#0B1F3A]/10 text-[#0B1F3A] self-start sm:self-auto">
                {{ $blmCandidates->count() }} Kandidat
            </span>
        </div>

        @if ($blmCandidates->isEmpty())
            <div class="rounded-xl bg-slate-50 border border-dashed border-slate-300 p-8 text-center text-xs text-slate-500">
                Belum ada calon anggota BLM yang diverifikasi untuk ditampilkan.
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($blmCandidates as $candidate)
                    <div class="rounded-2xl border border-slate-200 bg-slate-50/50 overflow-hidden flex flex-col justify-between hover:border-[#C9A227] transition">
                        <div>
                            <div class="relative bg-[#0B1F3A] p-4 text-center">
                                <span class="absolute top-3 left-3 px-2.5 py-0.5 rounded-lg bg-[#C9A227] text-[#0B1F3A] font-extrabold text-xs shadow">
                                    No. {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}
                                </span>

                                @if ($candidate->photo)
                                    <img src="{{ asset('storage/' . $candidate->photo) }}"
                                         alt="Foto Kandidat {{ $candidate->name }}"
                                         class="w-20 h-20 rounded-2xl object-cover mx-auto border-2 border-[#C9A227] shadow-md mt-4">
                                @else
                                    <div class="w-20 h-20 rounded-2xl bg-white/10 border-2 border-[#C9A227]/60 text-[#C9A227] flex items-center justify-center mx-auto mt-4 text-xl font-bold">
                                        {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}
                                    </div>
                                @endif
                            </div>

                            <div class="p-4 text-center">
                                <p class="text-[11px] uppercase tracking-wider text-slate-400 font-semibold">Calon Anggota BLM</p>
                                <p class="text-sm font-bold text-[#0B1F3A] mt-0.5">{{ $candidate->name }}</p>
                            </div>
                        </div>

                        <div class="px-4 pb-4">
                            <button type="button"
                                    onclick="openVisionModal('Calon BLM No. {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }} — {{ addslashes($candidate->name) }}', {{ \Illuminate\Support\Js::from($candidate->vision) }}, {{ \Illuminate\Support\Js::from($candidate->mission) }})"
                                    class="w-full py-2 px-3 rounded-xl border border-[#0B1F3A] text-[#0B1F3A] hover:bg-[#0B1F3A] hover:text-white text-xs font-semibold transition cursor-pointer">
                                Lihat Visi & Misi
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Pengumuman Pemilihan -->
    @if ($announcements->isNotEmpty())
        <section class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm space-y-4">
            <div>
                <h3 class="text-base font-bold text-[#0B1F3A]">Pengumuman Resmi Pemilihan</h3>
                <p class="text-xs text-slate-500">Informasi terbaru dari Komisi Pemilihan Umum Mahasiswa Fakultas Hukum.</p>
            </div>
            <div class="divide-y divide-slate-100">
                @foreach ($announcements as $announcement)
                    <div class="py-3.5 first:pt-0 last:pb-0">
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <h4 class="text-sm font-bold text-[#0B1F3A]">{{ $announcement->title }}</h4>
                            <span class="text-[11px] text-slate-400">{{ $announcement->created_at?->format('d M Y') }}</span>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $announcement->content }}</p>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <!-- Modal Visi & Misi Kandidat -->
    <div id="visionModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-xl border border-slate-200 overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h4 id="modalCandidateTitle" class="text-sm font-bold text-white pr-4">Visi & Misi Kandidat</h4>
                <button type="button" onclick="closeVisionModal()" class="text-slate-300 hover:text-white p-1 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto text-xs sm:text-sm">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#C9A227] mb-1">Visi</p>
                    <div id="modalCandidateVision" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 leading-relaxed whitespace-pre-line"></div>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#C9A227] mb-1">Misi</p>
                    <div id="modalCandidateMission" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 leading-relaxed whitespace-pre-line"></div>
                </div>
            </div>

            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 text-right">
                <button type="button" onclick="closeVisionModal()"
                        class="px-5 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-semibold hover:bg-[#132F56] transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openVisionModal(title, vision, mission) {
        const modal = document.getElementById('visionModal');
        document.getElementById('modalCandidateTitle').textContent = title;
        document.getElementById('modalCandidateVision').textContent = vision || 'Visi belum diisi.';
        document.getElementById('modalCandidateMission').textContent = mission || 'Misi belum diisi.';

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeVisionModal() {
        const modal = document.getElementById('visionModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('visionModal')?.addEventListener('click', function (e) {
        if (e.target === this) {
            closeVisionModal();
        }
    });
</script>
@endpush