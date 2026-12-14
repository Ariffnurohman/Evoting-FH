<?php

namespace App\Http\Controllers\Committee;

use App\Http\Controllers\Controller;
use App\Http\Requests\Committee\StoreBlmCandidateRequest;
use App\Http\Requests\Committee\UpdateBlmCandidateRequest;
use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\Election;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BlmCandidateController extends Controller
{
    /**
     * Mengambil periode pemilihan BLM terbaru beserta status pengunciannya.
     */
    private function getBlmElectionContext(): array
    {
        $blmElection = Election::where('type', 'blm')->latest('id')->first();
        $isLocked = $blmElection === null || in_array($blmElection->status, ['open', 'closed'], true);

        return [$blmElection, $isLocked];
    }

    /**
     * Memastikan kandidat benar-benar termasuk dalam pemilihan BLM terbaru.
     */
    private function ensureBelongsToBlmElection(Candidate $candidate, ?Election $blmElection): void
    {
        abort_if(! $blmElection || $candidate->election_id !== $blmElection->id, 404);
    }

    /**
     * Menampilkan daftar pasangan calon Ketua & Wakil Ketua BLM.
     */
    public function index(): View
    {
        [$blmElection, $isLocked] = $this->getBlmElectionContext();

        $candidates = $blmElection
            ? Candidate::where('election_id', $blmElection->id)
                ->orderBy('candidate_number')
                ->get()
            : collect();

        return view('committee.blm.index', compact('blmElection', 'isLocked', 'candidates'));
    }

    /**
     * Menampilkan formulir tambah pasangan calon Ketua & Wakil Ketua BLM.
     */
    public function create(): View|RedirectResponse
    {
        [$blmElection, $isLocked] = $this->getBlmElectionContext();

        if (! $blmElection) {
            return redirect()->route('committee.blm.candidates.index')
                ->with('error', 'Periode pemilihan BLM belum dibuat oleh Administrator.');
        }

        if ($isLocked) {
            return redirect()->route('committee.blm.candidates.index')
                ->with('error', 'Data kandidat BLM telah dikunci karena pemilihan sedang berlangsung atau sudah ditutup.');
        }

        $nextNumber = (int) Candidate::where('election_id', $blmElection->id)->max('candidate_number') + 1;

        return view('committee.blm.create', compact('blmElection', 'nextNumber'));
    }

    /**
     * Menyimpan pasangan calon Ketua & Wakil Ketua BLM baru ke database.
     */
    public function store(StoreBlmCandidateRequest $request): RedirectResponse
    {
        [$blmElection, $isLocked] = $this->getBlmElectionContext();

        if (! $blmElection || $isLocked) {
            return redirect()->route('committee.blm.candidates.index')
                ->with('error', 'Penambahan kandidat ditolak karena periode pemilihan BLM tidak tersedia atau sudah dikunci.');
        }

        $validated = $request->validated();
        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('candidates/blm', 'public');
        }

        $pairName = "{$validated['chairman_name']} & {$validated['vice_chairman_name']}";

        DB::transaction(function () use ($blmElection, $validated, $photoPath, $pairName) {
            $candidate = Candidate::create([
                'election_id' => $blmElection->id,
                'candidate_number' => $validated['candidate_number'],
                'name' => $pairName,
                'chairman_name' => $validated['chairman_name'],
                'vice_chairman_name' => $validated['vice_chairman_name'],
                'photo' => $photoPath,
                'vision' => $validated['vision'],
                'mission' => $validated['mission'],
                'status' => 'pending',
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'create_blm_candidate',
                'description' => "Panitia menambahkan Paslon BLM No. {$candidate->candidate_number}: {$pairName}.",
            ]);
        });

        return redirect()->route('committee.blm.candidates.index')
            ->with('status', "Pasangan calon BLM No. Urut {$validated['candidate_number']} ({$pairName}) berhasil ditambahkan.");
    }

    /**
     * Menampilkan formulir edit pasangan calon Ketua & Wakil Ketua BLM.
     */
    public function edit(Candidate $candidate): View|RedirectResponse
    {
        [$blmElection, $isLocked] = $this->getBlmElectionContext();
        $this->ensureBelongsToBlmElection($candidate, $blmElection);

        if ($isLocked) {
            return redirect()->route('committee.blm.candidates.index')
                ->with('error', 'Data kandidat BLM tidak dapat diubah karena pemilihan sedang berlangsung atau telah ditutup.');
        }

        return view('committee.blm.edit', compact('blmElection', 'candidate'));
    }

    /**
     * Memperbarui data pasangan calon Ketua & Wakil Ketua BLM.
     */
    public function update(UpdateBlmCandidateRequest $request, Candidate $candidate): RedirectResponse
    {
        [$blmElection, $isLocked] = $this->getBlmElectionContext();
        $this->ensureBelongsToBlmElection($candidate, $blmElection);

        if ($isLocked) {
            return redirect()->route('committee.blm.candidates.index')
                ->with('error', 'Perubahan ditolak karena data kandidat BLM sudah dikunci.');
        }

        $validated = $request->validated();
        $photoPath = $candidate->photo;

        if ($request->hasFile('photo')) {
            if ($candidate->photo && Storage::disk('public')->exists($candidate->photo)) {
                Storage::disk('public')->delete($candidate->photo);
            }
            $photoPath = $request->file('photo')->store('candidates/blm', 'public');
        }

        $pairName = "{$validated['chairman_name']} & {$validated['vice_chairman_name']}";

        DB::transaction(function () use ($candidate, $validated, $photoPath, $pairName) {
            $candidate->update([
                'candidate_number' => $validated['candidate_number'],
                'name' => $pairName,
                'chairman_name' => $validated['chairman_name'],
                'vice_chairman_name' => $validated['vice_chairman_name'],
                'photo' => $photoPath,
                'vision' => $validated['vision'],
                'mission' => $validated['mission'],
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'update_blm_candidate',
                'description' => "Panitia memperbarui data Paslon BLM No. {$candidate->candidate_number}: {$pairName}.",
            ]);
        });

        return redirect()->route('committee.blm.candidates.index')
            ->with('status', "Data Pasangan Calon BLM No. Urut {$validated['candidate_number']} berhasil diperbarui.");
    }

    /**
     * Mengubah status verifikasi pasangan calon BLM (verified <-> pending).
     */
    public function toggleVerification(Candidate $candidate): RedirectResponse
    {
        [$blmElection, $isLocked] = $this->getBlmElectionContext();
        $this->ensureBelongsToBlmElection($candidate, $blmElection);

        if ($isLocked) {
            return redirect()->route('committee.blm.candidates.index')
                ->with('error', 'Status verifikasi tidak dapat diubah karena pemilihan sudah dibuka atau ditutup.');
        }

        $newStatus = $candidate->status === 'verified' ? 'pending' : 'verified';
        $actionLabel = $newStatus === 'verified' ? 'memverifikasi' : 'membatalkan verifikasi';

        DB::transaction(function () use ($candidate, $newStatus, $actionLabel) {
            $candidate->update(['status' => $newStatus]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => $newStatus === 'verified' ? 'verify_blm_candidate' : 'unverify_blm_candidate',
                'description' => "Panitia {$actionLabel} Paslon BLM No. {$candidate->candidate_number}: {$candidate->name}.",
            ]);
        });

        $statusMessage = $newStatus === 'verified'
            ? "Paslon BLM No. Urut {$candidate->candidate_number} resmi diverifikasi dan siap tampil di bilik suara."
            : "Verifikasi Paslon BLM No. Urut {$candidate->candidate_number} dibatalkan (status: Menunggu Verifikasi).";

        return redirect()->route('committee.blm.candidates.index')
            ->with('status', $statusMessage);
    }

    /**
     * Menghapus pasangan calon BLM (hanya sebelum pemilihan dibuka).
     */
    public function destroy(Candidate $candidate): RedirectResponse
    {
        [$blmElection, $isLocked] = $this->getBlmElectionContext();
        $this->ensureBelongsToBlmElection($candidate, $blmElection);

        if ($isLocked) {
            return redirect()->route('committee.blm.candidates.index')
                ->with('error', 'Kandidat tidak dapat dihapus karena pemilihan sedang berlangsung atau telah ditutup.');
        }

        $candidateNumber = $candidate->candidate_number;
        $pairName = $candidate->name;
        $photoPath = $candidate->photo;

        DB::transaction(function () use ($candidate, $candidateNumber, $pairName) {
            $candidate->delete();

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'delete_blm_candidate',
                'description' => "Panitia menghapus Paslon BLM No. {$candidateNumber}: {$pairName}.",
            ]);
        });

        if ($photoPath && Storage::disk('public')->exists($photoPath)) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()->route('committee.blm.candidates.index')
            ->with('status', "Paslon BLM No. Urut {$candidateNumber} ({$pairName}) berhasil dihapus.");
    }
}