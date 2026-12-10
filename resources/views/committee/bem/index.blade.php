@extends('layouts.app')

@section('title', 'Kelola Kandidat BEM')
@section('page_title', 'Pengelolaan Kandidat BEM')
@section('page_subtitle', 'Input data pasangan calon Ketua & Wakil Ketua BEM, unggah foto, dan lakukan verifikasi berkas.')

@section('content')
    <!-- Banner Status Periode & Penguncian -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            @if ($bemElection)
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0B1F3A]">{{ $bemElection->name }} ({{ $bemElection->academic_year }})</span>
                    @if ($isLocked)
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-700 border border-red-200">
                            Data Dikunci (Status: {{ strtoupper($bemElection->status) }})
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            Dapat Dikelola (Status: {{ strtoupper($bemElection->status) }})
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500">
                    @if ($isLocked)
                        Pemilihan sedang berlangsung atau telah ditutup. Perubahan dan penghapusan pasangan calon dinonaktifkan demi integritas pemilihan.
                    @else
                        Pastikan seluruh pasangan calon telah diverifikasi sebelum Admin membuka jadwal voting.
                    @endif
                </p>
            @else
                <p class="text-sm font-bold text-amber-800">Periode Pemilihan BEM Belum Tersedia</p>
                <p class="text-xs text-slate-600 mt-0.5">
                    Silakan hubungi Administrator untuk membuat periode pemilihan BEM terlebih dahulu sebelum menambahkan kandidat.
                </p>
            @endif
        </div>

        @if ($bemElection && ! $isLocked)
            <a href="{{ route('committee.bem.candidates.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#C9A227] hover:bg-[#b5901f] text-[#0B1F3A] text-xs font-bold shadow-sm transition shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Paslon BEM</span>
            </a>
        @endif
    </div>

    <!-- Daftar Card Pasangan Calon BEM -->
    @if ($candidates->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
            <p class="text-sm font-semibold text-slate-700">Belum Ada Pasangan Calon BEM</p>
            <p class="text-xs text-slate-500 mt-1">
                Klik tombol <strong>Tambah Paslon BEM</strong> di kanan atas untuk mendaftarkan pasangan calon Ketua dan Wakil Ketua BEM.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach ($candidates as $candidate)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
                    <div>
                        <!-- Header Card -->
                        <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between gap-3">
                            <span class="px-3 py-1 rounded-lg bg-[#C9A227] text-[#0B1F3A] font-extrabold text-xs">
                                Nomor Urut {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            @if ($candidate->status === 'verified')
                                <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                    Terverifikasi (Tampil di Voting)
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-amber-500/20 text-amber-200 border border-amber-400/30">
                                    Menunggu Verifikasi
                                </span>
                            @endif
                        </div>

                        <!-- Profil Ketua & Wakil -->
                        <div class="p-6 flex flex-col sm:flex-row items-start gap-5">
                            <div class="shrink-0 mx-auto sm:mx-0">
                                @if ($candidate->photo)
                                    <img src="{{ asset('storage/' . $candidate->photo) }}"
                                         alt="Foto Paslon {{ $candidate->candidate_number }}"
                                         class="w-24 h-24 rounded-2xl object-cover border-2 border-[#C9A227] shadow-sm">
                                @else
                                    <div class="w-24 h-24 rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center text-xs font-semibold">
                                        <span>Tanpa</span>
                                        <span>Foto</span>
                                    </div>
                                @endif
                            </div>

                            <div class="space-y-2.5 flex-1 min-w-0">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Calon Ketua BEM</p>
                                    <p class="text-base font-bold text-[#0B1F3A]">{{ $candidate->chairman_name }}</p>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Calon Wakil Ketua BEM</p>
                                    <p class="text-sm font-semibold text-slate-700">{{ $candidate->vice_chairman_name }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Ringkasan Visi & Misi -->
                        <div class="px-6 pb-5 space-y-3 text-xs">
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                                <p class="font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px] mb-1">Visi</p>
                                <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $candidate->vision }}</p>
                            </div>
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                                <p class="font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px] mb-1">Misi</p>
                                <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $candidate->mission }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Aksi Panitia -->
                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-2">
                        @if ($isLocked)
                            <span class="text-xs text-slate-500 font-medium">Aksi pengelolaan dikunci selama pemilihan berlangsung/ditutup.</span>
                        @else
                            <form method="POST" action="{{ route('committee.bem.candidates.verify', $candidate) }}">
                                @csrf
                                @method('PATCH')
                                @if ($candidate->status === 'verified')
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100 text-xs font-semibold transition cursor-pointer">
                                        Batalkan Verifikasi
                                    </button>
                                @else
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                                        Verifikasi Paslon
                                    </button>
                                @endif
                            </form>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('committee.bem.candidates.edit', $candidate) }}"
                                   class="px-3.5 py-2 rounded-xl border border-[#0B1F3A] text-[#0B1F3A] hover:bg-[#0B1F3A] hover:text-white text-xs font-semibold transition">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('committee.bem.candidates.destroy', $candidate) }}"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus Paslon BEM No. {{ $candidate->candidate_number }} ({{ addslashes($candidate->name) }})?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl border border-red-200 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white text-xs font-semibold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection

@section('title', 'Kelola Kandidat BEM')
@section('page_title', 'Pengelolaan Kandidat BEM')
@section('page_subtitle', 'Input data pasangan calon Ketua & Wakil Ketua BEM, unggah foto, dan lakukan verifikasi berkas.')

