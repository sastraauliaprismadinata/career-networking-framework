<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureActiveAccount
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Ambil pengguna yang login
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        // 2. Ambil nama role
        $role = $user->role?->nama_role;

        // 3. Pastikan role valid
        $validRole = in_array(
            $role,
            ['Admin', 'Student', 'HR'],
            true
        );

        // 4. Semua akun wajib aktif
        $isActive = $user->status_akun === 'Active';

        // 5. HR wajib mendapat persetujuan Admin
        $hrApproved = $role !== 'HR'
            || $user->status_persetujuan_hr === 'Approved';

        // 6. Tolak akun yang tidak memenuhi syarat
        if (!$validRole || !$isActive || !$hrApproved) {

            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Akun tidak aktif atau belum disetujui Admin.',
                ]);
        }

        // 7. Akun valid, lanjutkan request
        return $next($request);
    }
}
