<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HrApprovalController extends Controller
{
    public function index()
    {
        // Ambil seluruh pendaftaran HR yang masih Pending
        $pendingHrs = DB::table('users as u')
            ->join('roles as r', 'u.role_id', '=', 'r.id')
            ->join('hr_profiles as hp', 'u.id', '=', 'hp.user_id')
            ->join('companies as c', 'hp.company_id', '=', 'c.id')
            ->where('r.nama_role', 'HR')
            ->where('u.status_persetujuan_hr', 'Pending')
            ->select(
                'u.id',
                'u.name',
                'u.email',
                'u.created_at',
                'u.status_akun',
                'u.status_persetujuan_hr',
                'c.nama_perusahaan',
                'c.status_perusahaan'
            )
            ->orderByDesc('u.created_at')
            ->paginate(10);

        return view('admin.hr-approvals.index', compact('pendingHrs'));
    }

    public function show(int $id)
    {
        // Ambil detail pendaftaran HR berdasarkan ID akun
        $hr = DB::table('users as u')
            ->join('roles as r', 'u.role_id', '=', 'r.id')
            ->join('hr_profiles as hp', 'u.id', '=', 'hp.user_id')
            ->join('companies as c', 'hp.company_id', '=', 'c.id')
            ->where('u.id', $id)
            ->where('r.nama_role', 'HR')
            ->where('u.status_persetujuan_hr', 'Pending')
            ->select(
                'u.id',
                'u.name',
                'u.email',
                'u.status_akun',
                'u.status_persetujuan_hr',
                'u.created_at',
                'c.id as company_id',
                'c.nama_perusahaan',
                'c.lokasi_kota',
                'c.industri',
                'c.deskripsi',
                'c.website',
                'c.alamat',
                'c.status_perusahaan'
            )
            ->firstOrFail();

        return view('admin.hr-approvals.show', compact('hr'));
    }

    public function approve(Request $request, int $id)
    {
        DB::transaction(function () use ($request, $id) {

            // 1. Ambil pendaftar HR yang masih Pending.
            $hr = $this->pendingHrForUpdate($id);

            if ($hr->status_akun !== 'Inactive') {
                throw ValidationException::withMessages([
                    'approval' => 'Status akun HR tidak sesuai.',
                ]);
            }

            // 2. Kunci data perusahaan selama proses approval.
            $company = DB::table('companies')
                ->where('id', $hr->company_id)
                ->lockForUpdate()
                ->firstOrFail();

            // 3. Perusahaan belum aktif.
            if ($company->status_perusahaan === 'Inactive') {

                // Jangan aktifkan perusahaan yang sudah
                // terhubung ke akun HR lain.
                $hasOtherHr = DB::table('hr_profiles')
                    ->where('company_id', $company->id)
                    ->where('user_id', '!=', $hr->id)
                    ->exists();

                if ($hasOtherHr) {
                    throw ValidationException::withMessages([
                        'verify_company' =>
                        'Perusahaan terhubung dengan akun HR lain. '
                            . 'Periksa melalui Master Perusahaan.',
                    ]);
                }

                // Admin wajib mengonfirmasi verifikasi perusahaan.
                $request->validate([
                    'verify_company' => ['required', 'accepted'],
                ], [
                    'verify_company.required' =>
                    'Konfirmasi verifikasi perusahaan wajib diisi.',
                    'verify_company.accepted' =>
                    'Verifikasi perusahaan harus dikonfirmasi.',
                ]);

                // 4. Aktifkan perusahaan setelah diverifikasi.
                DB::table('companies')
                    ->where('id', $company->id)
                    ->update([
                        'status_perusahaan' => 'Active',
                        'updated_at' => now(),
                    ]);
            } elseif ($company->status_perusahaan !== 'Active') {

                throw ValidationException::withMessages([
                    'approval' => 'Status perusahaan tidak valid.',
                ]);
            }

            // 5. Setujui dan aktifkan akun HR.
            DB::table('users')
                ->where('id', $hr->id)
                ->where('status_persetujuan_hr', 'Pending')
                ->update([
                    'status_akun' => 'Active',
                    'status_persetujuan_hr' => 'Approved',
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('admin.hr-approvals.index')
            ->with('success', 'Pendaftaran HR berhasil disetujui.');
    }

    public function reject(int $id)
    {
        DB::transaction(function () use ($id) {

            // 1. Ambil pendaftar HR Pending.
            $hr = $this->pendingHrForUpdate($id);

            // 2. Tolak akun dan pastikan tetap Inactive.
            DB::table('users')
                ->where('id', $hr->id)
                ->where('status_persetujuan_hr', 'Pending')
                ->update([
                    'status_akun' => 'Inactive',
                    'status_persetujuan_hr' => 'Rejected',
                    'updated_at' => now(),
                ]);

            // Status perusahaan sengaja tidak diubah.
        });

        return redirect()
            ->route('admin.hr-approvals.index')
            ->with('success', 'Pendaftaran HR berhasil ditolak.');
    }

    // Method bantuan untuk mengambil HR Pending.
    private function pendingHrForUpdate(int $id): object
    {
        return DB::table('users as u')
            ->join('roles as r', 'u.role_id', '=', 'r.id')
            ->join('hr_profiles as hp', 'u.id', '=', 'hp.user_id')
            ->where('u.id', $id)
            ->where('r.nama_role', 'HR')
            ->where('u.status_persetujuan_hr', 'Pending')
            ->select(
                'u.id',
                'u.status_akun',
                'hp.company_id'
            )
            ->lockForUpdate()
            ->firstOrFail();
    }
}
