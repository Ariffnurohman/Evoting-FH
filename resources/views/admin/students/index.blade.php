@extends('layouts.app')

@section('title', 'Data Mahasiswa (DPS & DPT)')
@section('page_title', 'Manajemen Data Mahasiswa (DPS & DPT)')
@section('page_subtitle', 'Kelola akun pemilih, impor data massal CSV, verifikasi Daftar Pemilih Sementara (DPS), dan penetapan Daftar Pemilih Tetap (DPT).')

@section('content')
    @php
        $dptCount = $dptStudents ?? $eligibleStudents ?? 0;
        $dpsCount = $dpsStudents ?? 0;
    @endphp

    <!-- Ringkasan Statistik DPS & DPT -->
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total Mahasiswa</p>
            <p class="text-3xl font-bold text-[#0B1F3A] mt-2">{{ number_format($totalStudents) }}</p>
            <p class="text-xs text-slate-500 mt-1">Seluruh data terdaftar di sistem</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-emerald-200/80 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-emerald-700">Daftar Pemilih Tetap (DPT)</p>
            <p class="text-3xl font-bold text-emerald-700 mt-2">{{ number_format($dptCount) }}</p>
            <p class="text-xs text-slate-500 mt-1">Sah &amp; berhak mengakses bilik suara</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-amber-200/80 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-amber-700">Daftar Pemilih Sementara (DPS)</p>
            <p class="text-3xl font-bold text-amber-600 mt-2">{{ number_format($dpsCount) }}</p>
            <p class="text-xs text-slate-500 mt-1">Masa verifikasi sebelum disahkan ke DPT</p>
        </div>

        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Non-Pemilih / Nonaktif</p>
            <p class="text-3xl font-bold text-slate-700 mt-2">{{ number_format($inactiveStudents) }}</p>
            <p class="text-xs text-slate-500 mt-1">Cuti akademik, lulus, atau akun nonaktif</p>
        </div>
    </div>

    <!-- Toolbar Impor CSV, Penetapan Massal DPS -> DPT & Tambah Manual -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <!-- Form Impor CSV -->
        <form method="POST" action="{{ route('admin.students.import') }}" enctype="multipart/form-data"
              class="flex flex-col gap-1.5">
            @csrf
            <div class="flex flex-wrap items-center gap-2.5">
                <input type="file"
                       name="csv_file"
                       accept=".csv"
                       required
                       class="text-xs text-slate-600 file:mr-3 file:py-2 file:px-3.5 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-[#0B1F3A] hover:file:bg-slate-200 cursor-pointer">
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                    Impor CSV Mahasiswa
                </button>
            </div>
            <p class="text-[11px] text-slate-500">
                Filter otomatis: hanya menerima mahasiswa aktif angkatan 23–26 dengan email <strong>@student.unsika.ac.id</strong>.
            </p>
        </form>

        <!-- Tombol Aksi Penetapan DPT & Tambah Mahasiswa -->
        <div class="flex flex-wrap items-center gap-2.5">
            @if (Route::has('admin.students.finalize-dpt'))
                <form method="POST" action="{{ route('admin.students.finalize-dpt') }}"
                      onsubmit="return confirm('Tetapkan seluruh {{ number_format($dpsCount) }} mahasiswa aktif berstatus DPS menjadi Daftar Pemilih Tetap (DPT)?')">
                    @csrf
                    <button type="submit"
                            @disabled($dpsCount === 0)
                            class="px-4 py-2 rounded-xl text-xs font-bold shadow-sm transition {{ $dpsCount > 0 ? 'bg-emerald-600 hover:bg-emerald-700 text-white cursor-pointer' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}">
                        Tetapkan Semua DPS &rarr; DPT ({{ number_format($dpsCount) }})
                    </button>
                </form>
            @endif

            <a href="{{ route('admin.students.create') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#C9A227] hover:bg-[#b5901f] text-[#0B1F3A] text-xs font-bold shadow-sm transition">
                <span>+ Tambah Mahasiswa</span>
            </a>
        </div>
    </div>

    <!-- Filter & Pencarian -->
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm">
        <form method="GET" action="{{ route('admin.students.index') }}" class="grid grid-cols-1 sm:grid-cols-4 gap-3">
            <div class="sm:col-span-2">
                <input type="text"
                       name="search"
                       value="{{ $search }}"
                       placeholder="Cari berdasarkan NIM atau Nama Mahasiswa..."
                       class="w-full rounded-xl border border-slate-300 px-4 py-2 text-xs sm:text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
            </div>

            <div>
                <select name="status"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs sm:text-sm bg-white focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    <option value="">Semua Status Pemilih</option>
                    <option value="dpt" {{ in_array($status, ['dpt', 'eligible'], true) ? 'selected' : '' }}>DPT (Daftar Pemilih Tetap)</option>
                    <option value="dps" {{ $status === 'dps' ? 'selected' : '' }}>DPS (Daftar Pemilih Sementara)</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Non-Pemilih / Nonaktif</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                        class="flex-1 py-2 px-4 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-semibold transition cursor-pointer">
                    Cari / Filter
                </button>
                @if ($search !== '' || $status !== '')
                    <a href="{{ route('admin.students.index') }}"
                       class="py-2 px-3.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
                        Reset
                    </a>
                @endif
            </div>
        </form>
    </div>

    <!-- Tabel Data Mahasiswa -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
            <h2 class="text-sm font-bold text-white">Daftar Mahasiswa &amp; Status Hak Pilih ({{ number_format($students->total()) }} data)</h2>
            <span class="text-xs text-[#C9A227] font-semibold">Halaman {{ $students->currentPage() }} dari {{ $students->lastPage() }}</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead>
                    <tr class="border-b border-slate-200 bg-slate-50 text-slate-500 text-xs uppercase">
                        <th class="py-3.5 px-5">NIM</th>
                        <th class="py-3.5 px-4">Nama &amp; Email</th>
                        <th class="py-3.5 px-4">Program Studi</th>
                        <th class="py-3.5 px-4">Status Akademik</th>
                        <th class="py-3.5 px-4">Status Pemilih</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $student)
                        @php
                            $profile = $student->student;
                            $studentStatus = $profile?->student_status ?? 'inactive';
                            $voterStage = $profile?->voter_stage ?? ($studentStatus === 'active' ? 'dpt' : 'non_pemilih');
                            $isAcademicActive = $studentStatus === 'active' && $student->is_active;
                        @endphp

                        <tr class="hover:bg-slate-50/80">
                            <td class="py-3.5 px-5 font-mono font-bold text-[#0B1F3A] whitespace-nowrap">
                                {{ $student->nim }}
                            </td>

                            <td class="py-3.5 px-4">
                                <p class="font-semibold text-[#0B1F3A]">{{ $student->name }}</p>
                                <p class="text-xs text-slate-500">{{ $student->email }}</p>
                            </td>

                            <td class="py-3.5 px-4 text-xs text-slate-600">
                                <p class="font-medium text-slate-700">{{ $profile?->study_program ?? 'Ilmu Hukum' }}</p>
                                @if ($profile?->angkatan || $profile?->class_year)
                                    <p class="text-[11px] text-slate-400">Angkatan {{ $profile->angkatan ?? $profile->class_year }}</p>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($isAcademicActive)
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        Aktif Kuliah
                                    </span>
                                @elseif ($studentStatus === 'leave')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-700 border border-slate-200">
                                        Cuti Akademik
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-50 text-red-700 border border-red-200">
                                        Non-Aktif
                                    </span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if ($isAcademicActive && $voterStage === 'dpt')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800">
                                        DPT (Tetap)
                                    </span>
                                @elseif ($isAcademicActive && $voterStage === 'dps')
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800">
                                        DPS (Sementara)
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-700">
                                        Non-Pemilih
                                    </span>
                                @endif
                            </td>

                            <td class="py-3.5 px-5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    @if ($isAcademicActive && $voterStage === 'dps' && Route::has('admin.students.promote-dpt'))
                                        <form method="POST" action="{{ route('admin.students.promote-dpt', $student) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold transition cursor-pointer">
                                                Tetapkan DPT
                                            </button>
                                        </form>
                                    @endif

                                    <a href="{{ route('admin.students.edit', $student) }}"
                                       class="px-3 py-1.5 rounded-lg border border-[#0B1F3A] text-[#0B1F3A] hover:bg-[#0B1F3A] hover:text-white text-xs font-semibold transition">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.students.destroy', $student) }}"
                                          onsubmit="return confirm('Hapus data mahasiswa {{ addslashes($student->name) }} (NIM: {{ $student->nim }})?')">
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
                            <td colspan="6" class="py-10 text-center text-xs text-slate-500">
                                Tidak ada data mahasiswa yang ditemukan. Unggah file CSV atau tambahkan mahasiswa baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($students->hasPages())
            <div class="px-6 py-4 border-t border-slate-100">
                {{ $students->links() }}
            </div>
        @endif
    </div>
@endsection