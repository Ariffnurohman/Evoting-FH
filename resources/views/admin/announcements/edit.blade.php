@extends('layouts.app')

@section('title', 'Edit Pengumuman')
@section('page_title', 'Edit Pengumuman')
@section('page_subtitle', 'Perbarui judul, isi pengumuman, atau status publikasinya.')

@section('content')
    @php
        $currentStatus = (($announcement->status ?? null) === 'published' || (bool) ($announcement->is_published ?? false))
            ? 'published'
            : 'draft';
    @endphp

    <div class="max-w-3xl">
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between">
                <h2 class="text-sm font-bold text-white">Edit Pengumuman</h2>
                <a href="{{ route('admin.announcements.index') }}" class="text-xs text-[#C9A227] hover:underline font-semibold">
                    &larr; Kembali
                </a>
            </div>

            <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" class="p-6 space-y-5">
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

                <div>
                    <label for="title" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Judul Pengumuman <span class="text-red-500">*</span>
                    </label>
                    <input id="title" type="text" name="title" value="{{ old('title', $announcement->title) }}" required
                           class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                </div>

                <div>
                    <label for="content" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Isi Pengumuman <span class="text-red-500">*</span>
                    </label>
                    <textarea id="content" name="content" rows="7" required
                              class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">{{ old('content', $announcement->content) }}</textarea>
                </div>

                <div>
                    <label for="status" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Status Publikasi <span class="text-red-500">*</span>
                    </label>
                    <select id="status" name="status" required
                            class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm bg-white focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                        <option value="published" {{ old('status', $currentStatus) === 'published' ? 'selected' : '' }}>Published (Tampil di Portal Publik)</option>
                        <option value="draft" {{ old('status', $currentStatus) === 'draft' ? 'selected' : '' }}>Draft (Sembunyikan dari Portal Publik)</option>
                    </select>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <a href="{{ route('admin.announcements.index') }}"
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