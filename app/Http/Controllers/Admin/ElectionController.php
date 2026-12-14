<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreElectionRequest;
use App\Http\Requests\Admin\UpdateElectionRequest;
use App\Models\AuditLog;
use App\Models\Election;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ElectionController extends Controller
{
    /**
     * Menampilkan daftar periode dan jadwal pemilihan BEM & BLM.
     */
    public function index(): View
    {
        $elections = Election::withCount(['candidates', 'voterParticipations', 'ballots'])
            ->orderByDesc('id')
            ->get();

        return view('admin.elections.index', compact('elections'));
    }

    /**
     * Menampilkan formulir pembuatan periode pemilihan baru.
     */
    public function create(): View
    {
        return view('admin.elections.create');
    }

    /**
     * Menyimpan periode pemilihan baru ke database.
     */
    public function store(StoreElectionRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $election = Election::create($validated);

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'create_election',
                'description' => "Admin membuat periode pemilihan " . strtoupper($election->type) . ": {$election->name} ({$election->academic_year}) dengan status {$election->status}.",
            ]);
        });

        return redirect()->route('admin.elections.index')
            ->with('status', "Periode pemilihan \"{$validated['name']}\" berhasil dibuat.");
    }

    /**
     * Menampilkan formulir edit periode dan jadwal pemilihan.
     */
    public function edit(Election $election): View
    {
        return view('admin.elections.edit', compact('election'));
    }

    /**
     * Memperbarui data periode dan jadwal pemilihan.
     */
    public function update(UpdateElectionRequest $request, Election $election): RedirectResponse
    {
        $validated = $request->validated();

        if ($election->results_published_at !== null && $validated['status'] !== 'closed') {
            return back()
                ->withInput()
                ->with('error', 'Status pemilihan yang hasilnya sudah disahkan/dipublikasikan tidak dapat dikembalikan ke Draft atau Open. Batalkan publikasi terlebih dahulu jika diperlukan.');
        }

        DB::transaction(function () use ($election, $validated) {
            $election->update($validated);

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'update_election',
                'description' => "Admin memperbarui periode pemilihan " . strtoupper($election->type) . ": {$election->name} (Status: {$election->status}).",
            ]);
        });

        return redirect()->route('admin.elections.index')
            ->with('status', "Periode pemilihan \"{$election->name}\" berhasil diperbarui.");
    }

    /**
     * Mengubah status pelaksanaan pemilihan secara cepat (draft / open / closed).
     */
    public function updateStatus(Request $request, Election $election): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['draft', 'open', 'closed'])],
        ]);

        $newStatus = $validated['status'];

        if ($election->results_published_at !== null && $newStatus !== 'closed') {
            return redirect()->route('admin.elections.index')
                ->with('error', 'Hasil pemilihan sudah dipublikasikan. Cabut publikasi terlebih dahulu sebelum mengubah status kembali.');
        }

        DB::transaction(function () use ($election, $newStatus) {
            $election->update(['status' => $newStatus]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'change_election_status',
                'description' => "Admin mengubah status pemilihan " . strtoupper($election->type) . " ({$election->name}) menjadi {$newStatus}.",
            ]);
        });

        $label = match ($newStatus) {
            'open' => 'DIBUKA (Bilik suara aktif untuk mahasiswa)',
            'closed' => 'DITUTUP (Pemungutan suara dihentikan & siap disahkan)',
            default => 'DRAFT (Tahap persiapan)',
        };

        return redirect()->route('admin.elections.index')
            ->with('status', "Status {$election->name} berhasil diubah menjadi {$label}.");
    }

    /**
     * Menghapus periode pemilihan (hanya jika berstatus draft dan belum memiliki suara).
     */
    public function destroy(Election $election): RedirectResponse
    {
        if ($election->status !== 'draft' || $election->ballots()->exists() || $election->voterParticipations()->exists()) {
            return redirect()->route('admin.elections.index')
                ->with('error', 'Periode pemilihan yang sudah dibuka, ditutup, atau memiliki riwayat suara tidak dapat dihapus.');
        }

        $name = $election->name;
        $type = strtoupper($election->type);

        DB::transaction(function () use ($election, $name, $type) {
            $election->candidates()->delete();
            $election->delete();

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'delete_election',
                'description' => "Admin menghapus periode pemilihan draft {$type}: {$name}.",
            ]);
        });

        return redirect()->route('admin.elections.index')
            ->with('status', "Periode pemilihan \"{$name}\" berhasil dihapus.");
    }
}