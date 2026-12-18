<?php

namespace App\Http\Controllers\Committee;

use App\Http\Controllers\Controller;
use App\Models\Election;
use App\Services\ElectionResultService;
use Illuminate\View\View;

class ResultController extends Controller
{
    public function __construct(
        protected ElectionResultService $resultService
    ) {}

    /**
     * Menampilkan halaman rekapitulasi hasil pemilihan BEM & BLM untuk Panitia (Read-Only).
     */
    public function index(): View
    {
        $activeVotersCount = $this->resultService->getActiveVotersCount();

        $bemElection = Election::where('type', 'bem')->latest('id')->first();
        $blmElection = Election::where('type', 'blm')->latest('id')->first();

        $bemRecap = $this->resultService->getRecapitulation($bemElection, $activeVotersCount);
        $blmRecap = $this->resultService->getRecapitulation($blmElection, $activeVotersCount);

        return view('committee.results.index', compact(
            'activeVotersCount',
            'bemElection',
            'blmElection',
            'bemRecap',
            'blmRecap'
        ));
    }
}