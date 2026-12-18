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
     * Menampilkan Portal Publik E-Voting BEM & BLM FH UNSIKA.
     * Sesuai ketetapan KPUM: jumlah suara hanya di dashboard Admin untuk pleno.
     * Portal publik hanya menampilkan persentase jika sudah disahkan/dipublikasikan.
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

        // Tidak dibuka otomatis saat pemilihan berlangsung (hanya di Admin untuk pleno)
        $isBemLive = false;
        $isBlmLive = false;

        $bemRecap = $isBemPublished
            ? $this->resultService->getRecapitulation($bemElection, $activeVotersCount)
            : null;

        $blmRecap = $isBlmPublished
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
     * Endpoint JSON publik: hanya mengirim persentase (tanpa angka suara mentah)
     * dan hanya aktif jika pemilihan sudah disahkan/dipublikasikan oleh Admin.
     */
    public function liveCount(): JsonResponse
    {
        $activeVotersCount = $this->resultService->getActiveVotersCount();

        $buildPayload = function (string $type) use ($activeVotersCount): ?array {
            $election = Election::where('type', $type)->latest('id')->first();
            if (! $election) {
                return null;
            }

            $isPublished = $election->status === 'closed' && $election->results_published_at !== null;
            if (! $isPublished) {
                return null;
            }

            $recap = $this->resultService->getRecapitulation($election, $activeVotersCount);
            if (! $recap) {
                return null;
            }

            return [
                'is_published' => true,
                'participation_rate' => $recap['participationRate'] ?? 0,
                'updated_at' => now()->translatedFormat('H:i:s') . ' WIB',
                'candidates' => collect($recap['candidates'] ?? [])->map(function ($c) use ($recap) {
                    return [
                        'id' => $c->id,
                        'number' => str_pad((string) $c->candidate_number, 2, '0', STR_PAD_LEFT),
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