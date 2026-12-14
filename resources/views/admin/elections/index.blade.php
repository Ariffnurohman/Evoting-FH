@extends('layouts.app')

@section('title', 'Periode & Jadwal Pemilihan')
@section('page_title', 'Periode & Jadwal Pemilihan')
@section('page_subtitle', 'Kelola periode pemilihan BEM dan BLM, atur jadwal voting, serta buka atau tutup bilik suara.')

@section('content')
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-bold text-[#0B1F3A]">Pengaturan Tahapan Pemilihan Raya</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Panitia dapat mengelola kandidat saat status <strong>Draft</strong>. Mahasiswa dapat memilih saat status <strong>Open</strong>. Hasil dapat disahkan saat status <strong>Closed</strong>.
            </p>
        </div>

        <a href="{{ route('admin.elections.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#C9A227] hover:bg-[#b5901f] text-[#0B1F3A] text-xs font-bold shadow-sm transition shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Buat Periode Baru</span>
        </a>
    </div>

    @if ($elections->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
            <p class="text-sm font-semibold text-slate-700">Belum Ada Periode Pemilihan</p>
            <p class="text-xs text-slate-500 mt-1">Klik tombol <strong>Buat Periode Baru</strong> untuk menambahkan jadwal pemilihan BEM atau BLM.</p>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach ($elections as $election)
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between gap-3">
                            <span class="px-3 py-1 rounded-lg bg-[#C9A227] text-[#0B1F3A] font-extrabold text-xs uppercase">
                                Pemilihan {{ $election->type }}
                            </span>

                            @if ($election->status === 'open')
                                <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                    OPEN (Sedang Berlangsung)
                                </span>
                            @elseif ($election->status === 'closed')
                                <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-red-500/20 text-red-200 border border-red-400/30">
                                    CLOSED (Ditutup)
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-[11px] font-semibold bg-amber-500/20 text-amber-200 border border-amber-400/30">
                                    DRAFT (Tahap Persiapan)
                                </span>
                            @endif
                        </div>

                        <div class="p-6 space-y-4">
                            <div>
                                <p class="text-xs font-semibold text-slate-400">Tahun Akademik {{ $election->academic_year }}</p>
                                <h3 class="text-lg font-bold text-[#0B1F3A] mt-0.5">{{ $election->name }}</h3>
                                @if ($election->description)
                                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">{{ $election->description }}</p>
                                @endif
                            </div>

                            <div class="grid grid-cols-2 gap-3 text-xs bg-slate-50 rounded-xl p-3.5 border border-slate-200/80">
                                <div>
                                    <p class="text-slate-400 font-medium">Waktu Mulai Voting</p>
                                    <p class="font-semibold text-slate-700 mt-0.5">
                                        {{ $election->starts_at ? $election->starts_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Fleksibel saat Open' }}
                                    </p>
                                </div>
                                <div>
                                    <p class="text-slate-400 font-medium">Batas Akhir Voting</p>
                                    <p class="font-semibold text-slate-700 mt-0.5">
                                        {{ $election->ends_at ? $election->ends_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Hingga ditutup Admin' }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-4 text-xs text-slate-600 pt-1">
                                <span>Kandidat: <strong class="text-[#0B1F3A]">{{ $election->candidates_count }}</strong></span>
                                <span>&bull;</span>
                                <span>Suara Masuk: <strong class="text-[#0B1F3A]">{{ $election->ballots_count }}</strong></span>
                                <span>&bull;</span>
                                <span>
                                    Publikasi:
                                    @if ($election->results_published_at)
                                        <strong class="text-emerald-700">Resmi Dipublikasikan</strong>
                                    @else
                                        <strong class="text-slate-500">Belum Dipublikasikan</strong>
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Kontrol Cepat Status & Edit -->
                    <div class="px-6 py-4 bg-slate-50 border-t border-slate-200/80 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            @if ($election->status === 'draft')
                                <form method="POST" action="{{ route('admin.elections.status', $election) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="open">
                                    <button type="submit"
                                            onclick="return confirm('Buka bilik suara untuk {{ addslashes($election->name) }} sekarang? Data kandidat akan otomatis dikunci.')"
                                            class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                                        Buka Voting (Open)
                                    </button>
                                </form>
                            @elseif ($election->status === 'open')
                                <form method="POST" action="{{ route('admin.elections.status', $election) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="closed">
                                    <button type="submit"
                                            onclick="return confirm('Tutup pemungutan suara {{ addslashes($election->name) }} sekarang? Mahasiswa tidak akan bisa mengirim suara lagi.')"
                                            class="px-3.5 py-2 rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                                        Tutup Voting (Closed)
                                    </button>
                                </form>
                            @elseif ($election->status === 'closed' && ! $election->results_published_at)
                                <a href="{{ route('admin.results.index') }}"
                                   class="px-3.5 py-2 rounded-xl bg-[#C9A227] hover:bg-[#b5901f] text-[#0B1F3A] text-xs font-bold shadow-sm transition">
                                    Lanjut ke Pengesahan Hasil &rarr;
                                </a>
                            @endif
                        </div>

                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.elections.edit', $election) }}"
                               class="px-3.5 py-2 rounded-xl border border-[#0B1F3A] text-[#0B1F3A] hover:bg-[#0B1F3A] hover:text-white text-xs font-semibold transition">
                                Edit Jadwal
                            </a>

                            @if ($election->status === 'draft' && $election->ballots_count === 0)
                                <form method="POST" action="{{ route('admin.elections.destroy', $election) }}"
                                      onsubmit="return confirm('Hapus periode draft {{ addslashes($election->name) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3.5 py-2 rounded-xl border border-red-200 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white text-xs font-semibold transition cursor-pointer">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection