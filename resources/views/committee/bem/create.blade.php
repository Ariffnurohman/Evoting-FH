@extends('layouts.app')

@section('title', 'Tambah Paslon BEM')
@section('page_title', 'Tambah Pasangan Calon BEM')
@section('page_subtitle', 'Lengkapi nomor urut, nama calon Ketua & Wakil Ketua BEM, foto resmi, serta visi dan misi.')

@section('content')
    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h2 class="text-sm font-bold text-white">Formulir Pendaftaran Paslon BEM — {{ $bemElection->name }}</h2>
                <a href="{{ route('committee.bem.candidates.index') }}" class="text-xs text-[#C9A227] hover:underline font-semibold">
                    &larr; Kembali ke Daftar
                </a>
            </div>

            <form method="POST" action="{{ route('committee.bem.candidates.store') }}" enctype="multipart/form-data" class="p-6 space-y-5">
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
                            value="{{ old('candidate_number', $nextNumber) }}"
                            required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                        >
                    </div>

                    <!-- Foto Pasangan Calon + Editor Crop -->
                    @include('committee.partials.photo-cropper', [
                        'label' => 'Foto Pasangan Calon BEM',
                        'isEdit' => false,
                    ])
                </div>

                <!-- Nama Calon Ketua & Wakil Ketua BEM -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="chairman_name" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Nama Calon Ketua BEM <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="chairman_name"
                            type="text"
                            name="chairman_name"
                            value="{{ old('chairman_name') }}"
                            required
                            placeholder="Nama lengkap calon Ketua BEM"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="vice_chairman_name" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Nama Calon Wakil Ketua BEM <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="vice_chairman_name"
                            type="text"
                            name="vice_chairman_name"
                            value="{{ old('vice_chairman_name') }}"
                            required
                            placeholder="Nama lengkap calon Wakil Ketua BEM"
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                        >
                    </div>
                </div>

                <!-- Visi -->
                <div>
                    <label for="vision" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Visi Pasangan Calon BEM <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="vision"
                        name="vision"
                        rows="3"
                        required
                        placeholder="Tuliskan visi pasangan calon Ketua & Wakil Ketua BEM..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                    >{{ old('vision') }}</textarea>
                </div>

                <!-- Misi -->
                <div>
                    <label for="mission" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Misi Pasangan Calon BEM <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        id="mission"
                        name="mission"
                        rows="5"
                        required
                        placeholder="Tuliskan poin-poin misi pasangan calon Ketua & Wakil Ketua BEM..."
                        class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none"
                    >{{ old('mission') }}</textarea>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('committee.bem.candidates.index') }}"
                       class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                        Simpan Paslon BEM
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection