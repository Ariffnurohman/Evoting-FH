<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Masuk') — E-Voting BEM & BLM Fakultas Hukum</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 text-slate-800 antialiased flex flex-col justify-between">
    <!-- Top Accent Bar -->
    <div class="h-1.5 w-full bg-gradient-to-r from-[#0B1F3A] via-[#C9A227] to-[#0B1F3A]"></div>

    <main class="flex-grow flex items-center justify-center px-4 py-10">
        @yield('content')
    </main>

    <footer class="py-5 text-center text-xs text-slate-500 border-t border-slate-200 bg-white">
        <p>&copy; {{ date('Y') }} Komisi Pemilihan Umum Mahasiswa — Fakultas Hukum. Hak Cipta Dilindungi.</p>
    </footer>
    
    @include('partials.chatbot')
</body>
</html>