<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\VoterParticipation;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman utama Dashboard Mahasiswa.
     */
    public function index(): View
    {
        $user = Auth::user()->load('student');

        // 1. Data Periode Pemilihan BEM & BLM Terbaru
        $bemElection = Election::where('type', 'bem')->latest('id')->first();$blmElection = Election::where('type', 'blm')->latest('id')->first();

        // 2. Status Partisipasi Mahasiswa (Hanya cek sudah/belum memilih, tanpa data pilihan)
        $bemParticipation =$bemElection
            ? VoterParticipation::where('user_id', $user->id)
                ->where('election_id', $bemElection->id)
                ->first()
            : null;

        $blmParticipation =$blmElection
            ? VoterParticipation::where('user_id', $user->id)
                ->where('election_id', $blmElection->id)
                ->first()
            : null;

        // 3. Daftar Kandidat Terverifikasi Saja (Belum diverifikasi dilarang tampil)
        $bemCandidates =$bemElection
            ? Candidate::where('election_id', $bemElection->id)
                ->where('status', 'verified')
                ->orderBy('candidate_number')
                ->get()
            : collect();

        $blmCandidates =$blmElection
            ? Candidate::where('election_id', $blmElection->id)
                ->where('status', 'verified')
                ->orderBy('candidate_number')
                ->get()
            : collect();

        // 4. Pengumuman Resmi yang Dipublikasikan
        $announcements = Announcement::where('is_published', true)
            ->latest('id')
            ->take(4)
            ->get();

        return view('student.dashboard', compact(
            'user',
            'bemElection',
            'blmElection',
            'bemParticipation',
            'blmParticipation',
            'bemCandidates',
            'blmCandidates',
            'announcements'
        ));
    }
}