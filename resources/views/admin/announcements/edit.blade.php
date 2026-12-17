@extends('layouts.app')

@section('title', 'Edit Pengumuman')
@section('page_title', 'Edit Pengumuman')
@section('page_subtitle', 'Perbarui judul, isi pengumuman, gambar, lampiran dokumen Drive, atau status publikasinya.')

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

            <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" enctype="multipart/form-data" class="p-6 space-y-5">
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
                    <textarea id="content" name="content" rows="6" required
                              class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">{{ old('content', $announcement->content) }}</textarea>
                </div>

                <div>
                    <label for="image" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                        Gambar / Poster Pengumuman <span class="text-slate-400 font-normal">(Opsional, JPG/PNG/WEBP, maks. 4 MB)</span>
                    </label>
                    <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-[#0B1F3A] hover:file:bg-slate-200 cursor-pointer">

                    @if (! empty($announcement->image))
                        <div class="mt-3 flex flex-wrap items-center gap-4 p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <img src="{{ asset('storage/' . $announcement->image) }}" alt="Gambar {{ $announcement->title }}"
                                 class="w-24 h-16 object-cover rounded-lg border border-slate-200 shrink-0">
                            <label class="inline-flex items-center gap-2 text-xs text-red-700 font-medium cursor-pointer">
                                <input type="checkbox" name="remove_image" value="1" {{ old('remove_image') ? 'checked' : '' }}
                                       class="rounded border-slate-300 text-red-600 focus:ring-red-500">
                                <span>Hapus gambar saat ini</span>
                            </label>
                        </div>
                    @endif
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 space-y-4">
                    <div>
                        <p class="text-xs font-bold text-[#0B1F3A]">Lampiran Dokumen Google Drive (Opsional)</p>
                        <p class="text-[11px] text-slate-500">Kosongkan link Drive jika tidak ingin menampilkan tautan dokumen.</p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="document_label" class="block text-xs font-semibold text-slate-700 mb-1">
                                Jenis Dokumen
                            </label>
                            <input id="document_label" type="text" name="document_label"
                                   value="{{ old('document_label', $announcement->document_label) }}"
                                   placeholder="Surat Keputusan / Berita Acara"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                        </div>

                        <div class="sm:col-span-2">
                            <label for="drive_url" class="block text-xs font-semibold text-slate-700 mb-1">
                                Link Google Drive
                            </label>
                            <input id="drive_url" type="url" name="drive_url"
                                   value="{{ old('drive_url', $announcement->drive_url) }}"
                                   placeholder="https://drive.google.com/file/d/..."
                                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
                        </div>
                    </div>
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