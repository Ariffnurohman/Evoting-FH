@extends('layouts.app')

@section('title', 'Edit Paslon BEM')
@section('page_title', 'Edit Pasangan Calon BEM')
@section('page_subtitle', 'Perbarui data pasangan calon Ketua & Wakil Ketua BEM sebelum pemilihan dibuka.')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h2 class="text-sm font-bold text-white">Edit Paslon BEM No. Urut {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}</h2>
                <a href="{{ route('committee.bem.candidates.index') }}" class="text-xs text-[#C9A227] hover:underline font-semibold">
                    &larr; Kembali ke Daftar
                </a>
            </div>

            <form method="POST" action="{{ route('committee.bem.candidates.update', $candidate) }}" enctype="multipart/form-data" class="p-6 space-y-5">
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

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 items-start">
                    <!-- Nomor Urut -->
                    <div>
                        <label for="candidate_number" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Nomor Urut <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="candidate_number"
                            type="number"
                            min="1"
                            max="99"
                            name="candidate_number"
                            value="{{ old('candidate_number', $candidate->candidate_number) }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                        >
                    </div>

                    <!-- Ganti Foto Paslon -->
                    <div class="sm:col-span-2">
                        <label for="photo" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Ganti Foto Pasangan Calon <span class="text-slate-400 font-normal">(Opsional, Maks 2MB)</span>
                        </label>
                        <input
                            id="photo"
                            type="file"
                            name="photo"
                            accept="image/jpeg,image/png,image/webp"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0B1F3A] file:text-white hover:file:bg-[#132F56]"
                        >
                        @if ($candidate->photo)
                            <div class="mt-2.5 flex items-center gap-3">
                                <img src="{{ asset('storage/' . $candidate->photo) }}" alt="Foto Saat Ini" class="w-12 h-12 rounded-xl object-cover border border-slate-300">
                                <span class="text-[11px] text-slate-500">Foto saat ini tersimpan. Unggah file baru jika ingin menggantinya.</span>
                            </div>
                        @endif
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <!-- Nama Calon Ketua BEM -->
                    <div>
                        <label for="chairman_name" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Nama Calon Ketua BEM <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="chairman_name"
                            type="text"
                            name="chairman_name"
                            value="{{ old('chairman_name', $candidate->chairman_name) }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                        >
                    </div>

                    <!-- Nama Calon Wakil Ketua BEM -->
                    <div>
                        <label for="vice_chairman_name" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Nama Calon Wakil Ketua BEM <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="vice_chairman_name"
                            type="text"
                            name="vice_chairman_name"
                            value="{{ old('vice_chairman_name', $candidate->vice_chairman_name) }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                        >
                    </div>
                </div>

                <!-- Visi -->
                <div>
                    <label for="vision" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Visi Pasangan Calon <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="vision"
                        name="vision"
                        rows="3"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                    >{{ old('vision', $candidate->vision) }}</textarea>
                </div>

                <!-- Misi -->
                <div>
                    <label for="mission" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Misi Pasangan Calon <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="mission"
                        name="mission"
                        rows="5"
                        required
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                    >{{ old('mission', $candidate->mission) }}</textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('committee.bem.candidates.index') }}"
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