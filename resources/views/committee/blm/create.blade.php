@extends('layouts.app')

@section('title', 'Tambah Calon BLM')
@section('page_title', 'Tambah Calon Anggota BLM')
@section('page_subtitle', 'Lengkapi nomor urut, nama lengkap calon anggota BLM, foto resmi, serta visi dan misi.')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h2 class="text-sm font-bold text-white">Formulir Pendaftaran Calon BLM — {{ $blmElection->name }}</h2>
                <a href="{{ route('committee.blm.candidates.index') }}" class="text-xs text-[#C9A227] hover:underline font-semibold">
                    &larr; Kembali ke Daftar
                </a>
            </div>

            <form method="POST" action="{{ route('committee.blm.candidates.store') }}" enctype="multipart/form-data" class="p-6 space-y-5">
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

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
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
                            value="{{ old('candidate_number', $nextNumber) }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                        >
                    </div>

                    <!-- Foto Kandidat -->
                    <div class="sm:col-span-2">
                        <label for="photo" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Foto Calon Anggota BLM <span class="text-slate-400 font-normal">(JPG/PNG/WEBP, Maks 2MB)</span>
                        </label>
                        <input
                            id="photo"
                            type="file"
                            name="photo"
                            accept="image/jpeg,image/png,image/webp"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0B1F3A] file:text-white hover:file:bg-[#132F56]"
                        >
                    </div>
                </div>

                <!-- Nama Lengkap Calon Anggota BLM -->
                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Nama Lengkap Calon Anggota BLM <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="Nama lengkap calon anggota BLM"
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                    >
                </div>

                <!-- Visi -->
                <div>
                    <label for="vision" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Visi Calon Anggota BLM <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="vision"
                        name="vision"
                        rows="3"
                        required
                        placeholder="Tuliskan visi calon anggota BLM..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                    >{{ old('vision') }}</textarea>
                </div>

                <!-- Misi -->
                <div>
                    <label for="mission" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Misi Calon Anggota BLM <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="mission"
                        name="mission"
                        rows="5"
                        required
                        placeholder="Tuliskan poin-poin misi calon anggota BLM..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                    >{{ old('mission') }}</textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('committee.blm.candidates.index') }}"
                       class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                        Simpan Calon BLM
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection