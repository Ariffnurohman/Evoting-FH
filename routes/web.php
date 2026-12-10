<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Committee\BemCandidateController;
use App\Http\Controllers\Committee\BlmCandidateController;
use App\Http\Controllers\Committee\DashboardController as CommitteeDashboardController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (Auth::check()) {
        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'committee' => redirect()->route('committee.dashboard'),
            'student' => redirect()->route('student.dashboard'),
            default => redirect()->route('login'),
        };
    }

    return redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Grup Route Admin
    Route::prefix('admin')
        ->name('admin.')
        ->middleware('role:admin')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::resource('mahasiswa', AdminStudentController::class)
                ->except(['show'])
                ->parameters(['mahasiswa' => 'student'])
                ->names('students');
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
        });

    // Grup Route Mahasiswa
    Route::prefix('mahasiswa')
        ->name('student.')
        ->middleware('role:student')
        ->group(function () {
            Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        });
});