<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreStudentRequest;
use App\Http\Requests\Admin\UpdateStudentRequest;
use App\Models\AuditLog;
use App\Models\Student;
use App\Models\User;
use App\Models\VoterParticipation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Menampilkan daftar mahasiswa beserta pencarian dan filter status DPS / DPT.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $status = (string) $request->query('status', '');

        $query = User::with('student')
            ->where('role', 'student');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($status === 'dpt' || $status === 'eligible') {
            $query->where('is_active', true)
                ->whereHas('student', function ($q) {
                    $q->where('student_status', 'active')
                        ->where('voter_stage', 'dpt');
                });
        } elseif ($status === 'dps') {
            $query->where('is_active', true)
                ->whereHas('student', function ($q) {
                    $q->where('student_status', 'active')
                        ->where('voter_stage', 'dps');
                });
        } elseif ($status === 'inactive') {
            $query->where(function ($q) {
                $q->where('is_active', false)
                    ->orWhereHas('student', fn ($sq) => $sq->where('student_status', '!=', 'active'));
            });
        }

        $students = $query->orderBy('nim')->paginate(15)->withQueryString();

        $totalStudents = User::where('role', 'student')->count();

        $dptStudents = User::where('role', 'student')
            ->where('is_active', true)
            ->whereHas('student', function ($q) {
                $q->where('student_status', 'active')
                    ->where('voter_stage', 'dpt');
            })
            ->count();

        $dpsStudents = User::where('role', 'student')
            ->where('is_active', true)
            ->whereHas('student', function ($q) {
                $q->where('student_status', 'active')
                    ->where('voter_stage', 'dps');
            })
            ->count();

        // Dipertahankan untuk kompatibilitas tampilan statistik yang sudah ada
        $eligibleStudents = $dptStudents;
        $inactiveStudents = max(0, $totalStudents - ($dptStudents + $dpsStudents));

        return view('admin.students.index', compact(
            'students',
            'search',
            'status',
            'totalStudents',
            'dptStudents',
            'dpsStudents',
            'eligibleStudents',
            'inactiveStudents'
        ));
    }

    /**
     * Menampilkan form tambah mahasiswa baru.
     */
    public function create(): View
    {
        return view('admin.students.create');
    }

    /**
     * Menyimpan data akun dan profil mahasiswa baru.
     */
    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $email = strtolower(trim((string) $validated['email']));

        // Pastikan hanya email kampus resmi UNSIKA yang bisa didaftarkan
        if (!str_ends_with($email, '@student.unsika.ac.id')) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['email' => 'Email wajib menggunakan email kampus resmi (@student.unsika.ac.id).']);
        }

        $validated['email'] = $email;

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'nim' => $validated['nim'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'student',
                'is_active' => $validated['is_active'],
            ]);

            $voterStage = $validated['student_status'] === 'active'
                ? ($validated['voter_stage'] ?? 'dps')
                : 'non_pemilih';

            $student = new Student();
            $student->forceFill([
                'user_id' => $user->id,
                'study_program' => $validated['study_program'],
                'faculty' => $validated['faculty'],
                'phone' => $validated['phone'] ?? null,
                'student_status' => $validated['student_status'],
                'voter_stage' => $voterStage,
            ])->save();

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'create_student',
                'description' => "Admin menambahkan data mahasiswa: {$user->name} (NIM: {$user->nim}) - Status Pemilih: " . strtoupper($voterStage) . '.',
            ]);
        });

        return redirect()->route('admin.students.index')
            ->with('status', "Data mahasiswa {$validated['name']} (NIM: {$validated['nim']}) berhasil ditambahkan.");
    }

    /**
     * Menampilkan form edit data mahasiswa.
     */
    public function edit(User $student): View
    {
        abort_if($student->role !== 'student', 404);

        $student->load('student');

        return view('admin.students.edit', compact('student'));
    }

    /**
     * Memperbarui data akun dan profil mahasiswa.
     */
    public function update(UpdateStudentRequest $request, User $student): RedirectResponse
    {
        abort_if($student->role !== 'student', 404);

        $validated = $request->validated();
        $email = strtolower(trim((string) $validated['email']));

        // Pastikan hanya email kampus resmi UNSIKA yang bisa digunakan
        if (!str_ends_with($email, '@student.unsika.ac.id')) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['email' => 'Email wajib menggunakan email kampus resmi (@student.unsika.ac.id).']);
        }

        $validated['email'] = $email;
        $student->loadMissing('student');

        DB::transaction(function () use ($validated, $student, $request) {
            $userData = [
                'nim' => $validated['nim'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'is_active' => $validated['is_active'],
            ];

            if (!empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $student->update($userData);

            $currentStage = $student->student?->voter_stage;
            $requestedStage = $validated['voter_stage'] ?? $request->input('voter_stage');

            if ($validated['student_status'] !== 'active') {
                $voterStage = 'non_pemilih';
            } elseif (in_array($requestedStage, ['dps', 'dpt', 'non_pemilih'], true)) {
                $voterStage = $requestedStage;
            } else {
                $voterStage = in_array($currentStage, ['dps', 'dpt'], true) ? $currentStage : 'dps';
            }

            $profile = Student::firstOrNew(['user_id' => $student->id]);
            $profile->forceFill([
                'user_id' => $student->id,
                'study_program' => $validated['study_program'],
                'faculty' => $validated['faculty'],
                'phone' => $validated['phone'] ?? null,
                'student_status' => $validated['student_status'],
                'voter_stage' => $voterStage,
            ])->save();

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'update_student',
                'description' => "Admin memperbarui data mahasiswa: {$student->name} (NIM: {$student->nim}) - Status Pemilih: " . strtoupper($voterStage) . '.',
            ]);
        });

        return redirect()->route('admin.students.index')
            ->with('status', "Data mahasiswa {$student->name} (NIM: {$student->nim}) berhasil diperbarui.");
    }

    /**
     * Mengesahkan satu mahasiswa dari DPS menjadi DPT.
     */
    public function promoteToDpt(User $student): RedirectResponse
    {
        abort_if($student->role !== 'student', 404);
        $student->loadMissing('student');

        if (!$student->student || $student->student->student_status !== 'active') {
            return redirect()->route('admin.students.index')
                ->with('error', "Mahasiswa {$student->name} tidak berstatus aktif sehingga tidak dapat ditetapkan ke DPT.");
        }

        DB::transaction(function () use ($student) {
            $student->forceFill(['is_active' => true])->save();
            $student->student->forceFill(['voter_stage' => 'dpt'])->save();

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'promote_dps_to_dpt',
                'description' => "Admin menetapkan mahasiswa {$student->name} (NIM: {$student->nim}) dari DPS ke DPT.",
            ]);
        });

        return redirect()->route('admin.students.index')
            ->with('status', "Mahasiswa {$student->name} (NIM: {$student->nim}) resmi ditetapkan ke DPT.");
    }

    /**
     * Mengesahkan seluruh mahasiswa aktif berstatus DPS menjadi DPT secara massal.
     */
    public function finalizeAllDpt(): RedirectResponse
    {
        $dpsProfiles = Student::with('user')
            ->where('student_status', 'active')
            ->where('voter_stage', 'dps')
            ->whereHas('user', fn ($q) => $q->where('role', 'student'))
            ->get();

        if ($dpsProfiles->isEmpty()) {
            return redirect()->route('admin.students.index')
                ->with('status', 'Tidak ada data DPS aktif yang menunggu penetapan DPT.');
        }

        $count = $dpsProfiles->count();

        DB::transaction(function () use ($dpsProfiles, $count) {
            $userIds = $dpsProfiles->pluck('user_id')->filter()->all();

            Student::whereIn('id', $dpsProfiles->pluck('id'))
                ->update(['voter_stage' => 'dpt']);

            if (!empty($userIds)) {
                User::whereIn('id', $userIds)->update(['is_active' => true]);
            }

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'finalize_all_dpt',
                'description' => "Admin menetapkan {$count} pemilih dari DPS menjadi Daftar Pemilih Tetap (DPT).",
            ]);
        });

        return redirect()->route('admin.students.index')
            ->with('status', "Berhasil menetapkan {$count} pemilih DPS menjadi Daftar Pemilih Tetap (DPT).");
    }

    /**
     * Mengimpor data mahasiswa melalui file CSV
     * (otomatis deteksi delimiter, filter angkatan 23–26, status Aktif, dan email @student.unsika.ac.id).
     */
    public function importCsv(Request $request): RedirectResponse
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:10240'],
        ], [
            'csv_file.required' => 'Pilih file CSV terlebih dahulu.',
            'csv_file.mimes' => 'Format file harus berupa CSV (.csv).',
            'csv_file.max' => 'Ukuran file CSV maksimal 10 MB.',
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $handle = fopen($path, 'r');

        // Deteksi otomatis pemisah kolom CSV (titik koma ';' dari Excel Indonesia atau koma ',')
        $firstLine = fgets($handle);
        $delimiter = ($firstLine !== false && str_contains($firstLine, ';')) ? ';' : ',';
        rewind($handle);

        $header = fgetcsv($handle, 0, $delimiter);

        if (!$header) {
            fclose($handle);

            return redirect()->route('admin.students.index')
                ->with('error', 'File CSV kosong atau tidak terbaca.');
        }

        // Normalisasi header kolom & hapus BOM UTF-8 jika ada
        $header = array_map(
            fn ($col) => strtolower(trim(preg_replace('/^\xEF\xBB\xBF/', '', (string) $col))),
            $header
        );

        // Daftar 2 digit awal NIM/NPM angkatan yang berhak ikut pemilihan (2023–2026)
        $allowedBatches = ['23', '24', '25', '26'];

        // Hash password 1 kali di luar loop agar impor ribuan baris selesai dalam hitungan detik
        $defaultPasswordHash = Hash::make('password');

        $hasNimOnStudents = Schema::hasColumn('students', 'nim');
        $hasNameOnStudents = Schema::hasColumn('students', 'name');
        $hasFaculty = Schema::hasColumn('students', 'faculty');
        $hasSemester = Schema::hasColumn('students', 'semester');
        $hasAngkatan = Schema::hasColumn('students', 'angkatan');
        $hasClassYear = Schema::hasColumn('students', 'class_year');

        $importedCount = 0;
        $skippedBatchCount = 0;
        $skippedInactiveCount = 0;
        $skippedEmailCount = 0;

        DB::transaction(function () use (
            $handle,
            $header,
            $delimiter,
            $allowedBatches,
            $defaultPasswordHash,
            $hasNimOnStudents,
            $hasNameOnStudents,
            $hasFaculty,
            $hasSemester,
            $hasAngkatan,
            $hasClassYear,
            &$importedCount,
            &$skippedBatchCount,
            &$skippedInactiveCount,
            &$skippedEmailCount
        ) {
            while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
                if (count($row) !== count($header)) {
                    continue;
                }

                $data = array_combine($header, array_map('trim', $row));
                $nim = $data['nim'] ?? $data['npm'] ?? null;
                $nama = $data['nama'] ?? null;
                $emailRaw = strtolower(trim((string) ($data['email'] ?? '')));
                $email = $emailRaw !== '' ? $emailRaw : ($nim ? "{$nim}@student.unsika.ac.id" : null);
                $studyProgram = $data['program_studi'] ?? $data['program studi'] ?? 'S1 - Ilmu Hukum';

                if (!$nim || !$nama) {
                    continue;
                }

                // 1. Filter otomatis: hanya angkatan 23, 24, 25, dan 26 (berdasarkan 2 digit pertama NPM/NIM)
                $batchPrefix = substr((string) $nim, 0, 2);
                if (!in_array($batchPrefix, $allowedBatches, true)) {
                    $skippedBatchCount++;
                    continue;
                }

                // 2. Filter otomatis: hanya mahasiswa berstatus Aktif (mendukung 'aktif' atau 'active')
                $rawStatus = strtolower(trim((string) ($data['status_mahasiswa'] ?? $data['status'] ?? 'aktif')));
                $isActiveStudent = in_array($rawStatus, ['aktif', 'active'], true);
                if (!$isActiveStudent) {
                    $skippedInactiveCount++;
                    continue;
                }

                // 3. Filter otomatis: hanya terima email kampus resmi @student.unsika.ac.id
                if (!$email || !str_ends_with($email, '@student.unsika.ac.id')) {
                    $skippedEmailCount++;
                    continue;
                }

                $studentStatus = 'active';
                $voterStage = in_array($data['status_pemilih'] ?? '', ['dps', 'dpt', 'non_pemilih'], true)
                    ? $data['status_pemilih']
                    : 'dps';

                $user = User::firstOrNew(['nim' => $nim]);
                if (!$user->exists) {
                    $user->password = $defaultPasswordHash;
                }

                $user->forceFill([
                    'nim' => $nim,
                    'name' => $nama,
                    'email' => $email,
                    'role' => 'student',
                    'is_active' => true,
                ])->save();

                $angkatanValue = isset($data['angkatan']) && $data['angkatan'] !== ''
                    ? (int) $data['angkatan']
                    : (int) ('20' . $batchPrefix);

                $profileData = [
                    'user_id' => $user->id,
                    'study_program' => $studyProgram,
                    'student_status' => $studentStatus,
                    'voter_stage' => $voterStage,
                ];

                if ($hasNimOnStudents) {
                    $profileData['nim'] = $nim;
                }
                if ($hasNameOnStudents) {
                    $profileData['name'] = $nama;
                }
                if ($hasFaculty) {
                    $profileData['faculty'] = 'Fakultas Hukum';
                }
                if ($hasSemester && isset($data['semester'])) {
                    $profileData['semester'] = (int) $data['semester'];
                }
                if ($hasAngkatan) {
                    $profileData['angkatan'] = $angkatanValue;
                }
                if ($hasClassYear) {
                    $profileData['class_year'] = $angkatanValue;
                }

                $profile = Student::firstOrNew(['user_id' => $user->id]);
                $profile->forceFill($profileData)->save();

                $importedCount++;
            }

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'import_students_csv',
                'description' => "Admin mengimpor {$importedCount} data mahasiswa aktif angkatan 23–26 via CSV (dilewati: {$skippedBatchCount} di luar angkatan, {$skippedInactiveCount} tidak aktif, {$skippedEmailCount} email non-UNSIKA).",
            ]);
        });

        fclose($handle);

        return redirect()->route('admin.students.index')
            ->with('status', "Berhasil mengimpor {$importedCount} mahasiswa aktif angkatan 23–26. Dilewati: {$skippedBatchCount} di luar angkatan 23–26, {$skippedInactiveCount} berstatus non-aktif, dan {$skippedEmailCount} email non-UNSIKA.");
    }

    /**
     * Menghapus data mahasiswa (jika belum memiliki riwayat partisipasi voting).
     */
    public function destroy(User $student): RedirectResponse
    {
        abort_if($student->role !== 'student', 404);

        $hasParticipated = VoterParticipation::where('user_id', $student->id)->exists();

        if ($hasParticipated) {
            return redirect()->route('admin.students.index')
                ->with('error', "Mahasiswa {$student->name} (NIM: {$student->nim}) tidak dapat dihapus karena sudah tercatat berpartisipasi dalam pemilihan. Nonaktifkan akunnya jika diperlukan.");
        }

        $studentName = $student->name;
        $studentNim = $student->nim;

        DB::transaction(function () use ($student, $studentName, $studentNim) {
            $student->student()?->delete();
            $student->delete();

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'delete_student',
                'description' => "Admin menghapus data mahasiswa: {$studentName} (NIM: {$studentNim}).",
            ]);
        });

        return redirect()->route('admin.students.index')
            ->with('status', "Data mahasiswa {$studentName} (NIM: {$studentNim}) berhasil dihapus.");
    }
}