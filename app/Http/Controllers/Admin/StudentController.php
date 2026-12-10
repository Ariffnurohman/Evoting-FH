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
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Menampilkan daftar mahasiswa beserta pencarian dan filter status.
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

        if ($status === 'eligible') {
            $query->where('is_active', true)
                ->whereHas('student', fn ($q) => $q->where('student_status', 'active'));
        } elseif ($status === 'inactive') {
            $query->where(function ($q) {
                $q->where('is_active', false)
                    ->orWhereHas('student', fn ($sq) => $sq->where('student_status', '!=', 'active'));
            });
        }

        $students = $query->orderBy('nim')->paginate(10)->withQueryString();

        $totalStudents = User::where('role', 'student')->count();
        $eligibleStudents = User::where('role', 'student')
            ->where('is_active', true)
            ->whereHas('student', fn ($q) => $q->where('student_status', 'active'))
            ->count();
        $inactiveStudents = max(0, $totalStudents - $eligibleStudents);

        return view('admin.students.index', compact(
            'students',
            'search',
            'status',
            'totalStudents',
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

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'nim' => $validated['nim'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'student',
                'is_active' => $validated['is_active'],
            ]);

            Student::create([
                'user_id' => $user->id,
                'study_program' => $validated['study_program'],
                'faculty' => $validated['faculty'],
                'phone' => $validated['phone'],
                'student_status' => $validated['student_status'],
            ]);

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'create_student',
                'description' => "Admin menambahkan data mahasiswa: {$user->name} (NIM: {$user->nim}).",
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

        DB::transaction(function () use ($validated, $student) {
            $userData = [
                'nim' => $validated['nim'],
                'name' => $validated['name'],
                'email' => $validated['email'],
                'is_active' => $validated['is_active'],
            ];

            if (! empty($validated['password'])) {
                $userData['password'] = Hash::make($validated['password']);
            }

            $student->update($userData);

            Student::updateOrCreate(
                ['user_id' => $student->id],
                [
                    'study_program' => $validated['study_program'],
                    'faculty' => $validated['faculty'],
                    'phone' => $validated['phone'],
                    'student_status' => $validated['student_status'],
                ]
            );

            AuditLog::create([
                'user_id' => Auth::id(),
                'activity' => 'update_student',
                'description' => "Admin memperbarui data mahasiswa: {$student->name} (NIM: {$student->nim}).",
            ]);
        });

        return redirect()->route('admin.students.index')
            ->with('status', "Data mahasiswa {$student->name} (NIM: {$student->nim}) berhasil diperbarui.");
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