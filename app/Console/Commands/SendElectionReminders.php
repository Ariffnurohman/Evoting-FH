<?php

namespace App\Console\Commands;

use App\Mail\ElectionReminderMail;
use App\Models\Election;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendElectionReminders extends Command
{
    protected $signature = 'elections:send-reminders';

    protected $description = 'Kirim email pengingat H-1 jam sebelum pemilihan dimulai ke DPT aktif';

    public function handle(): int
    {
        // Cari pemilihan yang akan mulai dalam rentang sekarang s.d. 60 menit ke depan dan belum pernah dikirim pengingat
        $elections = Election::whereNull('reminder_sent_at')
            ->whereIn('status', ['draft', 'open'])
            ->whereBetween('starts_at', [now(), now()->addMinutes(60)])
            ->get();

        if ($elections->isEmpty()) {
            $this->info('Tidak ada pemilihan yang akan dimulai dalam 1 jam ke depan.');
            return self::SUCCESS;
        }

        // Ambil mahasiswa DPT aktif
        $votersQuery = User::where('role', 'student')
            ->where('is_active', true)
            ->whereHas('student', function ($q) {
                $q->where('student_status', 'active')
                  ->where('voter_stage', 'dpt');
            });

        foreach ($elections as $election) {
            $this->info("Mengirim pengingat untuk: {$election->name}...");

            $sentCount = 0;

            $votersQuery->chunk(50, function ($voters) use ($election, &$sentCount) {
                foreach ($voters as $voter) {
                    try {
                        Mail::to($voter->email)->send(new ElectionReminderMail($voter, $election));
                        $sentCount++;
                    } catch (\Throwable $e) {
                        $this->error("Gagal kirim ke {$voter->email}: {$e->getMessage()}");
                    }
                }
            });

            // Tandai sudah dikirim agar tidak dobel saat cron jalan lagi
            $election->forceFill(['reminder_sent_at' => now()])->save();

            $this->info("Selesai: {$sentCount} email pengingat terkirim untuk {$election->name}.");
        }

        return self::SUCCESS;
    }
}