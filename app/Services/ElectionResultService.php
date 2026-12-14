<?php

namespace App\Services;

use App\Models\Ballot;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;
use App\Models\VoterParticipation;

class ElectionResultService
{
    /**
     * Menghitung total mahasiswa aktif yang berhak memilih (DPT).
     */
    public function getActiveVotersCount(): int
{
    return User::where('role', 'student')
        ->where('is_active', true)
        ->whereHas('student', function ($query) {
            $query->where('student_status', 'active')
                  ->where('voter_stage', 'dpt');
        })
        ->count();
}

    /**
     * Menyusun data rekapitulasi lengkap untuk satu jenis pemilihan (BEM atau BLM).
     */
    public function getRecapitulation(?Election $election, int $activeVotersCount): array
    {
        if (! $election) {
            return [
                'election' => null,
                'candidates' => collect(),
                'totalBallots' => 0,
                'totalParticipants' => 0,
                'notVotedCount' => $activeVotersCount,
                'participationRate' => 0.0,
                'isBalanced' => true,
                'leadingCandidateId' => null,
            ];
        }

        $candidates = Candidate::where('election_id', $election->id)
            ->where('status', 'verified')
            ->withCount([
                'ballots as votes_count' => function ($query) use ($election) {
                    $query->where('election_id', $election->id);
                },
            ])
            ->orderBy('candidate_number')
            ->get();

        $totalBallots = Ballot::where('election_id', $election->id)->count();
        $totalParticipants = VoterParticipation::where('election_id', $election->id)->count();
        $notVotedCount = max(0, $activeVotersCount - $totalParticipants);

        $participationRate = $activeVotersCount > 0
            ? round(($totalParticipants / $activeVotersCount) * 100, 2)
            : 0.0;

        // Hitung persentase suara masing-masing kandidat
        $candidates = $candidates->map(function (Candidate $candidate) use ($totalBallots) {
            $candidate->vote_percentage = $totalBallots > 0
                ? round(($candidate->votes_count / $totalBallots) * 100, 2)
                : 0.0;

            return $candidate;
        });

        // Tentukan kandidat dengan suara tertinggi (jika sudah ada suara masuk & tidak seri)
        $maxVotes = $candidates->max('votes_count') ?? 0;
        $topCandidates = $maxVotes > 0
            ? $candidates->where('votes_count', $maxVotes)
            : collect();

        $leadingCandidateId = $topCandidates->count() === 1
            ? $topCandidates->first()->id
            : null;

        return [
            'election' => $election,
            'candidates' => $candidates,
            'totalBallots' => $totalBallots,
            'totalParticipants' => $totalParticipants,
            'notVotedCount' => $notVotedCount,
            'participationRate' => $participationRate,
            'isBalanced' => $totalBallots === $totalParticipants,
            'leadingCandidateId' => $leadingCandidateId,
        ];
    }
}