@extends('layouts.app')

@section('title', 'Edit Periode & Jadwal Pemilihan')
@section('page_title', 'Edit Periode & Jadwal Pemilihan')
@section('page_subtitle', 'Perbarui detail periode pemilihan, jadwal mulai dan berakhir voting, serta status pelaksanaan.')

@section('content')
    <div class="max-w-2xl">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h2 class="text-sm font-bold text-white">Edit Periode: {{ $election->name }}</h2>
                <a href="{{ route('admin.elections.index') }}" class="text-xs text-[#C9A227] hover:underline font-semibold">
                    &larr; Kembali
                </a>
            </div>

            <form method="POST" action="{{ route('admin.elections.update', $election) }}" class="p-6 space-y-5">
                @csrf
                @method('PUT')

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
                            <option value="bem" {{ old('type', $election->type) === 'bem' ? 'selected' : '' }}>BEM (Pasangan Calon Ketua &amp; Wakil)</option>
                            <option value="blm" {{ old('type', $election->type) === 'blm' ? 'selected' : '' }}>BLM (Pasangan Calon Ketua &amp; Wakil)</option>
                        </select>
                    </div>

                    <div>
                        <label for="academic_year" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Tahun Akademik <span class="text-red-500">*</span>
                        </label>
                        <input id="academic_year" type="text" name="academic_year" value="{{ old('academic_year', $election->academic_year) }}" required
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Nama Pemilihan <span class="text-red-500">*</span>
                    </label>
                    <input id="name" type="text" name="name" value="{{ old('name', $election->name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                </div>

                <div>
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Keterangan / Deskripsi Singkat
                    </label>
                    <textarea id="description" name="description" rows="2"
                              class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">{{ old('description', $election->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="starts_at" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Waktu Mulai Voting (WIB)
                        </label>
                        <input id="starts_at" type="datetime-local" name="starts_at"
                               value="{{ old('starts_at', $election->starts_at?->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                        <p class="text-[11px] text-slate-500 mt-1">Hitung mundur di Portal Publik otomatis mengarah ke waktu ini.</p>
                    </div>

                    <div>
                        <label for="ends_at" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                            Batas Akhir Voting (WIB)
                        </label>
                        <input id="ends_at" type="datetime-local" name="ends_at"
                               value="{{ old('ends_at', $election->ends_at?->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                        <p class="text-[11px] text-slate-500 mt-1">Bilik suara otomatis ditutup setelah melewati waktu ini.</p>
                    </div>
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Status Pelaksanaan <span class="text-red-500">*</span>
                    </label>
                    <select id="status" name="status" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm bg-white focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                        <option value="draft" {{ old('status', $election->status) === 'draft' ? 'selected' : '' }}>Draft (Tahap Persiapan &amp; Input Kandidat)</option>
                        <option value="open" {{ old('status', $election->status) === 'open' ? 'selected' : '' }}>Open (Terjadwal / Buka Bilik Suara)</option>
                        <option value="closed" {{ old('status', $election->status) === 'closed' ? 'selected' : '' }}>Closed (Ditutup &amp; Siap Disahkan)</option>
                    </select>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.elections.index') }}"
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