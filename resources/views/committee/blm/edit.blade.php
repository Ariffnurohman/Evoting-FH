@extends('layouts.app')

@section('title', 'Edit Calon Anggota BLM')
@section('page_title', 'Edit Calon Anggota BLM')
@section('page_subtitle', 'Perbarui data calon anggota BLM (perorangan) sebelum pemilihan dibuka.')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h2 class="text-sm font-bold text-white">Edit Calon Anggota BLM No. Urut {{ str_pad((string) $candidate->candidate_number, 2, '0', STR_PAD_LEFT) }}</h2>
                <a href="{{ route('committee.blm.candidates.index') }}" class="text-xs text-[#C9A227] hover:underline font-semibold">
                    &larr; Kembali ke Daftar
                </a>
            </div>

            <form method="POST" action="{{ route('committee.blm.candidates.update', $candidate) }}" enctype="multipart/form-data" class="p-6 space-y-5">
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

                    <!-- Ganti / Crop Foto Calon Anggota -->
                    @include('committee.partials.photo-cropper', [
                        'existingPhotoUrl' => $candidate->photo ? asset('storage/' . $candidate->photo) : null,
                        'label' => 'Foto Calon Anggota BLM',
                        'isEdit' => true,
                    ])
                </div>

                <!-- Nama Calon Anggota BLM (Perorangan) -->
                <div>
                    <label for="chairman_name" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Nama Calon Anggota BLM <span class="text-red-500">*</span>
                    </label>
                    <input
                        id="chairman_name"
                        type="text"
                        name="chairman_name"
                        value="{{ old('chairman_name', $candidate->chairman_name ?? $candidate->name) }}"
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
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                    >{{ old('vision', $candidate->vision) }}</textarea>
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
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                    >{{ old('mission', $candidate->mission) }}</textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('committee.blm.candidates.index') }}"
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