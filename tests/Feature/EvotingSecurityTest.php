<?php

namespace Tests\Feature;

use App\Models\Ballot;
use App\Models\Candidate;
use App\Models\Election;
use App\Models\Student;
use App\Models\User;
use App\Models\VoterParticipation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EvotingSecurityTest extends TestCase
{
    use RefreshDatabase;

    private function createStudentUser(string $nim = '230101', string $studentStatus = 'active', bool $isActive = true): User
    {
        $user = User::forceCreate([
            'name' => 'Mahasiswa ' . $nim,
            'nim' => $nim,
            'email' => $nim . '@student.fh.ac.id',
            'password' => Hash::make('password123'),
            'role' => 'student',
            'is_active' => $isActive,
        ]);

        $studentData = [
            'user_id' => $user->id,
            'study_program' => 'Ilmu Hukum',
            'student_status' => $studentStatus,
            'voter_stage' => 'dpt',
        ];

        if (Schema::hasColumn('students', 'nim')) {
            $studentData['nim'] = $nim;
        }
        if (Schema::hasColumn('students', 'name')) {
            $studentData['name'] = $user->name;
        }
        if (Schema::hasColumn('students', 'faculty')) {
            $studentData['faculty'] = 'Fakultas Hukum';
        }
        if (Schema::hasColumn('students', 'semester')) {
            $studentData['semester'] = 5;
        }
        if (Schema::hasColumn('students', 'angkatan')) {
            $studentData['angkatan'] = 2023;
        }
        if (Schema::hasColumn('students', 'class_year')) {
            $studentData['class_year'] = 2023;
        }

        Student::forceCreate($studentData);

        return $user;
    }

    public function test_role_access_control_prevents_unauthorized_access(): void
    {
        $student = $this->createStudentUser('230102');
        $committee = User::forceCreate([
            'name' => 'Panitia FH',
            'email' => 'panitia@evoting.test',
            'password' => Hash::make('password123'),
            'role' => 'committee',
            'is_active' => true,
        ]);

        // Mahasiswa dilarang masuk halaman Admin dan Panitia
        $this->actingAs($student)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($student)->get('/panitia/dashboard')->assertForbidden();

        // Panitia dilarang masuk halaman Admin dan Bilik Suara Mahasiswa
        $this->actingAs($committee)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($committee)->get('/mahasiswa/dashboard')->assertForbidden();
    }

    public function test_student_can_vote_once_per_election_and_ballot_is_anonymous(): void
    {
        $student = $this->createStudentUser('230103');

        $bemElection = Election::forceCreate([
            'name' => 'Pemilihan BEM 2026/2027',
            'type' => 'bem',
            'academic_year' => '2026/2027',
            'status' => 'open',
        ]);

        $blmElection = Election::forceCreate([
            'name' => 'Pemilihan BLM 2026/2027',
            'type' => 'blm',
            'academic_year' => '2026/2027',
            'status' => 'open',
        ]);

        $bemCandidate = Candidate::forceCreate([
            'election_id' => $bemElection->id,
            'candidate_number' => 1,
            'name' => 'Ketua A & Wakil B',
            'chairman_name' => 'Ketua A',
            'vice_chairman_name' => 'Wakil B',
            'vision' => 'Visi BEM',
            'mission' => 'Misi BEM',
            'status' => 'verified',
        ]);

        $blmCandidate = Candidate::forceCreate([
            'election_id' => $blmElection->id,
            'candidate_number' => 1,
            'name' => 'Calon Legislatif C',
            'vision' => 'Visi BLM',
            'mission' => 'Misi BLM',
            'status' => 'verified',
        ]);

        // 1. Mahasiswa memilih BEM pertama kali -> berhasil
        $this->actingAs($student)
            ->post('/mahasiswa/voting/bem', ['candidate_id' => $bemCandidate->id])
            ->assertRedirect('/mahasiswa/dashboard');

        // 2. Percobaan voting kedua pada BEM -> ditolak
        $this->actingAs($student)
            ->post('/mahasiswa/voting/bem', ['candidate_id' => $bemCandidate->id])
            ->assertSessionHasErrors('vote');

        $this->assertEquals(1, Ballot::where('election_id', $bemElection->id)->count());
        $this->assertEquals(1, VoterParticipation::where('election_id', $bemElection->id)->count());

        // 3. Mahasiswa yang sudah memilih BEM tetap berhak memilih BLM -> berhasil
        $this->actingAs($student)
            ->post('/mahasiswa/voting/blm', ['candidate_id' => $blmCandidate->id])
            ->assertRedirect('/mahasiswa/dashboard');

        $this->assertEquals(1, Ballot::where('election_id', $blmElection->id)->count());

        // 4. Verifikasi struktur tabel ballots tidak menyimpan user_id (anonimitas)
        $this->assertFalse(Schema::hasColumn('ballots', 'user_id'));
    }

    public function test_public_portal_hides_vote_counts_until_closed_and_published(): void
    {
        $election = Election::forceCreate([
            'name' => 'Pemilihan BEM Uji Publikasi',
            'type' => 'bem',
            'academic_year' => '2026/2027',
            'status' => 'open',
            'results_published_at' => null,
        ]);

        Candidate::forceCreate([
            'election_id' => $election->id,
            'candidate_number' => 1,
            'name' => 'Paslon Rahasia',
            'chairman_name' => 'Paslon Rahasia',
            'vice_chairman_name' => 'Wakil Rahasia',
            'vision' => 'Visi',
            'mission' => 'Misi',
            'status' => 'verified',
        ]);

        // Saat status masih OPEN, portal publik tidak boleh menampilkan hasil resmi
        $this->get('/')
            ->assertOk()
            ->assertSee('Hasil Pemilihan BEM Belum Dipublikasikan')
            ->assertDontSee('Sah &amp; Dipublikasikan', false);

        // Setelah status CLOSED dan disahkan, hasil resmi tampil di portal publik
        $election->update([
            'status' => 'closed',
            'results_published_at' => now(),
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Sah &amp; Dipublikasikan', false);
    }
}