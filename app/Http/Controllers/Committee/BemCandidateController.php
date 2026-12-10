<?php

namespace App\Http\Controllers\Committee;

use App\Http\Controllers\Controller;
use App\Http\Requests\Committee\StoreBemCandidateRequest;
use App\Http\Requests\Committee\UpdateBemCandidateRequest;
use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\Election;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BemCandidateController extends Controller
{
    /**
     * Mengambil periode pemilihan BEM terbaru beserta status pengunciannya.
     */
    private function getBemElectionContext(): array
    {
        $bemElection = Election::where('type', 'bem')->latest('id')->first();
        $isLocked = $bemElection === null || in_array($bemElection->status, ['open', 'closed'], true);

        return [$bemElection, $isLocked];
    }

    /**
     * Memastikan kandidat benar-benar termasuk dalam pemilihan BEM terbaru.
     */
    private function ensureBelongsToBemElection(Candidate $candidate, ?Election $bemElection): void
    {
        abort_if(! $bemElection || $candidate->election_id !== $bemElection->id, 404);
    }

    /**
     * Menampilkan daftar pasangan calon BEM.
     */
    public function index(): View
    {
        [$bemElection, $isLocked] = $this->getBemElectionContext();

        $candidates = $bemElection
            ? Candidate::where('election_id', $bemElection->id)
                ->orderBy('candidate_number')
                ->get()
            : collect();

        return view('committee.bem.index', compact('bemElection', 'isLocked', 'candidates'));
    }

    /**
     * Menampilkan formulir tambah pasangan calon BEM.
     */
    public function create(): View|RedirectResponse
    {
        [$bemElection, $isLocked] = $this->getBemElectionContext();

        if (! $bemElection) {
            return redirect()->route('committee.bem.candidates.index')
                ->with('error', 'Periode pemilihan BEM belum dibuat oleh Administrator.');
        }

        if ($isLocked) {
            return redirect()->route('committee.bem.candidates.index')
                ->with('error', 'Data kandidat BEM telah dikunci karena pemilihan sedang berlangsung atau sudah ditutup.');
        }

        $nextNumber = (int) Candidate::where('election_id', $bemElection->id)->max('candidate_number') + 1;

        return view('committee.bem.create', compact('bemElection', 'nextNumber'));
    }

    /**
     * Menyimpan pasangan calon BEM baru ke database.
     */
    public function store(StoreBemCandidateRequest $request): RedirectResponse
    {
        [$bemElection, $isLocked] = $this->getBemElectionContext();

        if (! $bemElection || $isLocked) {
            return redirect()->route('committee.bem.candidates.index')
                ->with('error', 'Penambahan kandidat ditolak karena periode pemilihan BEM tidak tersedia atau sudah dikunci.');
        }

        $validated = $request->validated();
        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('candidates/bem', 'public');
        }

        $pairName = "{$validated['chairman_name']} & {$validated['vice_chairman_name']}";

        DB::transaction(function () use ($bemElection, $validated, $photoPath, $pairName) {
            $candidate = Candidate::create([
                'election_id' => $bemElection->id,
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
                'activity' => 'create_bem_candidate',
                'description' => "Panitia menambahkan Paslon BEM No. {$candidate->candidate_number}: {$pairName}.",
            ]);
        });

        return redirect()->route('committee.bem.candidates.index')
            ->with('status', "Pasangan calon BEM No. Urut {$validated['candidate_number']} ({$pairName}) berhasil ditambahkan.");
    }

    /**
     * Menampilkan formulir edit pasangan calon BEM.
     */
    public function edit(Candidate $candidate): View|RedirectResponse
    {
        [$bemElection, $isLocked] = $this->getBemElectionContext();
        $this->ensureBelongsToBemElection($candidate, $bemElection);

        if ($isLocked) {
            return redirect()->route('committee.bem.candidates.index')
                ->with('error', 'Data kandidat BEM tidak dapat diubah karena pemilihan sedang berlangsung atau telah ditutup.');
        }

        return view('committee.bem.edit', compact('bemElection', 'candidate'));
    }

    /**
     * Memperbarui data pasangan calon BEM.
     */
    public function update(UpdateBemCandidateRequest $request, Candidate $candidate): RedirectResponse
    {
        [$bemElection, $isLocked] = $this->getBemElectionContext();
        $this->ensureBelongsToBemElection($candidate, $bemElection);

        if ($isLocked) {
            return redirect()->route('committee.bem.candidates.index')
                ->with('error', 'Perubahan ditolak karena data kandidat BEM sudah dikunci.');
        }

        $validated = $request->validated();
        $photoPath = $candidate->photo;

        if ($request->hasFile('photo')) {
            if ($candidate->photo && Storage::disk('public')->exists($candidate->photo)) {
                Storage::disk('public')->delete($candidate->photo);
            }
            $photoPath = $request->file('photo')->store('candidates/bem', 'public');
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
                'activity' => 'update_bem_candidate',
                'description' => "Panitia memperbarui data Paslon BEM No. {$candidate->candidate_number}: {$pairName}.",
            ]);
        });

        return redirect()->route('committee.bem.candidates.index')
            ->with('status', "Data Pasangan Calon BEM No. Urut {$validated['candidate_number']} berhasil diperbarui.");
    }

    /**
     * Mengubah status verifikasi pasangan calon BEM (verified <-> pending).
     */
    public function toggleVerification(Candidate $candidate): RedirectResponse
    {
        [$bemElection, $isLocked] = $this->getBemElectionContext();
        $this->ensureBelongsToBemElection($candidate, $bemElection);

        if ($isLocked) {
            return redirect()->route('committee.bem.candidates.index')
                ->with('error', 'Status verifikasi tidak dapat diubah karena pemilihan sudah dibuka atau ditutup.');
        }

        $newStatus = $candidate->status === 'verified' ? 'pending' : 'verified';
        $actionLabel = $newStatus === 'verified' ? 'memverifikasi' : 'membatalkan verifikasi';

        DB::transaction(function () use ($candidate, $newStatus, $actionLabel) {
            $candidate->update(['status' => $newStatus]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => $newStatus === 'verified' ? 'verify_bem_candidate' : 'unverify_bem_candidate',
                'description' => "Panitia {$actionLabel} Paslon BEM No. {$candidate->candidate_number}: {$candidate->name}.",
            ]);
        });

        $statusMessage = $newStatus === 'verified'
            ? "Paslon BEM No. Urut {$candidate->candidate_number} resmi diverifikasi dan siap tampil di bilik suara."
            : "Verifikasi Paslon BEM No. Urut {$candidate->candidate_number} dibatalkan (status: Menunggu Verifikasi).";

        return redirect()->route('committee.bem.candidates.index')
            ->with('status', $statusMessage);
    }

    /**
     * Menghapus pasangan calon BEM (hanya sebelum pemilihan dibuka).
     */
    public function destroy(Candidate $candidate): RedirectResponse
    {
        [$bemElection, $isLocked] = $this->getBemElectionContext();
        $this->ensureBelongsToBemElection($candidate, $bemElection);

        if ($isLocked) {
            return redirect()->route('committee.bem.candidates.index')
                ->with('error', 'Kandidat tidak dapat dihapus karena pemilihan sedang berlangsung atau telah ditutup.');
        }

        $candidateNumber = $candidate->candidate_number;
        $pairName = $candidate->name;
        $photoPath = $candidate->photo;

        DB::transaction(function () use ($candidate, $candidateNumber, $pairName) {
            $candidate->delete();

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'delete_bem_candidate',
                'description' => "Panitia menghapus Paslon BEM No. {$candidateNumber}: {$pairName}.",
            ]);
        });

        if ($photoPath && Storage::disk('public')->exists($photoPath)) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()->route('committee.bem.candidates.index')
            ->with('status', "Paslon BEM No. Urut {$candidateNumber} ({$pairName}) berhasil dihapus.");
    }
}