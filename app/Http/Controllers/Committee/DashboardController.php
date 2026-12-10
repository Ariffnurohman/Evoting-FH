<?php

namespace App\Http\Controllers\Committee;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;
use App\Models\VoterParticipation;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard Panitia.
     */
    public function index(): View
    {
        // 1. Total Mahasiswa Aktif yang Berhak Memilih
        $activeStudentsCount = User::where('role', 'student')
            ->where('is_active', true)
            ->whereHas('student', function ($query) {$query->where('student_status', 'active');
            })
            ->count();

        // 2. Periode Pemilihan BEM & BLM Terbaru
        $bemElection = Election::where('type', 'bem')->latest('id')->first();$blmElection = Election::where('type', 'blm')->latest('id')->first();

        // 3. Statistik & Daftar Ringkas Kandidat BEM
        $bemCandidates =$bemElection
            ? Candidate::where('election_id', $bemElection->id)
                ->orderBy('candidate_number')
                ->get()
            : collect();

        $bemTotalCandidates = $bemCandidates->count();$bemVerifiedCandidates = $bemCandidates->where('status', 'verified')->count();$bemPendingCandidates = $bemTotalCandidates -$bemVerifiedCandidates;

        // 4. Statistik & Daftar Ringkas Kandidat BLM
        $blmCandidates =$blmElection
            ? Candidate::where('election_id', $blmElection->id)
                ->orderBy('candidate_number')
                ->get()
            : collect();

        $blmTotalCandidates = $blmCandidates->count();$blmVerifiedCandidates = $blmCandidates->where('status', 'verified')->count();$blmPendingCandidates = $blmTotalCandidates -$blmVerifiedCandidates;

        // 5. Monitoring Partisipasi Pemilih BEM (Agregat, tanpa pilihan suara)
        $bemVotedCount =$bemElection
            ? VoterParticipation::where('election_id', $bemElection->id)->count()
            : 0;
        $bemNotVotedCount = max(0, $activeStudentsCount -$bemVotedCount);
        $bemParticipationRate =$activeStudentsCount > 0
            ? round(($bemVotedCount / $activeStudentsCount) * 100, 1)
            : 0;

        // 6. Monitoring Partisipasi Pemilih BLM (Agregat, tanpa pilihan suara)
        $blmVotedCount =$blmElection
            ? VoterParticipation::where('election_id', $blmElection->id)->count()
            : 0;
        $blmNotVotedCount = max(0, $activeStudentsCount -$blmVotedCount);
        $blmParticipationRate =$activeStudentsCount > 0
            ? round(($blmVotedCount / $activeStudentsCount) * 100, 1)
            : 0;

        // 7. Pengumuman Pemilihan Terbaru
        $announcements = Announcement::where('is_published', true)
            ->latest('id')
            ->take(3)
            ->get();

        return view('committee.dashboard', compact(
            'activeStudentsCount',
            'bemElection',
            'blmElection',
            'bemCandidates',
            'bemTotalCandidates',
            'bemVerifiedCandidates',
            'bemPendingCandidates',
            'blmCandidates',
            'blmTotalCandidates',
            'blmVerifiedCandidates',
            'blmPendingCandidates',
            'bemVotedCount',
            'bemNotVotedCount',
            'bemParticipationRate',
            'blmVotedCount',
            'blmNotVotedCount',
            'blmParticipationRate',
            'announcements'
        ));
    }
}