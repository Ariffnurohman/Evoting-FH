<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Kode OTP - E-Voting FH</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-slate-200/80 overflow-hidden">
        <div class="bg-[#0B1F3A] px-6 py-5 border-b-4 border-[#C9A227]">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#C9A227]">Langkah 2 dari 3 &bull; Verifikasi Token Gmail</p>
            <h1 class="text-lg font-bold text-white mt-1">Masukkan Kode OTP</h1>
            <p class="text-xs text-slate-300 mt-1">
                Kode 6 digit telah dikirim ke <strong class="text-white">{{ $maskedEmail }}</strong> untuk NIM <strong>{{ $nim }}</strong>.
            </p>
        </div>

        <form method="POST" action="{{ route('voter.reregister.verify-otp') }}" class="p-6 space-y-4">
            @csrf
            <input type="hidden" name="nim" value="{{ $nim }}">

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
                <label for="otp_code" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">
                    Kode OTP (6 Digit Angka)
                </label>
                <input id="otp_code" type="text" name="otp_code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autofocus
                       placeholder="••••••"
                       class="w-full rounded-xl border border-slate-300 px-4 py-3 text-center text-2xl font-mono font-bold tracking-[0.5em] text-[#0B1F3A] focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
            </div>

            <button type="submit"
                    class="w-full py-2.5 px-4 rounded-xl bg-[#C9A227] hover:bg-[#b5901f] text-[#0B1F3A] text-xs font-bold shadow-sm transition cursor-pointer">
                Verifikasi Token OTP &rarr;
            </button>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="{{ route('voter.reregister.request') }}" class="text-slate-600 hover:text-[#0B1F3A] font-semibold">
                    &larr; Kirim Ulang / Ganti NIM
                </a>
                <span class="text-slate-400">Berlaku 10 menit</span>
            </div>
        </form>
    </div>
</body>
</html>