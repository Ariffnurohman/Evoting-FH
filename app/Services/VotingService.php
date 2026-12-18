<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Ballot;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;
use App\Models\VoterParticipation;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VotingService
{
    /**
     * Memeriksa apakah periode pemilihan sedang aktif dan berada dalam rentang jadwal.
     */
    public function isElectionOpen(?Election $election): bool
    {
        if (! $election || $election->status !== 'open') {
            return false;
        }

        $now = Carbon::now();

        if ($election->starts_at && $now->lt(Carbon::parse($election->starts_at))) {
            return false;
        }

        if ($election->ends_at && $now->gt(Carbon::parse($election->ends_at))) {
            return false;
        }

        return true;
    }

    /**
     * Memeriksa apakah mahasiswa memenuhi syarat dan terdaftar dalam DPT untuk memberikan suara.
     */
    public function ensureStudentEligible(User $user): void
    {
        if ($user->role !== 'student' || ! $user->is_active) {
            throw ValidationException::withMessages([
                'vote' => 'Akun Anda tidak memiliki hak akses sebagai pemilih aktif.',
            ]);
        }

        $user->loadMissing('student');

        if (! $user->student || $user->student->student_status !== 'active') {
            throw ValidationException::withMessages([
                'vote' => 'Status kemahasiswaan Anda tidak aktif sehingga tidak dapat memberikan suara.',
            ]);
        }

        if ($user->student->voter_stage !== 'dpt') {
            throw ValidationException::withMessages([
                'vote' => 'Status pemilih Anda masih dalam Daftar Pemilih Sementara (DPS) atau belum ditetapkan ke DPT.',
            ]);
        }
    }

    /**
     * Memeriksa apakah mahasiswa sudah pernah memilih pada pemilihan tertentu.
     */
    public function hasVoted(User $user, Election $election): bool
    {
        return VoterParticipation::where('user_id', $user->id)
            ->where('election_id', $election->id)
            ->exists();
    }

    /**
     * Menyimpan suara pemilih secara atomik dengan pemisahan identitas dan surat suara.
     * Mendukung Kotak Kosong otomatis khusus BEM saat kandidat terverifikasi < 2.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function castVote(
        User $user,
        Election $election,
        ?int $candidateId,
        bool $isBlankVote = false
    ): void {
        $this->ensureStudentEligible($user);

        if (! $this->isElectionOpen($election)) {
            throw ValidationException::withMessages([
                'vote' => 'Pemilihan saat ini tidak sedang berlangsung atau jadwal voting telah berakhir.',
            ]);
        }

        $candidate = null;

        if ($isBlankVote) {
            if ($election->type !== 'bem') {
                throw ValidationException::withMessages([
                    'candidate_id' => 'Opsi Kotak Kosong hanya tersedia untuk pemilihan BEM.',
                ]);
            }

            $verifiedCount = Candidate::where('election_id', $election->id)
                ->where('status', 'verified')
                ->count();

            if ($verifiedCount >= 2) {
                throw ValidationException::withMessages([
                    'candidate_id' => 'Opsi Kotak Kosong tidak berlaku karena pasangan calon BEM terverifikasi sudah berjumlah 2 atau lebih.',
                ]);
            }
        } else {
            if (! $candidateId) {
                throw ValidationException::withMessages([
                    'candidate_id' => 'Kandidat yang dipilih tidak valid.',
                ]);
            }

            $candidate = Candidate::where('id', $candidateId)
                ->where('election_id', $election->id)
                ->where('status', 'verified')
                ->first();

            if (! $candidate) {
                throw ValidationException::withMessages([
                    'candidate_id' => 'Kandidat yang dipilih tidak valid atau belum terverifikasi.',
                ]);
            }
        }

        try {
            DB::transaction(function () use ($user, $election, $candidate, $isBlankVote) {
                // Kunci baris pengguna untuk mencegah request voting bersamaan (race condition)
                $lockedUser = User::with('student')->where('id', $user->id)->lockForUpdate()->first();

                if (! $lockedUser || ! $lockedUser->is_active) {
                    throw ValidationException::withMessages([
                        'vote' => 'Akun pemilih tidak aktif.',
                    ]);
                }

                if (
                    ! $lockedUser->student ||
                    $lockedUser->student->student_status !== 'active' ||
                    $lockedUser->student->voter_stage !== 'dpt'
                ) {
                    throw ValidationException::withMessages([
                        'vote' => 'Hak pilih tidak valid karena status pemilih belum terdaftar di DPT.',
                    ]);
                }

                $alreadyVoted = VoterParticipation::where('user_id', $lockedUser->id)
                    ->where('election_id', $election->id)
                    ->lockForUpdate()
                    ->exists();

                if ($alreadyVoted) {
                    throw ValidationException::withMessages([
                        'vote' => 'Anda sudah menggunakan hak pilih pada pemilihan ini.',
                    ]);
                }

                // Cek ulang jumlah kandidat terverifikasi di dalam transaksi untuk mencegah race condition
                if ($isBlankVote) {
                    $verifiedCountLocked = Candidate::where('election_id', $election->id)
                        ->where('status', 'verified')
                        ->count();

                    if ($verifiedCountLocked >= 2) {
                        throw ValidationException::withMessages([
                            'candidate_id' => 'Opsi Kotak Kosong tidak berlaku karena pasangan calon BEM terverifikasi sudah berjumlah 2 atau lebih.',
                        ]);
                    }
                }

                // 1. Catat partisipasi pemilih (identitas pemilih + pemilihan, TANPA candidate_id)
                VoterParticipation::create([
                    'user_id' => $lockedUser->id,
                    'election_id' => $election->id,
                    'voted_at' => now(),
                ]);

                // 2. Simpan surat suara anonim (TANPA user_id dan TANPA created_at)
                Ballot::create([
                    'election_id' => $election->id,
                    'candidate_id' => $isBlankVote ? null : $candidate?->id,
                    'is_blank_vote' => $isBlankVote,
                ]);

                // 3. Catat log partisipasi tanpa menyebutkan pilihan spesifik
                $electionLabel = strtoupper($election->type);
                AuditLog::create([
                    'user_id' => $lockedUser->id,
                    'activity' => 'cast_vote_' . strtolower($election->type),
                    'description' => "Mahasiswa NIM {$lockedUser->nim} telah menggunakan hak pilih pada Pemilihan {$electionLabel}.",
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'vote' => 'Hak pilih Anda pada pemilihan ini sudah tercatat sebelumnya.',
            ]);
        }
    }
}