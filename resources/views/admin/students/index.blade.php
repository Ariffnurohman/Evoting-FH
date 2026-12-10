@extends('layouts.app')

@section('title', 'Data Mahasiswa Pemilih')
@section('page_title', 'Manajemen Data Mahasiswa')
@section('page_subtitle', 'Kelola daftar pemilih tetap, NIM, status kemahasiswaan, dan hak akses akun mahasiswa.')

@section('content')
    @php
        $academicStatusLabel = function (?string $status): array {
            return match ($status) {
                'active' => ['label' => 'Aktif', 'class' => 'bg-emerald-100 text-emerald-800 border-emerald-200'],
                'leave' => ['label' => 'Cuti Akademik', 'class' => 'bg-amber-100 text-amber-800 border-amber-200'],
                'graduated' => ['label' => 'Lulus', 'class' => 'bg-blue-100 text-blue-800 border-blue-200'],
                default => ['label' => 'Nonaktif', 'class' => 'bg-red-100 text-red-700 border-red-200'],
            };
        };
    @endphp

    <!-- Kartu Statistik Pemilih -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Akun Mahasiswa</p>
            <p class="text-3xl font-bold text-[#0B1F3A] mt-2">{{ number_format($totalStudents) }}</p>
            <p class="text-xs text-slate-500 mt-1">Seluruh mahasiswa terdaftar di database</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Memenuhi Syarat Memilih</p>
            <p class="text-3xl font-bold text-emerald-700 mt-2">{{ number_format($eligibleStudents) }}</p>
            <p class="text-xs text-slate-500 mt-1">Akun aktif &amp; status kemahasiswaan aktif</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tidak Aktif / Terkunci</p>
            <p class="text-3xl font-bold text-amber-700 mt-2">{{ number_format($inactiveStudents) }}</p>
            <p class="text-xs text-slate-500 mt-1">Tidak dapat login atau memberikan suara</p>
        </div>
    </div>

    <!-- Bar Pencarian, Filter & Tombol Tambah -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <form method="GET" action="{{ route('admin.students.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari berdasarkan NIM atau Nama Mahasiswa..."
                    class="w-full sm:max-w-xs rounded-xl border border-slate-300 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                >

                <select
                    name="status"
                    class="rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm text-slate-700 focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                >
                    <option value="">Semua Status</option>
                    <option value="eligible" @selected($status === 'eligible')>Aktif &amp; Berhak Memilih</option>
                    <option value="inactive" @selected($status === 'inactive')>Nonaktif / Tidak Berhak Memilih</option>
                </select>

                <div class="flex items-center gap-2">
                    <button type="submit"
                            class="px-4 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-semibold transition cursor-pointer">
                        Filter Data
                    </button>

                    @if ($search !== '' || $status !== '')
                        <a href="{{ route('admin.students.index') }}"
                           class="px-3.5 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            <a href="{{ route('admin.students.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#C9A227] hover:bg-[#b5901f] text-[#0B1F3A] text-xs font-bold shadow-sm transition shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Mahasiswa</span>
            </a>
        </div>
    </div>

    <!-- Tabel Data Mahasiswa -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#0B1F3A] text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th class="py-3.5 px-5">NIM</th>
                        <th class="py-3.5 px-4">Nama Lengkap</th>
                        <th class="py-3.5 px-4">Program Studi</th>
                        <th class="py-3.5 px-4">Status Akademik</th>
                        <th class="py-3.5 px-4">Status Akun</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $item)
                        @php
                            $acad = $academicStatusLabel($item->student?->student_status);
                        @endphp
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-3.5 px-5 font-bold text-[#0B1F3A] whitespace-nowrap">
                                {{ $item->nim }}
                            </td>
                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-slate-800">{{ $item->name }}</p>
                                @if ($item->student?->phone)
                                    <p class="text-xs text-slate-400">{{ $item->student->phone }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-slate-600">
                                <p>{{ $item->student?->study_program ?? 'Ilmu Hukum' }}</p>
                                <p class="text-xs text-slate-400">{{ $item->student?->faculty ?? 'Fakultas Hukum' }}</p>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold border {{ $acad['class'] }}">
                                    {{ $acad['label'] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($item->is_active)
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Akun Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.students.edit', $item) }}"
                                       class="px-3 py-1.5 rounded-lg border border-[#0B1F3A] text-[#0B1F3A] hover:bg-[#0B1F3A] hover:text-white text-xs font-semibold transition">
                                        Edit
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.students.destroy', $item) }}"
                                          onsubmit="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa {{ addslashes($item->name) }} (NIM: {{ $item->nim }})?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-3 py-1.5 rounded-lg border border-red-200 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white text-xs font-semibold transition cursor-pointer">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 px-5 text-center text-xs text-slate-500">
                                Tidak ada data mahasiswa yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($students->hasPages())
            <div class="px-5 py-4 border-t border-slate-200 bg-slate-50">
                {{ $students->links() }}
            </div>
        @endif
    </div>
@endsection