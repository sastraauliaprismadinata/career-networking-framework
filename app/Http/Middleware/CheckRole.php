<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // 1. Ambil pengguna yang sedang login
        $user = $request->user();

        // 2. Jika belum login, arahkan ke Login
        if (!$user) {
            return redirect()->route('login');
        }

        // 3. Ambil nama role dari relasi users -> roles
        $userRole = $user->role?->nama_role;

        // 4. Periksa apakah role diizinkan
        if (!in_array($userRole, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        // 5. Jika sesuai, lanjutkan request
        return $next($request);
    }
}