@section('content')
    <!-- Banner Status Periode & Penguncian -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            @if ($bemElection)
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="text-xs font-bold uppercase tracking-wider text-[#0B1F3A]">{{ $bemElection->name }} ({{ $bemElection->academic_year }})</span>
                    @if ($isLocked)
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-700 border border-red-200">
                            Data Dikunci (Status: {{ strtoupper($bemElection->status) }})
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                            Dapat Dikelola (Status: {{ strtoupper($bemElection->status) }})
                        </span>
                    @endif
                </div>
                <p class="text-xs text-slate-500">
                    @if ($isLocked)
                        Pemilihan sedang berlangsung atau telah ditutup. Perubahan dan penghapusan pasangan calon dinonaktifkan demi integritas pemilihan.
                    @else
                        Pastikan seluruh pasangan calon telah diverifikasi sebelum Admin membuka jadwal voting.
                    @endif
                </p>
            @else
                <p class="text-sm font-bold text-amber-800">Periode Pemilihan BEM Belum Tersedia</p>
                <p class="text-xs text-slate-600 mt-0.5">
                    Silakan hubungi Administrator untuk membuat periode pemilihan BEM terlebih dahulu sebelum menambahkan kandidat.
                </p>
            @endif
        </div>

        @if ($bemElection && ! $isLocked)
            <a href="{{ route('committee.bem.candidates.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#C9A227] hover:bg-[#b5901f] text-[#0B1F3A] text-xs font-bold shadow-sm transition shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Paslon BEM</span>
            </a>
        @endif
    </div>

    <!-- Daftar Card Pasangan Calon BEM -->
    @if ($candidates->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
            <p class="text-sm font-semibold text-slate-700">Belum Ada Pasangan Calon BEM</p>
            <p class="text-xs text-slate-500 mt-1">
                Klik tombol <strong>Tambah Paslon BEM</strong> di kanan atas untuk mendaftarkan pasangan calon Ketua dan Wakil Ketua BEM.
            </p>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach ($candidates as $candidate)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
                    <div>
                        <!-- Header Card -->
                        <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between gap-3">
                            <span class="px-3 py-1 rounded-lg bg-[#C9A227] text-[#0B1F3A] font-extrabold text-xs">
                                Nomor Urut {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}
                            </span>

                            @if ($candidate->status === 'verified')
                                <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                    Terverifikasi (Tampil di Voting)
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-amber-500/20 text-amber-200 border border-amber-400/30">
                                    Menunggu Verifikasi
                                </span>
                            @endif
                        </div>

                        <!-- Profil Ketua & Wakil -->
                        <div class="p-6 flex flex-col sm:flex-row items-start gap-5">
                            <div class="shrink-0 mx-auto sm:mx-0">
                                @if ($candidate->photo)
                                    <img src="{{ asset('storage/' . $candidate->photo) }}"
                                         alt="Foto Paslon {{ $candidate->candidate_number }}"
                                         class="w-24 h-24 rounded-2xl object-cover border-2 border-[#C9A227] shadow-sm">
                                @else
                                    <div class="w-24 h-24 rounded-2xl bg-slate-100 border-2 border-dashed border-slate-300 text-slate-400 flex flex-col items-center justify-center text-xs font-semibold">
                                        <span>Tanpa</span>
                                        <span>Foto</span>
                                    </div>
                                @endif
                            </div>

                            <div class="space-y-2.5 flex-1 min-w-0">
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Calon Ketua BEM</p>
                                    <p class="text-base font-bold text-[#0B1F3A]">{{ $candidate->chairman_name }}</p>
                                </div>
                                <div>
                                    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Calon Wakil Ketua BEM</p>
                                    <p class="text-sm font-semibold text-slate-700">{{ $candidate->vice_chairman_name }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Ringkasan Visi & Misi -->
                        <div class="px-6 pb-5 space-y-3 text-xs">
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                                <p class="font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px] mb-1">Visi</p>
                                <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $candidate->vision }}</p>
                            </div>
                            <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/80">
                                <p class="font-bold text-[#0B1F3A] uppercase tracking-wider text-[11px] mb-1">Misi</p>
                                <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ $candidate->mission }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Aksi Panitia -->
                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-2">
                        @if ($isLocked)
                            <span class="text-xs text-slate-500 font-medium">Aksi pengelolaan dikunci selama pemilihan berlangsung/ditutup.</span>
                        @else
                            <form method="POST" action="{{ route('committee.bem.candidates.verify', $candidate) }}">
                                @csrf
                                @method('PATCH')
                                @if ($candidate->status === 'verified')
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100 text-xs font-semibold transition cursor-pointer">
                                        Batalkan Verifikasi
                                    </button>
                                @else
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                                        Verifikasi Paslon
                                    </button>
                                @endif
                            </form>

                            <div class="flex items-center gap-2">
                                <a href="{{ route('committee.bem.candidates.edit', $candidate) }}"
                                   class="px-3.5 py-2 rounded-xl border border-[#0B1F3A] text-[#0B1F3A] hover:bg-[#0B1F3A] hover:text-white text-xs font-semibold transition">
                                    Edit
                                </a>

                                <form method="POST"
                                      action="{{ route('committee.bem.candidates.destroy', $candidate) }}"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus Paslon BEM No. {{ $candidate->candidate_number }} ({{ addslashes($candidate->name) }})?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl border border-red-200 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white text-xs font-semibold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection