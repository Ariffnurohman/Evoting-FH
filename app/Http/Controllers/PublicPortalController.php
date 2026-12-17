<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Candidate;
use App\Models\Election;
use App\Services\ElectionResultService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function __construct(
        protected ElectionResultService $resultService
    ) {}

    /**
     * Menampilkan Portal Publik E-Voting BEM & BLM Fakultas Hukum.
     * Menampilkan rekap saat pemilihan berlangsung (live) atau setelah ditutup & disahkan.
     */
    public function index(): View
    {
        $activeVotersCount = $this->resultService->getActiveVotersCount();

        $bemElection = Election::where('type', 'bem')->latest('id')->first();
        $blmElection = Election::where('type', 'blm')->latest('id')->first();

        $bemCandidates = $bemElection
            ? Candidate::where('election_id', $bemElection->id)
                ->where('status', 'verified')
                ->orderBy('candidate_number')
                ->get()
            : collect();

        $blmCandidates = $blmElection
            ? Candidate::where('election_id', $blmElection->id)
                ->where('status', 'verified')
                ->orderBy('candidate_number')
                ->get()
            : collect();

        $isBemPublished = $bemElection
            && $bemElection->status === 'closed'
            && $bemElection->results_published_at !== null;

        $isBlmPublished = $blmElection
            && $blmElection->status === 'closed'
            && $blmElection->results_published_at !== null;

        $isBemLive = $bemElection && $bemElection->status === 'open';
        $isBlmLive = $blmElection && $blmElection->status === 'open';

        $bemRecap = ($isBemPublished || $isBemLive)
            ? $this->resultService->getRecapitulation($bemElection, $activeVotersCount)
            : null;

        $blmRecap = ($isBlmPublished || $isBlmLive)
            ? $this->resultService->getRecapitulation($blmElection, $activeVotersCount)
            : null;

        $announcementsQuery = Announcement::orderByDesc('id');
        if (Schema::hasColumn('announcements', 'status')) {
            $announcementsQuery->where('status', 'published');
        } elseif (Schema::hasColumn('announcements', 'is_published')) {
            $announcementsQuery->where('is_published', true);
        }
        $announcements = $announcementsQuery->take(6)->get();

        return view('public.portal', compact(
            'activeVotersCount',
            'bemElection',
            'blmElection',
            'bemCandidates',
            'blmCandidates',
            'isBemPublished',
            'isBlmPublished',
            'isBemLive',
            'isBlmLive',
            'bemRecap',
            'blmRecap',
            'announcements'
        ));
    }

    /**
     * Endpoint JSON untuk memperbarui persentase & perolehan suara secara real-time.
     */
    public function liveCount(): JsonResponse
    {
        $activeVotersCount = $this->resultService->getActiveVotersCount();

        $buildPayload = function (string $type): ?array {
            $election = Election::where('type', $type)->latest('id')->first();
            if (!$election) {
                return null;
            }

            $isPublished = $election->status === 'closed' && $election->results_published_at !== null;
            $isLive = $election->status === 'open';

            if (!$isPublished && !$isLive) {
                return null;
            }

            $recap = $this->resultService->getRecapitulation($election, $activeVotersCount);
            if (!$recap) {
                return null;
            }

            return [
                'is_live' => $isLive && !$isPublished,
                'is_published' => $isPublished,
                'total_ballots' => (int) ($recap['totalBallots'] ?? 0),
                'participation_rate' => $recap['participationRate'] ?? 0,
                'updated_at' => now()->translatedFormat('H:i:s') . ' WIB',
                'candidates' => collect($recap['candidates'] ?? [])->map(function ($c) use ($recap) {
                    $votes = (int) ($c->votes_count ?? 0);
                    return [
                        'id' => $c->id,
                        'number' => str_pad((string) $c->candidate_number, 2, '0', STR_PAD_LEFT),
                        'votes' => $votes,
                        'percentage' => (float) ($c->vote_percentage ?? 0),
                        'is_leading' => ((int) ($recap['totalBallots'] ?? 0)) > 0
                            && (($recap['leadingCandidateId'] ?? null) === $c->id),
                    ];
                })->values(),
            ];
        };

        return response()->json([
            'bem' => $buildPayload('bem'),
            'blm' => $buildPayload('blm'),
        ]);
    }
}