@extends('layouts.app')

@section('title', 'Audit Log Sistem')
@section('page_title', 'Audit Log & Jejak Aktivitas Sistem')
@section('page_subtitle', 'Catatan riwayat aktivitas autentikasi, pengelolaan data, partisipasi pemilih, dan pengesahan hasil (Read-Only).')

@section('content')
    <!-- Filter & Pencarian -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
        <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2">
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari deskripsi, nama pengguna, atau NIM..."
                       class="w-full rounded-xl border border-slate-300 px-4 py-2 text-xs sm:text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
            </div>

            <div>
                <select name="activity"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs sm:text-sm bg-white focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    <option value="">Semua Kategori Aktivitas</option>
                    @foreach ($activityTypes as $type)
                        <option value="{{ $type }}" {{ $activity === $type ? 'selected' : '' }}>{{ $type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="flex-1 py-2 px-4 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-semibold transition cursor-pointer">
                    Filter
                </button>
                @if ($search !== '' || $activity !== '')
                    <a href="{{ route('admin.audit-logs.index') }}"
                       class="py-2 px-3.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Log Aktivitas (Read-Only) -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
            <h2 class="text-sm font-bold text-white">Riwayat Aktivitas Tercatat ({{ number_format($logs->total()) }} entri)</h2>
            <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-[#C9A227]/20 text-[#C9A227] border border-[#C9A227]/40">
                Immutable / Read-Only
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-slate-500 text-xs uppercase">
                        <th class="py-3.5 px-5">Waktu</th>
                        <th class="py-3.5 px-4">Pelaku</th>
                        <th class="py-3.5 px-4">Aktivitas</th>
                        <th class="py-3.5 px-5">Keterangan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($logs as $log)
                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3.5 px-5 text-xs text-slate-500 whitespace-nowrap">
                                {{ $log->created_at?->translatedFormat('d M Y, H:i:s') }} WIB
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($log->user)
                                    <p class="font-semibold text-[#0B1F3A]">{{ $log->user->name }}</p>
                                    <p class="text-[11px] text-slate-400 uppercase">{{ $log->user->role }} @if($log->user->nim) &bull; {{ $log->user->nim }} @endif</p>
                                @else
                                    <span class="text-xs text-slate-400">Sistem</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-lg text-[11px] font-mono font-semibold bg-slate-100 text-[#0B1F3A] border border-slate-200">
                                    {{ $log->activity }}
                                </span>
                            </td>
                            <td class="py-3.5 px-5 text-xs text-slate-700 leading-relaxed">
                                {{ $log->description }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-xs text-slate-500">
                                Tidak ada catatan aktivitas yang sesuai dengan filter pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $logs->links() }}
            </div>
        @endif
    </div>

    <div class="rounded-2xl bg-slate-50 border border-slate-200 p-4 text-xs text-slate-600">
        <strong>Jaminan Kerahasiaan Surat Suara:</strong> Log aktivitas pemungutan suara (`cast_vote_bem` dan `cast_vote_blm`) hanya mencatat penggunaan hak pilih oleh mahasiswa tanpa pernah menyimpan pilihan kandidat.
    </div>
@endsection