<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreAnnouncementRequest;
use App\Http\Requests\Admin\UpdateAnnouncementRequest;
use App\Models\Announcement;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    /**
     * Menyesuaikan payload atribut berdasarkan kolom yang tersedia pada tabel announcements.
     */
    private function buildAttributes(array $validated, ?Announcement $existing = null): array
    {
        $isPublished = $validated['status'] === 'published';

        $attributes = [
            'title' => $validated['title'],
            'content' => $validated['content'],
        ];

        if (Schema::hasColumn('announcements', 'user_id') && ! $existing) {
            $attributes['user_id'] = Auth::id();
        }

        if (Schema::hasColumn('announcements', 'image')) {
            if (($validated['image'] ?? null) instanceof UploadedFile) {
                if (! empty($existing?->image)) {
                    Storage::disk('public')->delete($existing->image);
                }
                $attributes['image'] = $validated['image']->store('announcements', 'public');
            } elseif (! empty($validated['remove_image'])) {
                if (! empty($existing?->image)) {
                    Storage::disk('public')->delete($existing->image);
                }
                $attributes['image'] = null;
            } elseif ($existing) {
                $attributes['image'] = $existing->image;
            }
        }

        if (Schema::hasColumn('announcements', 'drive_url')) {
            $driveUrl = $validated['drive_url'] ?? ($existing ? null : null);
            $attributes['drive_url'] = $driveUrl;
        }

        if (Schema::hasColumn('announcements', 'document_label')) {
            $driveUrl = $attributes['drive_url'] ?? ($validated['drive_url'] ?? null);
            $label = $validated['document_label'] ?? null;

            if ($driveUrl && ! $label) {
                $label = 'Dokumen Resmi (Google Drive)';
            } elseif (! $driveUrl) {
                $label = null;
            }

            $attributes['document_label'] = $label;
        }

        if (Schema::hasColumn('announcements', 'status')) {
            $attributes['status'] = $validated['status'];
        }

        if (Schema::hasColumn('announcements', 'is_published')) {
            $attributes['is_published'] = $isPublished;
        }

        if (Schema::hasColumn('announcements', 'published_at')) {
            $attributes['published_at'] = $isPublished
                ? ($existing?->published_at ?? now())
                : null;
        }

        return $attributes;
    }

    /**
     * Menampilkan daftar pengumuman resmi pemilihan.
     */
    public function index(): View
    {
        $announcements = Announcement::with('user')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.announcements.index', compact('announcements'));
    }

    /**
     * Menampilkan formulir pembuatan pengumuman baru.
     */
    public function create(): View
    {
        return view('admin.announcements.create');
    }

    /**
     * Menyimpan pengumuman baru ke database.
     */
    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image');
        }

        DB::transaction(function () use ($validated) {
            $announcement = Announcement::create($this->buildAttributes($validated));

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'create_announcement',
                'description' => "Admin membuat pengumuman \"{$announcement->title}\" (Status: {$validated['status']}).",
            ]);
        });

        return redirect()->route('admin.announcements.index')
            ->with('status', "Pengumuman \"{$validated['title']}\" berhasil disimpan.");
    }

    /**
     * Menampilkan formulir edit pengumuman.
     */
    public function edit(Announcement $announcement): View
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    /**
     * Memperbarui data pengumuman.
     */
    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $validated = $request->validated();
        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image');
        }

        DB::transaction(function () use ($announcement, $validated) {
            $announcement->update($this->buildAttributes($validated, $announcement));

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'update_announcement',
                'description' => "Admin memperbarui pengumuman \"{$announcement->title}\" (Status: {$validated['status']}).",
            ]);
        });

        return redirect()->route('admin.announcements.index')
            ->with('status', "Pengumuman \"{$announcement->title}\" berhasil diperbarui.");
    }

    /**
     * Mengubah status publikasi pengumuman secara cepat (published <-> draft).
     */
    public function togglePublish(Announcement $announcement): RedirectResponse
    {
        $currentlyPublished = ($announcement->status ?? null) === 'published'
            || (bool) ($announcement->is_published ?? false);

        $newStatus = $currentlyPublished ? 'draft' : 'published';

        DB::transaction(function () use ($announcement, $newStatus) {
            $announcement->update($this->buildAttributes([
                'title' => $announcement->title,
                'content' => $announcement->content,
                'drive_url' => $announcement->drive_url,
                'document_label' => $announcement->document_label,
                'status' => $newStatus,
            ], $announcement));

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => $newStatus === 'published' ? 'publish_announcement' : 'unpublish_announcement',
                'description' => "Admin mengubah status pengumuman \"{$announcement->title}\" menjadi {$newStatus}.",
            ]);
        });

        $message = $newStatus === 'published'
            ? "Pengumuman \"{$announcement->title}\" resmi dipublikasikan ke Portal Publik."
            : "Pengumuman \"{$announcement->title}\" ditarik kembali ke status Draft.";

        return redirect()->route('admin.announcements.index')->with('status', $message);
    }

    /**
     * Menghapus pengumuman dari sistem.
     */
    public function destroy(Announcement $announcement): RedirectResponse
    {
        $title = $announcement->title;
        $imagePath = $announcement->image;

        DB::transaction(function () use ($announcement, $title, $imagePath) {
            $announcement->delete();

            if (! empty($imagePath)) {
                Storage::disk('public')->delete($imagePath);
            }

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'delete_announcement',
                'description' => "Admin menghapus pengumuman \"{$title}\".",
            ]);
        });

        return redirect()->route('admin.announcements.index')
            ->with('status', "Pengumuman \"{$title}\" berhasil dihapus.");
    }
}