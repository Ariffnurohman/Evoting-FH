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
                'candidateVotesCount' => 0,
                'blankVotesCount' => 0,
                'blankVotePercentage' => 0.0,
                'showBlankVote' => false,
                'leadingBlankVote' => false,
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
                    $query->where('election_id', $election->id)
                        ->where('is_blank_vote', false);
                },
            ])
            ->orderBy('candidate_number')
            ->get();

        $totalBallots = Ballot::where('election_id', $election->id)->count();
        $blankVotesCount = $election->type === 'bem'
            ? Ballot::where('election_id', $election->id)
                ->where('is_blank_vote', true)
                ->count()
            : 0;

        $candidateVotesCount = max(0, $totalBallots - $blankVotesCount);
        $showBlankVote = $election->type === 'bem' && ($candidates->count() < 2 || $blankVotesCount > 0);

        $totalParticipants = VoterParticipation::where('election_id', $election->id)->count();
        $notVotedCount = max(0, $activeVotersCount - $totalParticipants);

        $participationRate = $activeVotersCount > 0
            ? round(($totalParticipants / $activeVotersCount) * 100, 2)
            : 0.0;

        $blankVotePercentage = $totalBallots > 0
            ? round(($blankVotesCount / $totalBallots) * 100, 2)
            : 0.0;

        // Hitung persentase suara masing-masing kandidat (termasuk Kotak Kosong di total suara)
        $candidates = $candidates->map(function (Candidate $candidate) use ($totalBallots) {
            $candidate->vote_percentage = $totalBallots > 0
                ? round(($candidate->votes_count / $totalBallots) * 100, 2)
                : 0.0;

            return $candidate;
        });

        // Bandingkan suara tertinggi antara kandidat dan Kotak Kosong (khusus BEM)
        $maxCandidateVotes = (int) ($candidates->max('votes_count') ?? 0);
        $overallMaxVotes = max($maxCandidateVotes, $blankVotesCount);

        $leadingCandidateId = null;
        $leadingBlankVote = false;

        if ($overallMaxVotes > 0) {
            $topCandidatesCount = $candidates->where('votes_count', $overallMaxVotes)->count();
            $blankIsTop = $showBlankVote && $blankVotesCount === $overallMaxVotes;

            if ($blankIsTop && $topCandidatesCount === 0) {
                $leadingBlankVote = true;
            } elseif (! $blankIsTop && $topCandidatesCount === 1) {
                $leadingCandidateId = $candidates->firstWhere('votes_count', $overallMaxVotes)?->id;
            }
        }

        return [
            'election' => $election,
            'candidates' => $candidates,
            'totalBallots' => $totalBallots,
            'candidateVotesCount' => $candidateVotesCount,
            'blankVotesCount' => $blankVotesCount,
            'blankVotePercentage' => $blankVotePercentage,
            'showBlankVote' => $showBlankVote,
            'leadingBlankVote' => $leadingBlankVote,
            'totalParticipants' => $totalParticipants,
            'notVotedCount' => $notVotedCount,
            'participationRate' => $participationRate,
            'isBalanced' => $totalBallots === $totalParticipants,
            'leadingCandidateId' => $leadingCandidateId,
        ];
    }
}