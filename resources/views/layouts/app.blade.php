<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — E-Voting BEM & BLM Fakultas Hukum</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 antialiased">
    @php
        $user = auth()->user();
        $roleLabel = match ($user->role) {
            'admin' => 'Administrator',
            'committee' => 'Panitia Pemilihan',
            'student' => 'Mahasiswa Pemilih',
            default => 'Pengguna',
        };
    @endphp

    <div class="min-h-screen flex">
        <!-- Backdrop Sidebar Mobile -->
        <div id="sidebarBackdrop" class="fixed inset-0 z-30 bg-slate-900/50 hidden lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-68 bg-[#0B1F3A] text-white transform -translate-x-full lg:translate-x-0 lg:static lg:inset-0 transition-transform duration-200 ease-in-out flex flex-col justify-between shrink-0">
            <div>
                <!-- Brand Logo -->
                <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-[#C9A227]/15 border border-[#C9A227]/40 flex items-center justify-center text-[#C9A227] shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-bold tracking-tight text-white leading-tight">E-VOTING FH</p>
                            <p class="text-[11px] text-[#C9A227] font-medium">BEM & BLM Fakultas Hukum</p>
                        </div>
                    </div>

                    <button id="closeSidebar" type="button" class="lg:hidden text-slate-300 hover:text-white p-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Navigasi Berdasarkan Role -->
                <nav class="px-4 py-5 space-y-1.5 text-sm">
                    @if ($user->role === 'admin')
                        <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Menu Utama</p>
                        <a href="{{ route('admin.dashboard') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#C9A227] text-[#0B1F3A] font-semibold shadow-sm' : 'text-slate-200 hover:bg-white/10' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>Dashboard Admin</span>
                        </a>

                        <p class="px-3 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Manajemen Sistem</p>

                        @if (Route::has('admin.students.index'))
                            <a href="{{ route('admin.students.index') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.students.*') ? 'bg-[#C9A227] text-[#0B1F3A] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                                <span>Data Mahasiswa</span>
                            </a>
                        @else
                            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-400 cursor-not-allowed">
                                <span>Data Mahasiswa</span>
                                <span class="text-[10px] px-2 py-0.5 rounded bg-white/10 text-slate-300">Tahap 11</span>
                            </div>
                        @endif

                        @if (Route::has('admin.elections.index'))
                            <a href="{{ route('admin.elections.index') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.elections.*') ? 'bg-[#C9A227] text-[#0B1F3A] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                                <span>Periode & Jadwal</span>
                            </a>
                        @else
                            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-400 cursor-not-allowed">
                                <span>Periode & Jadwal</span>
                                <span class="text-[10px] px-2 py-0.5 rounded bg-white/10 text-slate-300">Tahap 11+</span>
                            </div>
                        @endif

                        @if (Route::has('admin.results.index'))
                            <a href="{{ route('admin.results.index') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('admin.results.*') ? 'bg-[#C9A227] text-[#0B1F3A] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                                <span>Rekapitulasi & Pengesahan</span>
                            </a>
                        @else
                            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-400 cursor-not-allowed">
                                <span>Rekapitulasi Hasil</span>
                                <span class="text-[10px] px-2 py-0.5 rounded bg-white/10 text-slate-300">Tahap 16</span>
                            </div>
                        @endif

                    @elseif ($user->role === 'committee')
                        <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Menu Utama</p>
                        <a href="{{ route('committee.dashboard') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('committee.dashboard') ? 'bg-[#C9A227] text-[#0B1F3A] font-semibold shadow-sm' : 'text-slate-200 hover:bg-white/10' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>Dashboard Panitia</span>
                        </a>

                        <p class="px-3 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Pengelolaan Kandidat</p>

                        @if (Route::has('committee.bem.candidates.index'))
                            <a href="{{ route('committee.bem.candidates.index') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('committee.bem.candidates.*') ? 'bg-[#C9A227] text-[#0B1F3A] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                                <span>Kandidat BEM</span>
                            </a>
                        @else
                            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-400 cursor-not-allowed">
                                <span>Kandidat BEM</span>
                                <span class="text-[10px] px-2 py-0.5 rounded bg-white/10 text-slate-300">Tahap 12</span>
                            </div>
                        @endif

                        @if (Route::has('committee.blm.candidates.index'))
                            <a href="{{ route('committee.blm.candidates.index') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('committee.blm.candidates.*') ? 'bg-[#C9A227] text-[#0B1F3A] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                                <span>Kandidat BLM</span>
                            </a>
                        @else
                            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-400 cursor-not-allowed">
                                <span>Kandidat BLM</span>
                                <span class="text-[10px] px-2 py-0.5 rounded bg-white/10 text-slate-300">Tahap 13</span>
                            </div>
                        @endif

                    @elseif ($user->role === 'student')
                        <p class="px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Menu Pemilih</p>
                        <a href="{{ route('student.dashboard') }}"
                           class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('student.dashboard') ? 'bg-[#C9A227] text-[#0B1F3A] font-semibold shadow-sm' : 'text-slate-200 hover:bg-white/10' }}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            <span>Dashboard Mahasiswa</span>
                        </a>

                        <p class="px-3 pt-4 text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Bilik Suara Elektronik</p>

                        @if (Route::has('student.voting.bem.index'))
                            <a href="{{ route('student.voting.bem.index') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('student.voting.bem.*') ? 'bg-[#C9A227] text-[#0B1F3A] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                                <span>Voting BEM</span>
                            </a>
                        @else
                            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-400 cursor-not-allowed">
                                <span>Voting BEM</span>
                                <span class="text-[10px] px-2 py-0.5 rounded bg-white/10 text-slate-300">Tahap 14</span>
                            </div>
                        @endif

                        @if (Route::has('student.voting.blm.index'))
                            <a href="{{ route('student.voting.blm.index') }}"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl font-medium transition {{ request()->routeIs('student.voting.blm.*') ? 'bg-[#C9A227] text-[#0B1F3A] font-semibold' : 'text-slate-200 hover:bg-white/10' }}">
                                <span>Voting BLM</span>
                            </a>
                        @else
                            <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-slate-400 cursor-not-allowed">
                                <span>Voting BLM</span>
                                <span class="text-[10px] px-2 py-0.5 rounded bg-white/10 text-slate-300">Tahap 15</span>
                            </div>
                        @endif
                    @endif
                </nav>
            </div>

            <!-- Footer Sidebar: Info Akun & Logout -->
            <div class="p-4 border-t border-white/10 bg-[#08172C]">
                <div class="mb-3 px-2">
                    <p class="text-xs font-semibold text-white truncate">{{ $user->name }}</p>
                    <p class="text-[11px] text-[#C9A227]">
                        {{ $roleLabel }} @if($user->nim) &bull; {{ $user->nim }} @endif
                    </p>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 rounded-xl bg-white/10 hover:bg-red-600/90 text-white text-xs font-semibold py-2.5 px-3 transition cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                        <span>Keluar dari Sistem</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Top Navbar -->
            <header class="bg-white border-b border-slate-200 sticky top-0 z-20">
                <div class="h-1 bg-gradient-to-r from-[#0B1F3A] via-[#C9A227] to-[#0B1F3A]"></div>
                <div class="px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <button id="openSidebar" type="button" class="lg:hidden p-2 rounded-lg text-slate-600 hover:bg-slate-100">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <div>
                            <h1 class="text-lg font-bold text-[#0B1F3A] leading-tight">@yield('page_title', 'Dashboard')</h1>
                            @hasSection('page_subtitle')
                                <p class="text-xs text-slate-500 hidden sm:block">@yield('page_subtitle')</p>
                            @endif
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#0B1F3A]/10 text-[#0B1F3A]">
                            <span class="w-2 h-2 rounded-full bg-[#C9A227]"></span>
                            {{ $roleLabel }}
                        </span>
                    </div>
                </div>
            </header>

            <!-- Area Konten Halaman -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto space-y-6">
                @if (session('status'))
                    <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="py-4 px-6 text-center text-xs text-slate-500 border-t border-slate-200 bg-white">
                &copy; {{ date('Y') }} Sistem E-Voting BEM & BLM Fakultas Hukum. Seluruh hak cipta dilindungi.
            </footer>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');
            const openBtn = document.getElementById('openSidebar');
            const closeBtn = document.getElementById('closeSidebar');

            function openSidebar() {
                sidebar?.classList.remove('-translate-x-full');
                backdrop?.classList.remove('hidden');
            }

            function closeSidebar() {
                sidebar?.classList.add('-translate-x-full');
                backdrop?.classList.add('hidden');
            }

            openBtn?.addEventListener('click', openSidebar);
            closeBtn?.addEventListener('click', closeSidebar);
            backdrop?.addEventListener('click', closeSidebar);
        });
    </script>

    @stack('scripts')
</body>
</html>