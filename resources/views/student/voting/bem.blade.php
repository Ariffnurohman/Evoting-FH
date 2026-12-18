@extends('layouts.app')

@section('title', 'Bilik Suara BEM')
@section('page_title', 'Bilik Suara Pemilihan BEM')
@section('page_subtitle', 'Pilih satu pasangan calon Ketua & Wakil Ketua BEM. Pilihan Anda bersifat rahasia dan tidak dapat diubah setelah dikirim.')

@section('content')
    @php
        $showBlankBallot = $showBlankBallot ?? ($candidates->count() < 2);
    @endphp

    <!-- Banner Informasi Pemilih & Jaminan Anonimitas -->
    <div class="bg-[#0B1F3A] text-white rounded-2xl p-5 sm:p-6 border border-[#C9A227]/30 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#C9A227] text-[#0B1F3A] mb-2">
                {{ $bemElection->name }} ({{ $bemElection->academic_year }})
            </span>
            <h2 class="text-lg font-bold text-white">Pemilih: {{ $user->name }} (NIM: {{ $user->nim }})</h2>
            <p class="text-xs text-slate-300 mt-1">
                Silakan pelajari profil, visi, dan misi setiap pasangan calon sebelum menekan tombol pilih.
            </p>
        </div>

        <div class="bg-white/10 border border-white/15 rounded-xl px-4 py-3 text-xs text-slate-200 max-w-xs shrink-0">
            <p class="font-bold text-[#C9A227] mb-0.5">Surat Suara Rahasia</p>
            <p class="leading-relaxed">Identitas NIM Anda tidak disimpan pada tabel surat suara (`ballots`).</p>
        </div>
    </div>

    @if ($showBlankBallot)
        <div class="rounded-2xl bg-amber-50 border border-amber-300 px-5 py-4 text-xs sm:text-sm text-amber-900 flex items-start gap-3">
            <span class="mt-0.5 w-2.5 h-2.5 rounded-full bg-[#0B1F3A] shrink-0"></span>
            <div>
                <p class="font-bold text-[#0B1F3A]">Mode Kotak Kosong Aktif Otomatis</p>
                <p class="mt-0.5">
                    Karena jumlah pasangan calon BEM terverifikasi kurang dari 2 (saat ini {{ $candidates->count() }} paslon),
                    opsi <strong>Kotak Kosong</strong> tersedia dan dapat Anda pilih sebagai surat suara sah.
                </p>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-700">
            <p class="font-bold mb-1">Terjadi Kesalahan:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Daftar Kartu Pasangan Calon BEM & Kotak Kosong (jika < 2) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($candidates as $candidate)
            @php
                $formattedNumber = str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT);
                $chairman = $candidate->chairman_name ?? $candidate->name;
                $viceChairman = $candidate->vice_chairman_name ?? '-';
            @endphp

            <div class="bg-white rounded-2xl border-2 border-slate-200 hover:border-[#C9A227] shadow-sm overflow-hidden flex flex-col justify-between transition">
                <div>
                    <!-- Nomor Urut & Foto -->
                    <div class="relative bg-[#0B1F3A] p-6 text-center">
                        <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-lg bg-[#C9A227] text-[#0B1F3A] font-extrabold text-xs shadow">
                            No. Urut {{ $formattedNumber }}
                        </span>

                        @if ($candidate->photo)
                            <img src="{{ asset('storage/' . $candidate->photo) }}"
                                 alt="Foto Paslon {{ $formattedNumber }}"
                                 class="w-28 h-28 rounded-2xl object-cover mx-auto border-2 border-[#C9A227] shadow-md mt-4">
                        @else
                            <div class="w-28 h-28 rounded-2xl bg-white/10 border-2 border-[#C9A227]/60 text-[#C9A227] flex items-center justify-center mx-auto mt-4 text-3xl font-extrabold">
                                {{ $formattedNumber }}
                            </div>
                        @endif
                    </div>

                    <!-- Identitas Paslon -->
                    <div class="p-6 space-y-3">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Calon Ketua BEM</p>
                            <p class="text-base font-bold text-[#0B1F3A]">{{ $chairman }}</p>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Calon Wakil Ketua BEM</p>
                            <p class="text-sm font-semibold text-slate-700">{{ $viceChairman }}</p>
                        </div>

                        <div class="pt-2">
                            <button type="button"
                                    onclick="openVisionModal('Paslon BEM No. {{ $formattedNumber }} — {{ addslashes($chairman) }}', {{ \Illuminate\Support\Js::from($candidate->vision) }}, {{ \Illuminate\Support\Js::from($candidate->mission) }})"
                                    class="w-full py-2 px-3 rounded-xl border border-slate-300 text-slate-700 hover:bg-slate-50 text-xs font-semibold transition cursor-pointer">
                                Baca Visi &amp; Misi Lengkap
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tombol Pilih Paslon -->
                <div class="px-6 pb-6">
                    <button type="button"
                            onclick="openConfirmVoteModal({{ \Illuminate\Support\Js::from($candidate->id) }}, '{{ $formattedNumber }}', {{ \Illuminate\Support\Js::from($chairman) }}, {{ \Illuminate\Support\Js::from($viceChairman) }}, false)"
                            class="w-full py-3 px-4 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-bold shadow-sm transition flex items-center justify-center gap-2 cursor-pointer">
                        <span>Pilih Paslon No. {{ $formattedNumber }}</span>
                        <span class="w-2 h-2 rounded-full bg-[#C9A227]"></span>
                    </button>
                </div>
            </div>
        @endforeach

        @if ($showBlankBallot)
            <div class="bg-white rounded-2xl border-2 border-dashed border-[#0B1F3A]/50 hover:border-[#C9A227] shadow-sm overflow-hidden flex flex-col justify-between transition">
                <div>
                    <div class="relative bg-[#0B1F3A] p-6 text-center">
                        <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-lg bg-[#C9A227] text-[#0B1F3A] font-extrabold text-xs shadow">
                            Otomatis (&lt; 2 Paslon)
                        </span>

                        <div class="w-28 h-28 rounded-2xl bg-white/10 border-2 border-dashed border-[#C9A227] text-[#C9A227] flex items-center justify-center mx-auto mt-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                    </div>

                    <div class="p-6 space-y-3">
                        <div>
                            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Opsi Surat Suara</p>
                            <p class="text-lg font-bold text-[#0B1F3A]">Kotak Kosong</p>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">
                            Ditampilkan otomatis karena jumlah pasangan calon BEM terverifikasi kurang dari 2. Memilih Kotak Kosong akan tercatat sebagai suara sah pada rekapitulasi.
                        </p>
                    </div>
                </div>

                <div class="px-6 pb-6">
                    <button type="button"
                            onclick="openConfirmVoteModal('blank', 'KK', 'Kotak Kosong', 'Tidak Ada Pasangan Calon', true)"
                            class="w-full py-3 px-4 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-bold shadow-sm transition flex items-center justify-center gap-2 cursor-pointer">
                        <span>Pilih Kotak Kosong</span>
                        <span class="w-2 h-2 rounded-full bg-[#C9A227]"></span>
                    </button>
                </div>
            </div>
        @endif
    </div>

    <div class="pt-2">
        <a href="{{ route('student.dashboard') }}" class="text-xs font-semibold text-slate-600 hover:text-[#0B1F3A] transition">
            &larr; Kembali ke Dashboard Mahasiswa
        </a>
    </div>

    <!-- Modal Visi & Misi -->
    <div id="visionModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 p-4">
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-xl border border-slate-200 overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h3 id="modalVisionTitle" class="text-sm font-bold text-white pr-4">Visi &amp; Misi Pasangan Calon</h3>
                <button type="button" onclick="closeVisionModal()" class="text-slate-300 hover:text-white p-1 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto text-xs sm:text-sm">
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#C9A227] mb-1">Visi</p>
                    <div id="modalVisionText" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 leading-relaxed whitespace-pre-line"></div>
                </div>
                <div>
                    <p class="text-xs font-bold uppercase tracking-wider text-[#C9A227] mb-1">Misi</p>
                    <div id="modalMissionText" class="p-3.5 rounded-xl bg-slate-50 border border-slate-200 text-slate-700 leading-relaxed whitespace-pre-line"></div>
                </div>
            </div>
            <div class="px-6 py-3.5 bg-slate-50 border-t border-slate-200 text-right">
                <button type="button" onclick="closeVisionModal()" class="px-5 py-2 rounded-xl bg-[#0B1F3A] text-white text-xs font-semibold hover:bg-[#132F56] transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Pilihan Sebelum Mengirim Suara -->
    <div id="confirmVoteModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/70 p-4">
        <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 border-b border-[#C9A227]/30">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#C9A227]">Konfirmasi Surat Suara</p>
                <h3 class="text-base font-bold text-white mt-0.5">Apakah Anda Yakin dengan Pilihan Ini?</h3>
            </div>

            <form id="bemVoteForm" method="POST" action="{{ route('student.voting.bem.store') }}" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="candidate_id" id="selectedCandidateId" value="">

                <div class="rounded-xl bg-slate-50 border border-slate-200 p-4 text-center space-y-1.5">
                    <span id="confirmCandidateNumber" class="inline-block px-3 py-1 rounded-lg bg-[#C9A227] text-[#0B1F3A] font-extrabold text-xs">
                        No. Urut 01
                    </span>
                    <p id="confirmChairmanName" class="text-base font-bold text-[#0B1F3A] pt-1"></p>
                    <p id="confirmViceRow" class="text-xs text-slate-500">
                        Wakil Ketua: <span id="confirmViceChairmanName" class="font-semibold text-slate-700"></span>
                    </p>
                </div>

                <div class="rounded-xl bg-amber-50 border border-amber-200 p-3.5 text-xs text-amber-800 leading-relaxed">
                    <strong>Perhatian:</strong> Setelah Anda menekan tombol <strong>Kirim Suara Sekarang</strong>, pilihan Anda bersifat final, terkunci, dan tidak dapat diubah atau dibatalkan.
                </div>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <button type="button"
                            onclick="closeConfirmVoteModal()"
                            class="px-4 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition cursor-pointer">
                        Batal, Periksa Lagi
                    </button>
                    <button type="submit"
                            id="submitVoteBtn"
                            class="px-5 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                        Kirim Suara Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openVisionModal(title, vision, mission) {
        const modal = document.getElementById('visionModal');
        document.getElementById('modalVisionTitle').textContent = title;
        document.getElementById('modalVisionText').textContent = vision || '-';
        document.getElementById('modalMissionText').textContent = mission || '-';
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeVisionModal() {
        const modal = document.getElementById('visionModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openConfirmVoteModal(candidateId, number, chairman, viceChairman, isBlank = false) {
        const modal = document.getElementById('confirmVoteModal');
        const viceRow = document.getElementById('confirmViceRow');

        document.getElementById('selectedCandidateId').value = candidateId;
        document.getElementById('confirmCandidateNumber').textContent = isBlank ? 'Kotak Kosong' : ('No. Urut ' + number);
        document.getElementById('confirmChairmanName').textContent = chairman;
        document.getElementById('confirmViceChairmanName').textContent = viceChairman;

        if (viceRow) {
            viceRow.classList.toggle('hidden', Boolean(isBlank));
        }

        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeConfirmVoteModal() {
        const modal = document.getElementById('confirmVoteModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('bemVoteForm')?.addEventListener('submit', function () {
        const btn = document.getElementById('submitVoteBtn');
        if (btn) {
            btn.disabled = true;
            btn.textContent = 'Menyimpan Suara...';
        }
    });
</script>
@endpush