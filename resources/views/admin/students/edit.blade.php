@extends('layouts.app')

@section('title', 'Edit Mahasiswa')
@section('page_title', 'Edit Data Mahasiswa')
@section('page_subtitle', 'Perbarui profil akademik, status hak pilih, atau reset password akun mahasiswa.')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h2 class="text-sm font-bold text-white">Edit Data: {{ $student->name }} ({{ $student->nim }})</h2>
                <a href="{{ route('admin.students.index') }}" class="text-xs text-[#C9A227] hover:underline font-semibold">
                    &larr; Kembali ke Daftar
                </a>
            </div>

            <form method="POST" action="{{ route('admin.students.update', $student) }}" class="p-6 space-y-5">
                @csrf
                @method('PUT')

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
                        <input id="nim" type="text" name="nim" value="{{ old('nim', $student->nim) }}" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>

                    <!-- Nama Lengkap -->
                    <div>
                        <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input id="name" type="text" name="name" value="{{ old('name', $student->name) }}" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>

                    <!-- Program Studi -->
                    <div>
                        <label for="study_program"
                            class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Program Studi <span class="text-red-500">*</span>
                        </label>
                        <input id="study_program" type="text" name="study_program"
                            value="{{ old('study_program', $student->student?->study_program ?? 'Ilmu Hukum') }}" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>

                    <!-- Fakultas -->
                    <div>
                        <label for="faculty" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Fakultas <span class="text-red-500">*</span>
                        </label>
                        <input id="faculty" type="text" name="faculty"
                            value="{{ old('faculty', $student->student?->faculty ?? 'Fakultas Hukum') }}" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>

                    <!-- Email Wajib -->
                    <div>
                        <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Email Kampus <span class="text-red-500">*</span>
                        </label>
                        <input id="email" type="email" name="email" value="{{ old('email', $student->email) }}" required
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
                        <input id="phone" type="text" name="phone" value="{{ old('phone', $student->student?->phone) }}"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>

                    <!-- Status Kemahasiswaan -->
                    <div>
                        <label for="student_status"
                            class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Status Kemahasiswaan <span class="text-red-500">*</span>
                        </label>
                        @php
                            $currentAcademicStatus = old('student_status', $student->student?->student_status ?? 'active');
                        @endphp
                        <select id="student_status" name="student_status"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                            <option value="active" @selected($currentAcademicStatus === 'active')>Aktif</option>
                            <option value="leave" @selected($currentAcademicStatus === 'leave')>Cuti Akademik</option>
                            <option value="inactive" @selected($currentAcademicStatus === 'inactive')>Nonaktif</option>
                            <option value="graduated" @selected($currentAcademicStatus === 'graduated')>Lulus</option>
                        </select>
                    </div>

                    <!-- Status Akun Login -->
                    <div>
                        <label for="is_active"
                            class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Status Akses Login <span class="text-red-500">*</span>
                        </label>
                        @php
                            $currentActive = old('is_active', $student->is_active ? '1' : '0');
                        @endphp
                        <select id="is_active" name="is_active"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                            <option value="1" @selected($currentActive == '1')>Aktif (Diizinkan Login)</option>
                            <option value="0" @selected($currentActive == '0')>Nonaktif (Diblokir)</option>
                        </select>
                    </div>
                </div>

                @php
                    $currentVoterStage = old('voter_stage', $student->student->voter_stage ?? 'dps');
                @endphp

                <div>
                    <label for="voter_stage" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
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
                        Jika <strong>Status Kemahasiswaan</strong> diubah ke Cuti/Nonaktif/Lulus, sistem otomatis menetapkan
                        status menjadi <strong>Non-Pemilih</strong>.
                    </p>
                </div>

                <!-- Reset Password Opsional -->
                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-4">
                    <div>
                        <p class="text-xs font-bold text-[#0B1F3A]">Reset Password Mahasiswa (Opsional)</p>
                        <p class="text-[11px] text-slate-500">Kosongkan kedua kolom di bawah ini jika tidak ingin mengubah
                            password mahasiswa.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-xs font-semibold text-slate-700 mb-1">
                                Password Baru
                            </label>
                            <input id="password" type="password" name="password" placeholder="Minimal 8 karakter"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1">
                                Konfirmasi Password Baru
                            </label>
                            <input id="password_confirmation" type="password" name="password_confirmation"
                                placeholder="Ulangi password baru"
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                        </div>
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.students.index') }}"
                        class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
                        Batal
                    </a>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection