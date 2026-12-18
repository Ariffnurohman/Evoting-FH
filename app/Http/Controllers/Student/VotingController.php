<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\StoreBemVoteRequest;
use App\Http\Requests\Student\StoreBlmVoteRequest;
use App\Models\Candidate;
use App\Models\Election;
use App\Services\VotingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VotingController extends Controller
{
    public function __construct(
        protected VotingService $votingService
    ) {}

    /**
     * Menampilkan bilik suara elektronik Pemilihan Ketua & Wakil Ketua BEM.
     */
    public function bemIndex(): View|RedirectResponse
    {
        $user = Auth::user()->load('student');
        $bemElection = Election::where('type', 'bem')->latest('id')->first();

        if (! $bemElection) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Periode pemilihan Ketua & Wakil Ketua BEM belum tersedia.');
        }

        if ($this->votingService->hasVoted($user, $bemElection)) {
            return redirect()->route('student.dashboard')
                ->with('status', 'Anda sudah menggunakan hak pilih pada Pemilihan Ketua & Wakil Ketua BEM.');
        }

        if (! $this->votingService->isElectionOpen($bemElection)) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Bilik suara BEM saat ini belum dibuka atau jadwal voting telah berakhir.');
        }

        $candidates = Candidate::where('election_id', $bemElection->id)
            ->where('status', 'verified')
            ->orderBy('candidate_number')
            ->get();

        // Kotak Kosong aktif otomatis jika pasangan calon BEM terverifikasi < 2
        $showBlankBallot = $candidates->count() < 2;

        if ($candidates->isEmpty() && ! $showBlankBallot) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Belum ada pasangan calon BEM terverifikasi yang dapat dipilih.');
        }

        return view('student.voting.bem', compact('user', 'bemElection', 'candidates', 'showBlankBallot'));
    }

    /**
     * Memproses pengiriman surat suara Pemilihan Ketua & Wakil Ketua BEM.
     */
    public function bemStore(StoreBemVoteRequest $request): RedirectResponse
    {
        $user = Auth::user();
        $bemElection = Election::where('type', 'bem')->latest('id')->first();

        if (! $bemElection) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Periode pemilihan Ketua & Wakil Ketua BEM tidak ditemukan.');
        }

        $selection = $request->validated('candidate_id');
        $isBlankVote = $selection === 'blank';

        $verifiedCount = Candidate::where('election_id', $bemElection->id)
            ->where('status', 'verified')
            ->count();

        if ($isBlankVote && $verifiedCount >= 2) {
            return back()
                ->withInput()
                ->with('error', 'Opsi Kotak Kosong tidak berlaku karena pasangan calon BEM terverifikasi sudah berjumlah 2 atau lebih.');
        }

        if (! $isBlankVote) {
            $isValidCandidate = Candidate::where('election_id', $bemElection->id)
                ->where('status', 'verified')
                ->where('id', (int) $selection)
                ->exists();

            if (! $isValidCandidate) {
                return back()
                    ->withInput()
                    ->with('error', 'Pilihan pasangan calon BEM tidak valid atau belum terverifikasi.');
            }
        }

        $this->votingService->castVote(
            user: $user,
            election: $bemElection,
            candidateId: $isBlankVote ? null : (int) $selection,
            isBlankVote: $isBlankVote
        );

        $message = $isBlankVote
            ? 'Terima kasih! Suara Kotak Kosong Anda pada Pemilihan Ketua & Wakil Ketua BEM telah berhasil direkam secara rahasia.'
            : 'Terima kasih! Suara Anda pada Pemilihan Ketua & Wakil Ketua BEM telah berhasil direkam secara rahasia.';

        return redirect()->route('student.dashboard')->with('status', $message);
    }

    /**
     * Menampilkan bilik suara elektronik Pemilihan Anggota BLM.
     */
    public function blmIndex(): View|RedirectResponse
    {
        $user = Auth::user()->load('student');
        $blmElection = Election::where('type', 'blm')->latest('id')->first();

        if (! $blmElection) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Periode pemilihan Anggota BLM belum tersedia.');
        }

        if ($this->votingService->hasVoted($user, $blmElection)) {
            return redirect()->route('student.dashboard')
                ->with('status', 'Anda sudah menggunakan hak pilih pada Pemilihan Anggota BLM.');
        }

        if (! $this->votingService->isElectionOpen($blmElection)) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Bilik suara BLM saat ini belum dibuka atau jadwal voting telah berakhir.');
        }

        $candidates = Candidate::where('election_id', $blmElection->id)
            ->where('status', 'verified')
            ->orderBy('candidate_number')
            ->get();

        if ($candidates->isEmpty()) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Belum ada calon anggota BLM terverifikasi yang dapat dipilih.');
        }

        return view('student.voting.blm', compact('user', 'blmElection', 'candidates'));
    }

    /**
     * Memproses pengiriman surat suara Pemilihan Anggota BLM.
     */
    public function blmStore(StoreBlmVoteRequest $request): RedirectResponse
    {
        $user = Auth::user();
        $blmElection = Election::where('type', 'blm')->latest('id')->first();

        if (! $blmElection) {
            return redirect()->route('student.dashboard')
                ->with('error', 'Periode pemilihan Anggota BLM tidak ditemukan.');
        }

        $this->votingService->castVote(
            user: $user,
            election: $blmElection,
            candidateId: (int) $request->validated('candidate_id'),
            isBlankVote: false
        );

        return redirect()->route('student.dashboard')
            ->with('status', 'Terima kasih! Suara Anda pada Pemilihan Anggota BLM telah berhasil direkam secara rahasia.');
    }
}