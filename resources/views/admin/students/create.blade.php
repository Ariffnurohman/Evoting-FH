@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')
@section('page_title', 'Tambah Data Mahasiswa')
@section('page_subtitle', 'Daftarkan akun pemilih mahasiswa baru beserta profil akademiknya.')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h2 class="text-sm font-bold text-white">Formulir Registrasi Pemilih Mahasiswa</h2>
                <a href="{{ route('admin.students.index') }}" class="text-xs text-[#C9A227] hover:underline font-semibold">
                    &larr; Kembali ke Daftar
                </a>
            </div>

            <form method="POST" action="{{ route('admin.students.store') }}" class="p-6 space-y-5">
                @csrf

                @if ($errors->any())
                    <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-700">
                        <p class="font-bold mb-1">Periksa kembali isian formulir:</p>
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- NIM -->
                    <div>
                        <label for="nim" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            NIM <span class="text-red-500">*</span>
                        </label>
                        <input id="nim" type="text" name="nim" value="{{ old('nim') }}" required
                            placeholder="Contoh: 230002"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" required
                            placeholder="Nama lengkap sesuai KTM"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>

                    <!-- Program Studi -->
                    <div>
                        <label for="study_program"
                            class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Program Studi <span class="text-red-500">*</span>
                        </label>
                        <input id="study_program" type="text" name="study_program"
                            value="{{ old('study_program', 'Ilmu Hukum') }}" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>

                    <!-- Fakultas -->
                    <div>
                        <label for="faculty" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Fakultas <span class="text-red-500">*</span>
                        </label>
                        <input id="faculty" type="text" name="faculty" value="{{ old('faculty', 'Fakultas Hukum') }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>

                    <!-- Email Wajib -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Email Kampus <span class="text-red-500">*</span>
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                            placeholder="2310631170001@student.unsika.ac.id"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                        <p class="text-[11px] text-slate-500 mt-1">
                            Wajib menggunakan email resmi <strong>@student.unsika.ac.id</strong>.
                        </p>
                    </div>

                    <!-- Nomor Telepon Opsional -->
                    <div>
                        <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Nomor WhatsApp / HP <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone') }}" placeholder="0812xxxxxxxx"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>

                    <!-- Status Kemahasiswaan -->
                    <div>
                        <label for="student_status"
                            class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Status Kemahasiswaan <span class="text-red-500">*</span>
                        </label>
                        <select id="student_status" name="student_status"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                            <option value="active" @selected(old('student_status', 'active') === 'active')>Aktif</option>
                            <option value="leave" @selected(old('student_status') === 'leave')>Cuti Akademik</option>
                            <option value="inactive" @selected(old('student_status') === 'inactive')>Nonaktif</option>
                            <option value="graduated" @selected(old('student_status') === 'graduated')>Lulus</option>
                        </select>
                    </div>

                    @php
                        $currentVoterStage = old('voter_stage', $student->student->voter_stage ?? 'dps');
                    @endphp

                    <div>
                        <label for="voter_stage"
                            class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Tahap Pemilih (DPS / DPT) <span class="text-red-500">*</span>
                        </label>
                        <select id="voter_stage" name="voter_stage"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm bg-white focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                            <option value="dps" {{ $currentVoterStage === 'dps' ? 'selected' : '' }}>
                                DPS (Daftar Pemilih Sementara — Wajib Registrasi Ulang OTP)
                            </option>
                            <option value="dpt" {{ $currentVoterStage === 'dpt' ? 'selected' : '' }}>
                                DPT (Daftar Pemilih Tetap — Sah Memilih)
                            </option>
                            <option value="non_pemilih" {{ $currentVoterStage === 'non_pemilih' ? 'selected' : '' }}>
                                Non-Pemilih (Tidak Berhak Memilih)
                            </option>
                        </select>
                        <p class="text-[11px] text-slate-500 mt-1">
                            Jika <strong>Status Kemahasiswaan</strong> diubah ke Cuti/Nonaktif/Lulus, sistem otomatis
                            menetapkan status menjadi <strong>Non-Pemilih</strong>.
                        </p>
                    </div>

                    <!-- Status Akun Login -->
                    <div>
                        <label for="is_active"
                            class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Status Akses Login <span class="text-red-500">*</span>
                        </label>
                        <select id="is_active" name="is_active"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                            <option value="1" @selected(old('is_active', '1') == '1')>Aktif (Diizinkan Login)</option>
                            <option value="0" @selected(old('is_active') == '0')>Nonaktif (Diblokir)</option>
                        </select>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password"
                            class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Password Awal <span class="text-red-500">*</span>
                        </label>
                        <input id="password" type="password" name="password" required placeholder="Minimal 8 karakter"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>

                    <!-- Konfirmasi Password -->
                    <div>
                        <label for="password_confirmation"
                            class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Konfirmasi Password <span class="text-red-500">*</span>
                        </label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            placeholder="Ulangi password awal"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.students.index') }}"
                        class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                        Simpan Data Mahasiswa
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection