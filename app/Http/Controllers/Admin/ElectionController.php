<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreElectionRequest;
use App\Http\Requests\Admin\UpdateElectionRequest;
use App\Models\AuditLog;
use App\Models\Election;
use App\Services\ElectionResultService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ElectionController extends Controller
{
    public function __construct(
        protected ElectionResultService $resultService
    ) {}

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

            $startInfo = $election->starts_at ? $election->starts_at->format('d/m/Y H:i') . ' WIB' : 'Belum diatur';
            $endInfo = $election->ends_at ? $election->ends_at->format('d/m/Y H:i') . ' WIB' : 'Belum diatur';

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'create_election',
                'description' => "Admin membuat periode pemilihan " . strtoupper($election->type) . ": {$election->name} ({$election->academic_year}) | Status: {$election->status} | Jadwal: {$startInfo} s/d {$endInfo}.",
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

            $startInfo = $election->starts_at ? $election->starts_at->format('d/m/Y H:i') . ' WIB' : 'Belum diatur';
            $endInfo = $election->ends_at ? $election->ends_at->format('d/m/Y H:i') . ' WIB' : 'Belum diatur';

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'update_election',
                'description' => "Admin memperbarui periode/jadwal " . strtoupper($election->type) . ": {$election->name} | Status: {$election->status} | Jadwal: {$startInfo} s/d {$endInfo}.",
            ]);
        });

        return redirect()->route('admin.elections.index')
            ->with('status', "Periode dan jadwal pemilihan \"{$election->name}\" berhasil diperbarui.");
    }

    /**
     * Memperbarui jadwal mulai & selesai pemilihan secara cepat (untuk hitung mundur Portal Publik).
     */
    public function updateSchedule(Request $request, Election $election): RedirectResponse
    {
        if ($election->results_published_at !== null) {
            return redirect()->route('admin.elections.index')
                ->with('error', 'Jadwal tidak dapat diubah karena hasil pemilihan sudah disahkan dan dipublikasikan.');
        }

        $validated = $request->validate([
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after:starts_at'],
        ], [
            'ends_at.after' => 'Waktu penutupan pemilihan harus lebih akhir daripada waktu mulai pemilihan.',
        ]);

        DB::transaction(function () use ($election, $validated) {
            $election->update([
                'starts_at' => $validated['starts_at'] ?? null,
                'ends_at' => $validated['ends_at'] ?? null,
            ]);

            $startInfo = $election->starts_at ? $election->starts_at->format('d/m/Y H:i') . ' WIB' : 'Belum diatur';
            $endInfo = $election->ends_at ? $election->ends_at->format('d/m/Y H:i') . ' WIB' : 'Belum diatur';

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'update_election_schedule',
                'description' => "Admin mengubah jadwal " . strtoupper($election->type) . " ({$election->name}) menjadi {$startInfo} s/d {$endInfo}.",
            ]);
        });

        return redirect()->route('admin.elections.index')
            ->with('status', "Jadwal pemilihan \"{$election->name}\" berhasil diperbarui.");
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

        $isScheduledFuture = $newStatus === 'open'
            && $election->starts_at !== null
            && Carbon::now()->lt($election->starts_at);

        $label = match (true) {
            $isScheduledFuture => 'TERJADWAL (Hitung mundur menuju waktu mulai tampil di Portal Publik)',
            $newStatus === 'open' => 'DIBUKA (Bilik suara aktif untuk mahasiswa)',
            $newStatus === 'closed' => 'DITUTUP (Pemungutan suara dihentikan & siap disahkan)',
            default => 'DRAFT (Tahap persiapan)',
        };

        return redirect()->route('admin.elections.index')
            ->with('status', "Status {$election->name} berhasil diubah menjadi {$label}.");
    }

    /**
     * Halaman rekapitulasi pleno Admin (menampilkan jumlah suara + persentase).
     */
    public function pleno(Election $election): View
    {
        $activeVotersCount = $this->resultService->getActiveVotersCount();
        $recap = $this->resultService->getRecapitulation($election, $activeVotersCount);

        return view('admin.elections.pleno', compact('election', 'recap', 'activeVotersCount'));
    }

    /**
     * Mengesahkan hasil pleno agar persentase tampil di portal publik.
     */
    public function publishPleno(Election $election): RedirectResponse
    {
        if ($election->status !== 'closed') {
            return back()->with('error', 'Pemilihan harus ditutup (Closed) terlebih dahulu sebelum hasil pleno disahkan.');
        }

        DB::transaction(function () use ($election) {
            $election->update([
                'results_published_at' => $election->results_published_at ?? now(),
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'publish_pleno_results',
                'description' => "Admin mengesahkan hasil pleno pemilihan " . strtoupper($election->type) . ": {$election->name}.",
            ]);
        });

        return back()->with('status', "Hasil pleno \"{$election->name}\" resmi disahkan. Persentase kini tampil di Portal Publik.");
    }

    /**
     * Menarik kembali publikasi hasil pleno (hanya jika diperlukan koreksi).
     */
    public function unpublishPleno(Election $election): RedirectResponse
    {
        DB::transaction(function () use ($election) {
            $election->update([
                'results_published_at' => null,
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'unpublish_pleno_results',
                'description' => "Admin menarik kembali publikasi hasil pleno pemilihan " . strtoupper($election->type) . ": {$election->name}.",
            ]);
        });

        return back()->with('status', "Publikasi hasil pleno \"{$election->name}\" berhasil ditarik kembali.");
    }

    /**
     * Menghapus periode pemilihan beserta jadwal dan seluruh relasi datanya.
     */
    public function destroy(Election $election): RedirectResponse
    {
        $name = $election->name;
        $type = strtoupper($election->type);
        $status = $election->status;

        DB::transaction(function () use ($election, $name, $type, $status) {
            // Hapus data turunan terlebih dahulu agar tidak terkena error foreign key constraint
            $election->ballots()->delete();
            $election->voterParticipations()->delete();
            $election->candidates()->delete();
            $election->delete();

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'delete_election',
                'description' => "Admin menghapus periode pemilihan {$type}: {$name} (Status sebelumnya: {$status}) beserta jadwal dan data terkait.",
            ]);
        });

        return redirect()->route('admin.elections.index')
            ->with('status', "Periode pemilihan \"{$name}\" beserta jadwalnya berhasil dihapus.");
    }
}