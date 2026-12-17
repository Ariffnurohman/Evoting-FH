<?php

namespace App\Http\Controllers;

use App\Models\Election;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatbotController extends Controller
{
    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model', 'gemini-3.5-flash-lite');

        if (empty($apiKey)) {
            return response()->json([
                'reply' => 'Maaf, layanan asisten AI sedang dalam pemeliharaan. Silakan hubungi panitia KPUM FH UNSIKA di fh@unsika.ac.id.',
            ], 503);
        }

        // Ambil informasi jadwal pemilihan terkini dari database
        $elections = Election::select('type', 'name', 'status', 'starts_at', 'ends_at')->get();
        $scheduleContext = $elections->isEmpty()
            ? 'Saat ini belum ada jadwal pemilihan aktif yang dipublikasikan.'
            : $elections->map(function ($e) {
                $start = $e->starts_at ? $e->starts_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Belum diatur';
                $end = $e->ends_at ? $e->ends_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Belum diatur';
                return "- " . strtoupper($e->type) . ": {$e->name} | Status: {$e->status} | Mulai: {$start} | Selesai: {$end}";
            })->implode("\n");

        $systemInstruction = <<<PROMPT
Anda adalah Asisten Resmi Sistem E-Voting BEM & BLM Fakultas Hukum Universitas Singaperbangsa Karawang (UNSIKA).
Jawab pertanyaan pengguna dalam Bahasa Indonesia yang sopan, singkat, jelas, dan mudah dipahami.

Aturan ketat:
1. HANYA jawab pertanyaan seputar Sistem E-Voting FH UNSIKA, cara login, registrasi ulang DPS ke DPT (OTP Gmail), jadwal pemilihan, paslon BEM & BLM, dan kendala akses pemilih.
2. Jika pengguna bertanya hal di luar topik e-voting FH UNSIKA, tolak dengan sopan dan arahkan kembali ke topik pemilihan.
3. Jangan pernah membocorkan informasi sensitif, API key, atau data pribadi mahasiswa.

Informasi Sistem:
- Yang berhak memilih: Mahasiswa aktif Fakultas Hukum UNSIKA angkatan 2023–2026 yang terdaftar di DPT.
- Cara Login Mahasiswa: Gunakan NPM/NIM aktif dan kata sandi. Admin & Panitia menggunakan Email resmi.
- Keamanan Login: Wajib mencentang verifikasi keamanan Cloudflare Turnstile.
- Belum punya password (terdaftar di DPS): Klik menu "Registrasi Ulang DPS" di halaman login/portal -> masukkan NIM & Gmail terdaftar -> verifikasi 6 digit OTP (berlaku 10 menit) -> buat kata sandi.
- Kontak Bantuan: fh@unsika.ac.id | Layanan FH: +62 822-4966-9090.

Data Jadwal Pemilihan Terkini (Real-time):
{$scheduleContext}
PROMPT;

        try {
            $client = Http::timeout(25)->withHeaders(['Content-Type' => 'application/json']);

            // Hindari cURL error 60 (SSL) saat pengujian di Laragon/Windows lokal
            if (app()->isLocal()) {
                $client = $client->withoutVerifying();
            }

            $response = $client->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}", [
                'system_instruction' => [
                    'parts' => [['text' => $systemInstruction]],
                ],
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [['text' => $validated['message']]],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.4,
                    'maxOutputTokens' => 1000,
                ],
            ]);

            if (!$response->successful()) {
                $status = $response->status();
                $reply = $status === 503
                    ? 'Maaf, server asisten AI sedang ramai saat ini. Silakan coba kirim ulang pertanyaan Anda dalam beberapa detik.'
                    : 'Maaf, asisten sedang sibuk. Silakan coba beberapa saat lagi atau hubungi panitia di fh@unsika.ac.id.';

                return response()->json(['reply' => $reply], 503);
            }

            $reply = $response->json('candidates.0.content.parts.0.text')
                ?? 'Maaf, saya belum bisa menjawab pertanyaan tersebut saat ini.';

            return response()->json(['reply' => trim($reply)]);
        } catch (\Throwable $e) {
            return response()->json([
                'reply' => app()->isLocal()
                    ? 'Detail error lokal: ' . $e->getMessage()
                    : 'Terjadi gangguan koneksi ke asisten AI. Silakan coba kembali sebentar lagi.',
            ], 500);
        }
    }
}