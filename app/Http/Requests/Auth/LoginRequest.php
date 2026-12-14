<?php

namespace App\Http\Requests\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
            'cf-turnstile-response' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'login.required' => 'NIM atau Email wajib diisi.',
            'password.required' => 'Password wajib diisi.',
            'cf-turnstile-response.required' => 'Silakan centang verifikasi keamanan Cloudflare terlebih dahulu.',
        ];
    }

    /**
     * Memvalidasi Cloudflare Turnstile, kredensial, dan status aktif akun.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        $this->verifyTurnstile();

        $loginInput = trim((string) $this->input('login'));
        $isEmail = filter_var($loginInput, FILTER_VALIDATE_EMAIL) !== false;

        $user = User::with('student')
            ->where($isEmail ? 'email' : 'nim', $loginInput)
            ->first();

        if (! $user || ! Hash::check((string) $this->input('password'), $user->password)) {
            RateLimiter::hit($this->throttleKey(), 60);

            throw ValidationException::withMessages([
                'login' => 'NIM/Email atau password yang Anda masukkan salah.',
            ]);
        }

        if (! $user->is_active) {
            throw ValidationException::withMessages([
                'login' => 'Akun Anda saat ini dinonaktifkan. Silakan hubungi panitia atau administrator.',
            ]);
        }

        if ($user->role === 'student') {
            if (! $user->student || $user->student->student_status !== 'active') {
                throw ValidationException::withMessages([
                    'login' => 'Status kemahasiswaan Anda tidak aktif sehingga tidak dapat mengakses sistem pemilihan.',
                ]);
            }
        }

        Auth::login($user, $this->boolean('remember'));

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Memverifikasi token Cloudflare Turnstile ke server Cloudflare.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function verifyTurnstile(): void
    {
        $secretKey = config('services.turnstile.secret_key');

        if (empty($secretKey)) {
            return;
        }

        $response = Http::asForm()
            ->timeout(10)
            ->post('https://challenges.cloudflare.com/turnstile/v0/siteverify', [
                'secret' => $secretKey,
                'response' => (string) $this->input('cf-turnstile-response'),
                'remoteip' => $this->ip(),
            ]);

        if (! $response->successful() || ! $response->json('success')) {
            throw ValidationException::withMessages([
                'cf-turnstile-response' => 'Verifikasi keamanan Cloudflare gagal atau kedaluwarsa. Silakan centang ulang.',
            ]);
        }
    }

    /**
     * Memastikan percobaan login tidak melebihi batas rate limit.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'login' => "Terlalu banyak percobaan login gagal. Silakan coba lagi dalam {$seconds} detik.",
        ]);
    }

    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower((string) $this->input('login')) . '|' . $this->ip());
    }
}