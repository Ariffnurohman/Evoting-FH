@extends('layouts.app')

@section('title', 'Manajemen Pengumuman')
@section('page_title', 'Manajemen Pengumuman Pemilihan')
@section('page_subtitle', 'Kelola informasi jadwal kampanye, tata tertib pemilihan, dan berita acara resmi untuk Portal Publik.')

@section('content')
    <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-sm font-bold text-[#0B1F3A]">Daftar Pengumuman Resmi</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Hanya pengumuman berstatus <strong>Published</strong> yang ditampilkan pada halaman depan Portal Publik.
            </p>
        </div>

        <a href="{{ route('admin.announcements.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#C9A227] hover:bg-[#b5901f] text-[#0B1F3A] text-xs font-bold shadow-sm transition shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
            </svg>
            <span>Buat Pengumuman</span>
        </a>
    </div>

    @if ($announcements->isEmpty())
        <div class="bg-white rounded-2xl border border-dashed border-slate-300 p-12 text-center">
            <p class="text-sm font-semibold text-slate-700">Belum Ada Pengumuman</p>
            <p class="text-xs text-slate-500 mt-1">Klik tombol <strong>Buat Pengumuman</strong> untuk menambahkan informasi resmi pemilihan.</p>
        </div>
    @else
        <div class="space-y-4">
            @foreach ($announcements as $announcement)
                @php
                    $isPublished = ($announcement->status ?? null) === 'published' || (bool) ($announcement->is_published ?? false);
                @endphp

                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex items-start gap-4 flex-1 min-w-0">
                        @if (! empty($announcement->image))
                            <img src="{{ asset('storage/' . $announcement->image) }}"
                                 alt="{{ $announcement->title }}"
                                 class="w-20 h-16 rounded-xl object-cover border border-slate-200 shrink-0">
                        @endif

                        <div class="space-y-1.5 flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                @if ($isPublished)
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-100 text-emerald-800">
                                        Published
                                    </span>
                                @else
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-amber-100 text-amber-800">
                                        Draft
                                    </span>
                                @endif

                                @if (! empty($announcement->drive_url))
                                    <a href="{{ $announcement->drive_url }}" target="_blank" rel="noopener noreferrer"
                                       class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-blue-50 text-blue-700 border border-blue-200 hover:bg-blue-100">
                                        {{ $announcement->document_label ?: 'Link Drive' }} &nearr;
                                    </a>
                                @endif

                                <span class="text-xs text-slate-400">
                                    {{ ($announcement->published_at ?? $announcement->created_at)?->translatedFormat('d M Y, H:i') }} WIB
                                    @if ($announcement->user) &bull; Oleh {{ $announcement->user->name }} @endif
                                </span>
                            </div>

                            <h3 class="text-base font-bold text-[#0B1F3A]">{{ $announcement->title }}</h3>
                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-2 whitespace-pre-line">{{ $announcement->content }}</p>
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <form method="POST" action="{{ route('admin.announcements.toggle', $announcement) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="px-3.5 py-2 rounded-xl text-xs font-semibold transition cursor-pointer {{ $isPublished ? 'border border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' : 'bg-emerald-600 hover:bg-emerald-700 text-white' }}">
                                {{ $isPublished ? 'Tarik ke Draft' : 'Publikasikan' }}
                            </button>
                        </form>

                        <a href="{{ route('admin.announcements.edit', $announcement) }}"
                           class="px-3.5 py-2 rounded-xl border border-[#0B1F3A] text-[#0B1F3A] hover:bg-[#0B1F3A] hover:text-white text-xs font-semibold transition">
                            Edit
                        </a>

                        <form method="POST" action="{{ route('admin.announcements.destroy', $announcement) }}"
                              onsubmit="return confirm('Hapus pengumuman {{ addslashes($announcement->title) }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-3.5 py-2 rounded-xl border border-red-200 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white text-xs font-semibold transition cursor-pointer">
                                Hapus
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div>
            {{ $announcements->links() }}
        </div>
    @endif
@endsection