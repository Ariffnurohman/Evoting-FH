@extends('layouts.app')

@section('title', 'Periode & Jadwal Pemilihan')
@section('page_title', 'Periode & Jadwal Pemilihan')
@section('page_subtitle', 'Kelola daftar periode pemilihan BEM & BLM, atur jadwal voting, ubah status, atau hapus periode yang sudah terdaftar.')

@section('content')
    <div class="space-y-6">
        <!-- Header Aksi -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-sm font-bold text-[#0B1F3A]">Daftar Periode Pemilihan Terdaftar</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Jadwal dan status di bawah ini akan otomatis ditampilkan pada Portal Publik serta mengontrol akses bilik suara.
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

        <!-- Notifikasi -->
        @if (session('status'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-medium text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-medium text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <!-- Daftar Kartu Periode Pemilihan -->
        @if ($elections->isEmpty())
            <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
                <p class="text-sm font-semibold text-slate-700">Belum Ada Periode Pemilihan</p>
                <p class="text-xs text-slate-500 mt-1">
                    Klik tombol <strong>Buat Periode Baru</strong> di kanan atas untuk menambahkan jadwal pemilihan BEM atau BLM.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 gap-5">
                @foreach ($elections as $election)
                    @php
                        $statusBadge = match ($election->status) {
                            'open' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                            'closed' => 'bg-slate-200 text-slate-700 border-slate-300',
                            default => 'bg-amber-100 text-amber-800 border-amber-200',
                        };
                        $statusLabel = match ($election->status) {
                            'open' => 'OPEN (Berlangsung / Terjadwal)',
                            'closed' => 'CLOSED (Ditutup)',
                            default => 'DRAFT (Persiapan)',
                        };
                    @endphp

                    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                        <!-- Header Card -->
                        <div class="bg-[#0B1F3A] px-6 py-4 flex flex-wrap items-center justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="px-2.5 py-1 rounded-lg bg-[#C9A227] text-[#0B1F3A] text-xs font-extrabold uppercase">
                                    {{ strtoupper($election->type) }}
                                </span>
                                <h3 class="text-sm font-bold text-white">{{ $election->name }}</h3>
                                <span class="text-xs text-slate-300">({{ $election->academic_year }})</span>
                            </div>

                            <span class="px-3 py-1 rounded-full text-[11px] font-semibold border {{ $statusBadge }}">
                                {{ $statusLabel }}
                            </span>
                        </div>

                        <!-- Isi Card -->
                        <div class="p-6 space-y-4">
                            @if ($election->description)
                                <p class="text-xs text-slate-600 leading-relaxed">{{ $election->description }}</p>
                            @endif

                            <!-- Ringkasan Statistik & Jadwal -->
                            <div class="grid grid-cols-2 md:grid-cols-5 gap-3 text-xs">
                                <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Waktu Mulai</p>
                                    <p class="font-semibold text-[#0B1F3A] mt-0.5">
                                        {{ $election->starts_at ? $election->starts_at->format('d M Y, H:i') . ' WIB' : 'Belum diatur' }}
                                    </p>
                                </div>

                                <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Batas Akhir</p>
                                    <p class="font-semibold text-[#0B1F3A] mt-0.5">
                                        {{ $election->ends_at ? $election->ends_at->format('d M Y, H:i') . ' WIB' : 'Belum diatur' }}
                                    </p>
                                </div>

                                <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Kandidat</p>
                                    <p class="font-bold text-[#0B1F3A] mt-0.5">{{ $election->candidates_count ?? 0 }} Paslon</p>
                                </div>

                                <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Partisipasi</p>
                                    <p class="font-bold text-[#0B1F3A] mt-0.5">{{ $election->voter_participations_count ?? 0 }} Pemilih</p>
                                </div>

                                <div class="rounded-xl bg-slate-50 border border-slate-200/80 p-3">
                                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Suara Masuk</p>
                                    <p class="font-bold text-[#0B1F3A] mt-0.5">{{ $election->ballots_count ?? 0 }} Suara</p>
                                </div>
                            </div>

                            <!-- Ubah Status Cepat & Aksi -->
                            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3">
                                <form method="POST" action="{{ route('admin.elections.status', $election) }}" class="flex flex-wrap items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <label class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Status:</label>
                                    <select name="status"
                                            class="rounded-xl border border-slate-300 px-3 py-1.5 text-xs bg-white focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                                        <option value="draft" {{ $election->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                        <option value="open" {{ $election->status === 'open' ? 'selected' : '' }}>Open</option>
                                        <option value="closed" {{ $election->status === 'closed' ? 'selected' : '' }}>Closed</option>
                                    </select>
                                    <button type="submit"
                                            class="px-3.5 py-1.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-semibold transition cursor-pointer">
                                        Update Status
                                    </button>
                                </form>

                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.elections.edit', $election) }}"
                                       class="px-3.5 py-2 rounded-xl border border-[#0B1F3A] text-[#0B1F3A] hover:bg-[#0B1F3A] hover:text-white text-xs font-semibold transition">
                                        Edit Jadwal
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.elections.destroy', $election) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus periode {{ addslashes($election->name) }} beserta jadwal, kandidat, dan seluruh data terkait?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3.5 py-2 rounded-xl border border-red-200 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white text-xs font-semibold transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection