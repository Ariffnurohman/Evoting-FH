<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Password Baru - E-Voting FH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-slate-200/80 overflow-hidden">
        <div class="bg-[#0B1F3A] px-6 py-5 border-b-4 border-[#C9A227]">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#C9A227]">Langkah 3 dari 3 &bull; Aktivasi DPT</p>
            <h1 class="text-lg font-bold text-white mt-1">Buat Password Akun Mandiri</h1>
            <p class="text-xs text-slate-300 mt-1">
                Token OTP terverifikasi untuk <strong class="text-white">{{ $studentName }}</strong> ({{ $nim }}).
            </p>
        </div>

        <form method="POST" action="{{ route('voter.reregister.complete') }}" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="nim" value="{{ $nim }}">
            <input type="hidden" name="token" value="{{ $token }}">

            @if (session('status'))
                <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-xs text-emerald-800">
                    {{ session('status') }}
                </div>
            @endif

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
                <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                    Password Baru (Minimal 8 Karakter)
                </label>
                <input id="password" type="password" name="password" required autofocus
                       placeholder="Masukkan password baru Anda"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                    Konfirmasi Password Baru
                </label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       placeholder="Ulangi password baru Anda"
                       class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
            </div>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-sm transition cursor-pointer">
                Simpan Password &amp; Tetapkan Status DPT
            </button>
        </form>
    </div>
</body>
</html>