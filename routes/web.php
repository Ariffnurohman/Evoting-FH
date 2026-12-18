<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\AuditLogController as AdminAuditLogController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ElectionController as AdminElectionController;
use App\Http\Controllers\Admin\ResultController as AdminResultController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\VoterReRegistrationController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\Committee\BemCandidateController;
use App\Http\Controllers\Committee\BlmCandidateController;
use App\Http\Controllers\Committee\DashboardController as CommitteeDashboardController;
use App\Http\Controllers\Committee\ResultController as CommitteeResultController;
use App\Http\Controllers\PublicPortalController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\VotingController as StudentVotingController;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Route;

Schedule::command('elections:send-reminders')->everyFiveMinutes();
// Portal Publik Pengunjung (Jadwal, Hitung Mundur, Kandidat & Hasil Resmi Setelah Disahkan)
Route::get('/', [PublicPortalController::class, 'index'])->name('home');

// Endpoint AI Chatbot (Diletakkan di luar middleware auth agar bisa diakses dari Portal Publik & Login)
Route::post('/chatbot/ask', [ChatbotController::class, 'ask'])
    ->middleware('throttle:15,1')
    ->name('chatbot.ask');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

    Route::get('/registrasi-ulang', [VoterReRegistrationController::class, 'showRequestForm'])
        ->name('voter.reregister.request');
    Route::post('/registrasi-ulang', [VoterReRegistrationController::class, 'sendOtp'])
        ->middleware('throttle:5,1')
        ->name('voter.reregister.send-otp');

    Route::get('/registrasi-ulang/verifikasi-otp', [VoterReRegistrationController::class, 'showVerifyForm'])
        ->name('voter.reregister.verify.form');
    Route::post('/registrasi-ulang/verifikasi-otp', [VoterReRegistrationController::class, 'verifyOtp'])
        ->middleware('throttle:10,1')
        ->name('voter.reregister.verify-otp');

    Route::get('/registrasi-ulang/buat-password', [VoterReRegistrationController::class, 'showSetPasswordForm'])
        ->name('voter.reregister.password.form');
    Route::post('/registrasi-ulang/buat-password', [VoterReRegistrationController::class, 'completeRegistration'])
        ->name('voter.reregister.complete');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Grup Route Admin
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

            Route::post('/mahasiswa/import-csv', [AdminStudentController::class, 'importCsv'])->name('students.import');
            Route::patch('/mahasiswa/{student}/tetapkan-dpt', [AdminStudentController::class, 'promoteToDpt'])->name('students.promote-dpt');
            Route::post('/mahasiswa/tetapkan-semua-dpt', [AdminStudentController::class, 'finalizeAllDpt'])->name('students.finalize-dpt');

            Route::resource('mahasiswa', AdminStudentController::class)
                ->except(['show'])
                ->parameters(['mahasiswa' => 'student'])
                ->names('students');

            Route::resource('periode', AdminElectionController::class)
                ->except(['show'])
                ->parameters(['periode' => 'election'])
                ->names('elections');
            Route::patch('/periode/{election}/status', [AdminElectionController::class, 'updateStatus'])
                ->name('elections.status');
            Route::patch('/periode/{election}/jadwal', [AdminElectionController::class, 'updateSchedule'])
                ->name('elections.schedule');

            Route::get('/rekapitulasi', [AdminResultController::class, 'index'])->name('results.index');
            Route::post('/rekapitulasi/{election}/publikasikan', [AdminResultController::class, 'publish'])
                ->name('results.publish');
            Route::delete('/rekapitulasi/{election}/publikasikan', [AdminResultController::class, 'unpublish'])
                ->name('results.unpublish');

            Route::resource('pengumuman', AdminAnnouncementController::class)
                ->except(['show'])
                ->parameters(['pengumuman' => 'announcement'])
                ->names('announcements');
            Route::patch('/pengumuman/{announcement}/publikasi', [AdminAnnouncementController::class, 'togglePublish'])
                ->name('announcements.toggle');

            Route::get('/audit-log', [AdminAuditLogController::class, 'index'])->name('audit-logs.index');

            Route::get('/elections/{election}/pleno', [AdminElectionController::class, 'pleno'])
                ->name('elections.pleno');
            Route::post('/elections/{election}/publish-pleno', [AdminElectionController::class, 'publishPleno'])
                ->name('elections.publish-pleno');
            Route::post('/elections/{election}/unpublish-pleno', [AdminElectionController::class, 'unpublishPleno'])
                ->name('elections.unpublish-pleno');
        });

    // Grup Route Panitia
    Route::prefix('panitia')
        ->name('committee.')
        ->middleware('role:committee')
        ->group(function () {
            Route::get('/dashboard', [CommitteeDashboardController::class, 'index'])->name('dashboard');

            Route::prefix('kandidat-bem')
                ->name('bem.candidates.')
                ->group(function () {
                    Route::get('/', [BemCandidateController::class, 'index'])->name('index');
                    Route::get('/tambah', [BemCandidateController::class, 'create'])->name('create');
                    Route::post('/', [BemCandidateController::class, 'store'])->name('store');
                    Route::get('/{candidate}/edit', [BemCandidateController::class, 'edit'])->name('edit');
                    Route::put('/{candidate}', [BemCandidateController::class, 'update'])->name('update');
                    Route::patch('/{candidate}/verifikasi', [BemCandidateController::class, 'toggleVerification'])->name('verify');
                    Route::delete('/{candidate}', [BemCandidateController::class, 'destroy'])->name('destroy');
                });

            Route::prefix('kandidat-blm')
                ->name('blm.candidates.')
                ->group(function () {
                    Route::get('/', [BlmCandidateController::class, 'index'])->name('index');
                    Route::get('/tambah', [BlmCandidateController::class, 'create'])->name('create');
                    Route::post('/', [BlmCandidateController::class, 'store'])->name('store');
                    Route::get('/{candidate}/edit', [BlmCandidateController::class, 'edit'])->name('edit');
                    Route::put('/{candidate}', [BlmCandidateController::class, 'update'])->name('update');
                    Route::patch('/{candidate}/verifikasi', [BlmCandidateController::class, 'toggleVerification'])->name('verify');
                    Route::delete('/{candidate}', [BlmCandidateController::class, 'destroy'])->name('destroy');
                });

            Route::get('/rekapitulasi', [CommitteeResultController::class, 'index'])->name('results.index');
        });

    // Grup Route Mahasiswa
    Route::prefix('mahasiswa')
        ->name('student.')
        ->middleware('role:student')
        ->group(function () {
            Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');

            Route::get('/voting/bem', [StudentVotingController::class, 'bemIndex'])->name('voting.bem.index');
            Route::post('/voting/bem', [StudentVotingController::class, 'bemStore'])
                ->middleware('throttle:10,1')
                ->name('voting.bem.store');

            Route::get('/voting/blm', [StudentVotingController::class, 'blmIndex'])->name('voting.blm.index');
            Route::post('/voting/blm', [StudentVotingController::class, 'blmStore'])
                ->middleware('throttle:10,1')
                ->name('voting.blm.store');
        });

    Route::get('/live-count', [PublicPortalController::class, 'liveCount'])
        ->name('public.live-count');
});