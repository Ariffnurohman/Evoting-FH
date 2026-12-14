<!DOCTYPE html>

<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Registrasi Ulang Pemilih (DPS ke DPT) - E-Voting FH</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body class="min-h-screen bg-slate-100 flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-lg border border-slate-200/80 overflow-hidden">

        <div class="bg-[#0B1F3A] px-6 py-5 border-b-4 border-[#C9A227]">

            <p class="text-[11px] font-bold uppercase tracking-wider text-[#C9A227]">Langkah 1 dari 3 &bull; Verifikasi
                Data DPS</p>

            <h1 class="text-lg font-bold text-white mt-1">Registrasi Ulang Pemilih DPT</h1>

            <p class="text-xs text-slate-300 mt-1">Masukkan NIM dan Email Gmail terdaftar untuk menerima kode OTP
                aktivasi akun.</p>

        </div>



        <form method="POST" action="{{ route('voter.reregister.send-otp') }}" class="p-6 space-y-4">

            @csrf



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

                <label for="nim" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">

                    Nomor Induk Mahasiswa (NIM)

                </label>

                <input id="nim" type="text" name="nim" value="{{ old('nim') }}" required autofocus
                    placeholder="Contoh: 2310110015"
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">

            </div>



            <div>

                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A] mb-1.5">

                    Alamat Gmail Terdaftar

                </label>

                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                    placeholder="nama@gmail.com"
                    class="w-full rounded-xl border border-slate-300 px-4 py-2.5 text-sm focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">

            </div>



            <button type="submit"
                class="w-full py-2.5 px-4 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-bold shadow-sm transition cursor-pointer">

                Kirim Kode OTP ke Gmail &rarr;

            </button>



            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs">

                <a href="{{ route('home') }}" class="text-slate-500 hover:text-[#0B1F3A]">&larr; Portal Publik</a>

                <a href="{{ route('login') }}" class="font-semibold text-[#0B1F3A] hover:underline">Sudah punya
                    password? Login</a>

            </div>

        </form>

    </div>

</body>

</html>