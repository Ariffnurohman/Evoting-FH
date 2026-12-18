@extends('layouts.app')

@section('title', 'Pleno & Pengesahan Hasil')
@section('page_title', 'Rekapitulasi Pleno: ' . $election->name)
@section('page_subtitle', 'Rincian jumlah suara dan persentase khusus Admin KPUM & BAWASRA FH UNSIKA.')

@section('content')
    <div class="space-y-6">
        @if (session('status'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs font-semibold text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-semibold text-red-700">
                {{ session('error') }}
            </div>
        @endif

        <!-- Panel Status & Aksi Pengesahan -->
        <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold uppercase {{ $election->status === 'closed' ? 'bg-zinc-200 text-zinc-800' : 'bg-emerald-100 text-emerald-800' }}">
                        Status Pemilihan: {{ $election->status }}
                    </span>

                    @if ($election->results_published_at)
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#6B111C] text-white">
                            Disahkan Pleno
                        </span>
                    @else
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                            Belum Disahkan
                        </span>
                    @endif
                </div>

                <p class="text-xs text-zinc-500">
                    @if ($election->results_published_at)
                        Disahkan pada <strong>{{ $election->results_published_at->translatedFormat('d M Y, H:i') }} WIB</strong>. Portal publik hanya menampilkan <strong>persentase</strong>.
                    @else
                        Angka suara di bawah ini hanya terlihat di dashboard Admin. Klik <strong>Sahkan Hasil Pleno</strong> setelah berita acara disepakati.
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                @if ($election->status === 'closed' && ! $election->results_published_at)
                    <form method="POST" action="{{ route('admin.elections.publish-pleno', $election) }}"
                          onsubmit="return confirm('Sahkan hasil pleno {{ addslashes($election->name) }}? Persentase akan tampil di portal publik kpum-fhunsika.my.id.')">
                        @csrf
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl bg-[#6B111C] hover:bg-[#841624] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                            Sahkan Hasil Pleno
                        </button>
                    </form>
                @elseif ($election->results_published_at)
                    <form method="POST" action="{{ route('admin.elections.unpublish-pleno', $election) }}"
                          onsubmit="return confirm('Tarik kembali publikasi hasil pleno {{ addslashes($election->name) }}?')">
                        @csrf
                        <button type="submit"
                                class="px-4 py-2.5 rounded-xl border border-zinc-300 text-zinc-700 hover:bg-zinc-50 text-xs font-semibold transition cursor-pointer">
                            Tarik Publikasi
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <!-- Ringkasan Angka (Khusus Admin) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-2xl border border-zinc-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-zinc-500">Total DPT Aktif</p>
                <p class="mt-1 text-2xl font-bold text-[#141418]">{{ number_format((int) ($activeVotersCount ?? 0)) }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-zinc-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-zinc-500">Total Suara Masuk</p>
                <p class="mt-1 text-2xl font-bold text-[#6B111C]">{{ number_format((int) ($recap['totalBallots'] ?? 0)) }}</p>
            </div>
            <div class="bg-white rounded-2xl border border-zinc-200 p-5 shadow-sm">
                <p class="text-xs font-semibold text-zinc-500">Tingkat Partisipasi</p>
                <p class="mt-1 text-2xl font-bold text-[#141418]">{{ $recap['participationRate'] ?? 0 }}%</p>
            </div>
        </div>

        <!-- Tabel Rincian Suara & Persentase -->
        <div class="bg-white rounded-2xl border border-zinc-200 shadow-sm overflow-hidden">
            <div class="bg-[#141418] px-6 py-4 border-b border-[#6B111C]">
                <h2 class="text-sm font-bold text-white">Rincian Perolehan Suara &amp; Persentase</h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-zinc-50 text-xs uppercase tracking-wider text-zinc-500 border-b border-zinc-200">
                        <tr>
                            <th class="px-6 py-3">No. Urut</th>
                            <th class="px-6 py-3">Nama Calon / Paslon</th>
                            <th class="px-6 py-3 text-right">Jumlah Suara</th>
                            <th class="px-6 py-3 text-right">Persentase</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @forelse ($recap['candidates'] ?? [] as $c)
                            @php
                                $num = str_pad((string) $c->candidate_number, 2, '0', STR_PAD_LEFT);
                                $name = $c->chairman_name ?? $c->name;
                                $pairName = $c->vice_chairman_name ? $name . ' & ' . $c->vice_chairman_name : $name;
                                $win = ((int) ($recap['totalBallots'] ?? 0)) > 0 && (($recap['leadingCandidateId'] ?? null) === $c->id);
                            @endphp
                            <tr class="{{ $win ? 'bg-rose-50/60' : '' }}">
                                <td class="px-6 py-4 font-bold text-[#6B111C]">No. {{ $num }}</td>
                                <td class="px-6 py-4 font-semibold text-[#141418]">
                                    {{ $pairName }}
                                    @if ($win)
                                        <span class="ml-2 px-2 py-0.5 rounded-full text-[11px] font-bold bg-[#6B111C] text-white">Terbanyak</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-[#141418]">
                                    {{ number_format((int) ($c->votes_count ?? 0)) }}
                                </td>
                                <td class="px-6 py-4 text-right font-bold text-[#6B111C]">
                                    {{ (float) ($c->vote_percentage ?? 0) }}%
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-8 text-center text-xs text-zinc-500">
                                    Belum ada data kandidat untuk pemilihan ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection