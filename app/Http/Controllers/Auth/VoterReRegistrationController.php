<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\VoterOtpMail;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\VoterOtpToken;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class VoterReRegistrationController extends Controller
{
    /**
     * Tahap 1: Menampilkan form pengajuan OTP via NIM & Email Gmail terdaftar.
     */
    public function showRequestForm(): View
    {
        return view('auth.re-register.request-otp');
    }

    /**
     * Tahap 1 (Proses): Validasi data DPS & kirim kode OTP 6 digit ke Gmail mahasiswa.
     */
    public function sendOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255'],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'email.required' => 'Alamat email Gmail terdaftar wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $nim = trim($validated['nim']);
        $email = strtolower(trim($validated['email']));

        $user = User::with('student')
            ->where('role', 'student')
            ->where('nim', $nim)
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if (! $user || ! $user->student) {
            return back()
                ->withInput()
                ->withErrors(['nim' => 'Kombinasi NIM dan Email tidak ditemukan dalam database pemilih Fakultas Hukum.']);
        }

        if ($user->student->student_status !== 'active') {
            return back()
                ->withInput()
                ->withErrors(['nim' => 'Status kemahasiswaan Anda tidak aktif (Cuti/Non-Aktif) sehingga tidak dapat didaftarkan ke DPT.']);
        }

        if ($user->student->voter_stage === 'dpt') {
            return redirect()->route('login')
                ->with('status', "NIM {$user->nim} sudah terdaftar dan aktif sebagai Daftar Pemilih Tetap (DPT). Silakan langsung login.");
        }

        // Batasi pengiriman ulang OTP minimal jeda 60 detik
        $recentToken = VoterOtpToken::where('user_id', $user->id)
            ->where('created_at', '>', now()->subSeconds(60))
            ->first();

        if ($recentToken) {
            return redirect()->route('voter.reregister.verify.form', ['nim' => $user->nim])
                ->with('status', 'Kode OTP sudah dikirim sebelumnya. Tunggu 1 menit jika ingin meminta kode baru.');
        }

        $otpCode = (string) random_int(100000, 999999);

        DB::transaction(function () use ($user, $otpCode) {
            VoterOtpToken::where('user_id', $user->id)->delete();

            VoterOtpToken::create([
                'user_id' => $user->id,
                'nim' => $user->nim,
                'email' => $user->email,
                'otp_hash' => Hash::make($otpCode),
                'expires_at' => now()->addMinutes(10),
            ]);

            AuditLog::create([
                'user_id' => $user->id,
                'activity' => 'request_dps_otp',
                'description' => "Mahasiswa NIM {$user->nim} meminta kode OTP registrasi ulang DPS ke email {$user->email}.",
            ]);
        });

        Mail::to($user->email)->send(new VoterOtpMail(
            studentName: $user->name,
            nim: $user->nim,
            otpCode: $otpCode,
            validMinutes: 10
        ));

        return redirect()->route('voter.reregister.verify.form', ['nim' => $user->nim])
            ->with('status', 'Kode OTP 6 digit telah dikirim ke alamat Gmail Anda. Berlaku selama 10 menit.');
    }

    /**
     * Tahap 2: Menampilkan form input 6 digit kode OTP.
     */
    public function showVerifyForm(Request $request): View|RedirectResponse
    {
        $nim = trim((string) $request->query('nim', ''));

        if ($nim === '') {
            return redirect()->route('voter.reregister.request');
        }

        $otpRecord = VoterOtpToken::where('nim', $nim)->latest('id')->first();

        if (! $otpRecord) {
            return redirect()->route('voter.reregister.request')
                ->withErrors(['nim' => 'Sesi OTP tidak ditemukan. Silakan ajukan kode OTP kembali.']);
        }

        $maskedEmail = $this->maskEmail($otpRecord->email);

        return view('auth.re-register.verify-otp', compact('nim', 'maskedEmail'));
    }

    /**
     * Tahap 2 (Proses): Memvalidasi kode OTP & menerbitkan token pembuatan password.
     */
    public function verifyOtp(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:30'],
            'otp_code' => ['required', 'digits:6'],
        ], [
            'otp_code.required' => 'Kode OTP 6 digit wajib diisi.',
            'otp_code.digits' => 'Kode OTP harus berupa 6 digit angka.',
        ]);

        $nim = trim($validated['nim']);
        $otpRecord = VoterOtpToken::where('nim', $nim)->latest('id')->first();

        if (! $otpRecord) {
            return redirect()->route('voter.reregister.request')
                ->withErrors(['nim' => 'Token OTP tidak ditemukan. Silakan minta kode OTP ulang.']);
        }

        if ($otpRecord->expires_at->isPast()) {
            $otpRecord->delete();

            return redirect()->route('voter.reregister.request')
                ->withErrors(['nim' => 'Kode OTP sudah kedaluwarsa (lebih dari 10 menit). Silakan minta kode OTP baru.']);
        }

        if ($otpRecord->attempts >= 5) {
            $otpRecord->delete();

            return redirect()->route('voter.reregister.request')
                ->withErrors(['nim' => 'Percobaan OTP melebihi batas maksimal (5 kali). Silakan ajukan kode OTP baru.']);
        }

        if (! Hash::check($validated['otp_code'], $otpRecord->otp_hash)) {
            $otpRecord->increment('attempts');
            $remaining = max(0, 5 - $otpRecord->attempts);

            return back()->withErrors([
                'otp_code' => "Kode OTP salah. Sisa kesempatan percobaan: {$remaining} kali.",
            ]);
        }

        $verificationToken = Str::random(64);

        $otpRecord->update([
            'verification_token' => $verificationToken,
            'verified_at' => now(),
            // Perpanjang waktu 15 menit khusus untuk mengisi form password baru
            'expires_at' => now()->addMinutes(15),
        ]);

        return redirect()->route('voter.reregister.password.form', [
            'nim' => $nim,
            'token' => $verificationToken,
        ])->with('status', 'Verifikasi OTP berhasil! Silakan buat password baru untuk mengaktifkan status DPT Anda.');
    }

    /**
     * Tahap 3: Menampilkan form pembuatan password mandiri setelah OTP terverifikasi.
     */
    public function showSetPasswordForm(Request $request): View|RedirectResponse
    {
        $nim = trim((string) $request->query('nim', ''));
        $token = trim((string) $request->query('token', ''));

        $otpRecord = VoterOtpToken::with('user')
            ->where('nim', $nim)
            ->where('verification_token', $token)
            ->whereNotNull('verified_at')
            ->first();

        if (! $otpRecord || $otpRecord->expires_at->isPast()) {
            return redirect()->route('voter.reregister.request')
                ->withErrors(['nim' => 'Token verifikasi tidak valid atau sudah kedaluwarsa. Silakan ulangi verifikasi OTP.']);
        }

        $studentName = $otpRecord->user?->name ?? $nim;

        return view('auth.re-register.set-password', compact('nim', 'token', 'studentName'));
    }

    /**
     * Tahap 3 (Proses): Menyimpan password baru & menetapkan DPS -> DPT.
     */
    public function completeRegistration(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:30'],
            'token' => ['required', 'string'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal terdiri dari 8 karakter.',
        ]);

        $otpRecord = VoterOtpToken::with('user.student')
            ->where('nim', trim($validated['nim']))
            ->where('verification_token', trim($validated['token']))
            ->whereNotNull('verified_at')
            ->first();

        if (! $otpRecord || $otpRecord->expires_at->isPast() || ! $otpRecord->user?->student) {
            return redirect()->route('voter.reregister.request')
                ->withErrors(['nim' => 'Sesi registrasi ulang tidak valid atau telah berakhir. Silakan ulangi proses OTP.']);
        }

        $user = $otpRecord->user;

        DB::transaction(function () use ($user, $otpRecord, $validated) {
            $user->forceFill([
                'password' => Hash::make($validated['password']),
                'is_active' => true,
            ])->save();

            $user->student->forceFill([
                'voter_stage' => 'dpt',
            ])->save();

            $otpRecord->delete();

            AuditLog::create([
                'user_id' => $user->id,
                'activity' => 're_register_dps_to_dpt',
                'description' => "Mahasiswa NIM {$user->nim} ({$user->name}) menyelesaikan registrasi ulang OTP Gmail dan resmi ditetapkan menjadi DPT.",
            ]);
        });

        return redirect()->route('login')
            ->with('status', "Registrasi ulang berhasil! Akun NIM {$user->nim} kini aktif sebagai Daftar Pemilih Tetap (DPT). Silakan login menggunakan password baru Anda.");
    }

    private function maskEmail(string $email): string
    {
        [$local, $domain] = explode('@', $email);
        $visible = substr($local, 0, min(3, strlen($local)));

        return $visible . str_repeat('*', max(3, strlen($local) - 3)) . '@' . $domain;
    }
}