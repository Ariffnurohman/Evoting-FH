<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Candidate;
use App\Models\Election;
use App\Services\ElectionResultService;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class PublicPortalController extends Controller
{
    public function __construct(
        protected ElectionResultService $resultService
    ) {}

    /**
     * Menampilkan Portal Publik E-Voting BEM & BLM Fakultas Hukum.
     * Hasil perolehan suara HANYA dimuat dan ditampilkan jika pemilihan sudah closed & disahkan.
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
            'bemRecap',
            'blmRecap',
            'announcements'
        ));
    }
}