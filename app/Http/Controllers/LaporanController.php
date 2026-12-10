<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    /**
     * Menampilkan laporan rekapitulasi talenta per keahlian dan proses rekrutmen per perusahaan
     * menggunakan Query Builder (join, groupBy, dan fungsi agregat).
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Validasi role langsung di controller (Hanya Admin dan HR yang diizinkan)
        $roleName = DB::table('roles')
            ->where('id', $user->role_id)
            ->value('nama_role');

        if (!in_array($roleName, ['Admin', 'HR'])) {
            abort(403, 'Akses ditolak. Halaman ini hanya dapat diakses oleh Admin dan HR.');
        }

        // Mengecek apakah pengguna yang sedang login memiliki role HR
        $isHr = ($roleName === 'HR');

        // 1. REKAP TALENTA PER KEAHLIAN
        // Menggabungkan tabel skills -> portfolio_skill -> portfolios
        $skillReport = DB::table('skills')
            ->leftJoin('portfolio_skill', 'skills.id', '=', 'portfolio_skill.skill_id')
            ->leftJoin('portfolios', 'portfolio_skill.portfolio_id', '=', 'portfolios.id')
            ->select(
                'skills.id as id_skill',
                'skills.nama_skill',
                'skills.kategori_teknis',
                DB::raw('COUNT(DISTINCT portfolios.user_id) as total_students'),
                DB::raw('COUNT(DISTINCT portfolios.id) as total_portfolios')
            )
            ->groupBy('skills.id', 'skills.nama_skill', 'skills.kategori_teknis')
            ->orderByDesc('total_students')
            ->get();

        // 2. REKAP REKRUTMEN PER PERUSAHAAN
        // Menggabungkan tabel companies -> hr_profiles -> interview_invitations
        $recruitmentQuery = DB::table('companies')
            ->leftJoin('hr_profiles', 'companies.id', '=', 'hr_profiles.company_id')
            ->leftJoin('interview_invitations', 'hr_profiles.id', '=', 'interview_invitations.hr_id')
            ->select(
                'companies.id as id_company',
                'companies.nama_perusahaan',
                'companies.industri',
                DB::raw('COUNT(DISTINCT interview_invitations.id) as total_invited'),
                DB::raw("COUNT(DISTINCT CASE WHEN interview_invitations.hasil_akhir = 'Accepted' THEN interview_invitations.id END) as total_accepted"),
                DB::raw("COUNT(DISTINCT CASE WHEN interview_invitations.hasil_akhir = 'Rejected' THEN interview_invitations.id END) as total_rejected"),
                DB::raw("COUNT(DISTINCT CASE WHEN interview_invitations.hasil_akhir = 'Pending' THEN interview_invitations.id END) as total_pending")
            )
            ->groupBy('companies.id', 'companies.nama_perusahaan', 'companies.industri')
            ->orderByDesc('total_accepted');

        // Jika yang login adalah HR, filter data hanya untuk perusahaan tempat HR tersebut bernaung
        if ($isHr) {
            $hrProfile = DB::table('hr_profiles')
                ->where('user_id', $user->id)
                ->first();

            if ($hrProfile) {
                $recruitmentQuery->where('companies.id', $hrProfile->company_id);
            }
        }

        $recruitmentReport = $recruitmentQuery->get();

        return view('laporan.index', compact('skillReport', 'recruitmentReport', 'isHr'));
    }
}
