@extends('layouts.app')

@section('title', 'Buat Periode Pemilihan')
@section('page_title', 'Buat Periode Pemilihan Baru')
@section('page_subtitle', 'Tentukan jenis pemilihan (BEM/BLM), tahun akademik, dan jadwal pelaksanaan voting.')

@section('content')
    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h2 class="text-sm font-bold text-white">Formulir Periode Pemilihan</h2>
                <a href="{{ route('admin.elections.index') }}" class="text-xs text-[#C9A227] hover:underline font-semibold">
                    &larr; Kembali
                </a>
            </div>

            <form method="POST" action="{{ route('admin.elections.store') }}" class="p-6 space-y-5">
                @csrf

                @if ($errors->any())
                    <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs text-red-700">
                        <ul class="list-disc list-inside space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="type" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Jenis Pemilihan <span class="text-red-500">*</span>
                        </label>
                        <select id="type" name="type" required
                                class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm bg-white focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                            <option value="bem" {{ old('type') === 'bem' ? 'selected' : '' }}>BEM (Pasangan Calon Ketua &amp; Wakil)</option>
                            <option value="blm" {{ old('type') === 'blm' ? 'selected' : '' }}>BLM (Pasangan Calon Ketua &amp; Wakil)</option>
                        </select>
                    </div>

                    <div>
                        <label for="academic_year" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Tahun Akademik <span class="text-red-500">*</span>
                        </label>
                        <input id="academic_year" type="text" name="academic_year" value="{{ old('academic_year', '2026/2027') }}" required
                               placeholder="Contoh: 2026/2027"
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Nama Pemilihan <span class="text-red-500">*</span>
                    </label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required
                           placeholder="Contoh: Pemilihan Ketua & Wakil Ketua BEM FH 2026/2027"
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                </div>

                <div>
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Keterangan / Deskripsi Singkat
                    </label>
                    <textarea id="description" name="description" rows="2"
                              placeholder="Keterangan tambahan mengenai pelaksanaan pemilihan..."
                              class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">{{ old('description') }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="starts_at" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Waktu Mulai Voting <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <input id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at') }}"
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>

                    <div>
                        <label for="ends_at" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Batas Akhir Voting <span class="text-slate-400 font-normal">(Opsional)</span>
                        </label>
                        <input id="ends_at" type="datetime-local" name="ends_at" value="{{ old('ends_at') }}"
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Status Awal <span class="text-red-500">*</span>
                    </label>
                    <select id="status" name="status" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm bg-white focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                        <option value="draft" {{ old('status', 'draft') === 'draft' ? 'selected' : '' }}>Draft (Tahap Persiapan &amp; Input Kandidat)</option>
                        <option value="open" {{ old('status') === 'open' ? 'selected' : '' }}>Open (Langsung Buka Bilik Suara)</option>
                    </select>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.elections.index') }}"
                       class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 hover:bg-slate-50 text-xs font-semibold transition">
                        Batal
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-semibold shadow-sm transition cursor-pointer">
                        Simpan Periode
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection