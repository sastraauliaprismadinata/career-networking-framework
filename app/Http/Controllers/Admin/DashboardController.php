<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard.index', [
            'accounts'    => $this->section(fn () => $this->accountOverview()),
            'masterData'  => $this->section(fn () => $this->masterDataOverview()),
            'invitations' => $this->section(fn () => DB::table('interview_invitations')->count()),
        ]);
    }

    /**
     * Menjalankan satu bagian dashboard. Jika gagal, bagian itu ditandai error
     * dan bagian lain tetap tampil. Error dicatat di storage/logs/laravel.log.
     */
    private function section(callable $loader): array
    {
        try {
            return ['error' => false, 'data' => $loader()];
        } catch (\Throwable $e) {
            report($e);

            return ['error' => true, 'data' => null];
        }
    }

    /**
     * Akun aktif per role, memakai definisi yang sama dengan EnsureActiveAccount:
     * - semua akun: status_akun = 'Active'
     * - HR: wajib juga status_persetujuan_hr = 'Approved'
     */
    private function accountOverview(): array
    {
        $totals = DB::table('users')
            ->join('roles', 'roles.id', '=', 'users.role_id')
            ->where('users.status_akun', 'Active')
            ->where(function ($q) {
                $q->where('roles.nama_role', 'Student')
                    ->orWhere(function ($q) {
                        $q->where('roles.nama_role', 'HR')
                            ->where('users.status_persetujuan_hr', 'Approved');
                    });
            })
            ->select('roles.nama_role', DB::raw('COUNT(*) as total'))
            ->groupBy('roles.nama_role')
            ->pluck('total', 'nama_role');

        return [
            'students' => (int) ($totals['Student'] ?? 0),
            'hr'       => (int) ($totals['HR'] ?? 0),
        ];
    }

    private function masterDataOverview(): array
    {
        return [
            'skills'     => DB::table('skills')->count(),
            'categories' => DB::table('experience_categories')->count(),
            'companies'  => DB::table('companies')->count(),
        ];
    }
}
