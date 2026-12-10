<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\User;
use App\Models\VoterParticipation;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard Admin beserta statistik pemilihan.
     */
    public function index(): View
    {
        // 1. Statistik Mahasiswa & Panitia
        $activeStudentsCount = User::where('role', 'student')
            ->where('is_active', true)
            ->whereHas('student', function ($query) {$query->where('student_status', 'active');
            })
            ->count();

        $totalStudentsCount = User::where('role', 'student')->count();

        $activeCommitteeCount = User::where('role', 'committee')
            ->where('is_active', true)
            ->count();

        // 2. Data Pemilihan Terbaru untuk BEM dan BLM
        $bemElection = Election::where('type', 'bem')->latest('id')->first();$blmElection = Election::where('type', 'blm')->latest('id')->first();

        // 3. Statistik Kandidat BEM & BLM
        $bemTotalCandidates =$bemElection
            ? Candidate::where('election_id', $bemElection->id)->count()
            : 0;

        $bemVerifiedCandidates =$bemElection
            ? Candidate::where('election_id', $bemElection->id)->where('status', 'verified')->count()
            : 0;

        $blmTotalCandidates =$blmElection
            ? Candidate::where('election_id', $blmElection->id)->count()
            : 0;

        $blmVerifiedCandidates =$blmElection
            ? Candidate::where('election_id', $blmElection->id)->where('status', 'verified')->count()
            : 0;

        // 4. Statistik Partisipasi Pemilih BEM
        $bemVotedCount =$bemElection
            ? VoterParticipation::where('election_id', $bemElection->id)->count()
            : 0;
        $bemNotVotedCount = max(0, $activeStudentsCount -$bemVotedCount);
        $bemParticipationRate =$activeStudentsCount > 0
            ? round(($bemVotedCount / $activeStudentsCount) * 100, 1)
            : 0;

        // 5. Statistik Partisipasi Pemilih BLM
        $blmVotedCount =$blmElection
            ? VoterParticipation::where('election_id', $blmElection->id)->count()
            : 0;
        $blmNotVotedCount = max(0, $activeStudentsCount -$blmVotedCount);
        $blmParticipationRate =$activeStudentsCount > 0
            ? round(($blmVotedCount / $activeStudentsCount) * 100, 1)
            : 0;

        // 6. Aktivitas Audit Log Terbaru (Tanpa data pilihan suara)
        $recentLogs = AuditLog::with('user')
            ->latest('id')
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'activeStudentsCount',
            'totalStudentsCount',
            'activeCommitteeCount',
            'bemElection',
            'blmElection',
            'bemTotalCandidates',
            'bemVerifiedCandidates',
            'blmTotalCandidates',
            'blmVerifiedCandidates',
            'bemVotedCount',
            'bemNotVotedCount',
            'bemParticipationRate',
            'blmVotedCount',
            'blmNotVotedCount',
            'blmParticipationRate',
            'recentLogs'
        ));
    }
}