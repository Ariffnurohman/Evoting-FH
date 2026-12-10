<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Memeriksa autentikasi, status aktif akun, dan kesesuaian role pengguna.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Pastikan akun masih dalam status aktif
        if (! $user->is_active) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'login' => 'Sesi dihentikan karena akun Anda telah dinonaktifkan.',
            ]);
        }

        // Khusus mahasiswa, pastikan status kemahasiswaan masih aktif
        if ($user->role === 'student') {
            $user->loadMissing('student');

            if (! $user->student || $user->student->student_status !== 'active') {
                Auth::guard('web')->logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->withErrors([
                    'login' => 'Sesi dihentikan karena status kemahasiswaan Anda tidak aktif.',
                ]);
            }
        }

        // Periksa kecocokan role pengguna dengan role yang diizinkan pada route
        if (! in_array($user->role, $roles, true)) {
            AuditLog::create([
                'user_id' => $user->id,
                'activity' => 'unauthorized_access',
                'description' => "Pengguna {$user->name} ({$user->role}) mencoba mengakses halaman terlarang: {$request->path()}",
            ]);

            abort(403, 'Anda tidak memiliki hak akses untuk membuka halaman ini.');
        }

        return $next($request);
    }
}