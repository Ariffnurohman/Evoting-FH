<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Election;
use App\Services\ElectionResultService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function __construct(
        protected ElectionResultService $resultService
    ) {}

    /**
     * Menampilkan halaman rekapitulasi perolehan suara BEM dan BLM serta kontrol pengesahan.
     */
    public function index(): View
    {
        $activeVotersCount = $this->resultService->getActiveVotersCount();

        $bemElection = Election::where('type', 'bem')->latest('id')->first();
        $blmElection = Election::where('type', 'blm')->latest('id')->first();

        $bemRecap = $this->resultService->getRecapitulation($bemElection, $activeVotersCount);
        $blmRecap = $this->resultService->getRecapitulation($blmElection, $activeVotersCount);

        return view('admin.results.index', compact(
            'activeVotersCount',
            'bemRecap',
            'blmRecap'
        ));
    }

    /**
     * Mengesahkan dan memublikasikan hasil resmi pemilihan ke portal publik & mahasiswa.
     */
    public function publish(Election $election): RedirectResponse
    {
        if ($election->status !== 'closed') {
            return redirect()->route('admin.results.index')
                ->with('error', 'Pengesahan ditolak! Status pemilihan harus ditutup (CLOSED) terlebih dahulu sebelum hasil dapat dipublikasikan.');
        }

        $activeVotersCount = $this->resultService->getActiveVotersCount();
        $recap = $this->resultService->getRecapitulation($election, $activeVotersCount);

        if ($recap['candidates']->isEmpty()) {
            return redirect()->route('admin.results.index')
                ->with('error', 'Pengesahan ditolak karena tidak terdapat kandidat terverifikasi pada pemilihan ini.');
        }

        if (! $recap['isBalanced']) {
            return redirect()->route('admin.results.index')
                ->with('error', 'Pengesahan ditolak! Jumlah surat suara masuk tidak seimbang dengan jumlah kehadiran pemilih.');
        }

        DB::transaction(function () use ($election, $recap) {
            $election->update([
                'results_published_at' => now(),
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'publish_election_results',
                'description' => "Admin mengesahkan dan memublikasikan hasil resmi " . strtoupper($election->type) . " ({$election->name}) dengan total {$recap['totalBallots']} suara sah.",
            ]);
        });

        return redirect()->route('admin.results.index')
            ->with('status', "Hasil resmi {$election->name} telah disahkan dan kini tampil di Portal Publik.");
    }

    /**
     * Mencabut status publikasi hasil pemilihan (jika diperlukan koreksi administratif).
     */
    public function unpublish(Election $election): RedirectResponse
    {
        if ($election->results_published_at === null) {
            return redirect()->route('admin.results.index')
                ->with('error', 'Hasil pemilihan ini belum dipublikasikan.');
        }

        DB::transaction(function () use ($election) {
            $election->update([
                'results_published_at' => null,
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'unpublish_election_results',
                'description' => "Admin mencabut publikasi hasil pemilihan " . strtoupper($election->type) . " ({$election->name}).",
            ]);
        });

        return redirect()->route('admin.results.index')
            ->with('status', "Publikasi hasil {$election->name} berhasil dicabut dari halaman publik.");
    }
}