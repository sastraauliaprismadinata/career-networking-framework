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

        // Mengecek apakah pengguna yang sedang login memiliki role HR
        $isHr = DB::table('role')
            ->where('id_role', $user->id_role)
            ->where('nama_role', 'HR')
            ->exists();

        // 1. REKAP TALENTA PER KEAHLIAN
        // Menggabungkan tabel skill -> detail_portofolio -> portfolio
        $skillReport = DB::table('skill')
            ->leftJoin('detail_portofolio', 'skill.id_skill', '=', 'detail_portofolio.id_skill')
            ->leftJoin('portfolio', 'detail_portofolio.id_portfolio', '=', 'portfolio.id_portfolio')
            ->select(
                'skill.id_skill',
                'skill.nama_skill',
                'skill.kategori_teknis',
                DB::raw('COUNT(DISTINCT portfolio.id_student_profile) as total_students'),
                DB::raw('COUNT(DISTINCT portfolio.id_portfolio) as total_portfolios')
            )
            ->groupBy('skill.id_skill', 'skill.nama_skill', 'skill.kategori_teknis')
            ->orderByDesc('total_students')
            ->get();

        // 2. REKAP REKRUTMEN PER PERUSAHAAN
        // Menggabungkan tabel company -> hr_profile -> interview_invitation
        $recruitmentQuery = DB::table('company')
            ->leftJoin('hr_profile', 'company.id_company', '=', 'hr_profile.id_company')
            ->leftJoin('interview_invitation', 'hr_profile.id_hr_profile', '=', 'interview_invitation.id_hr_profile')
            ->select(
                'company.id_company',
                'company.nama_perusahaan',
                'company.industri',
                DB::raw('COUNT(DISTINCT interview_invitation.id_interview_invitation) as total_invited'),
                DB::raw("COUNT(DISTINCT CASE WHEN interview_invitation.hasil_akhir = 'Accepted' THEN interview_invitation.id_interview_invitation END) as total_accepted"),
                DB::raw("COUNT(DISTINCT CASE WHEN interview_invitation.hasil_akhir = 'Rejected' THEN interview_invitation.id_interview_invitation END) as total_rejected"),
                DB::raw("COUNT(DISTINCT CASE WHEN interview_invitation.hasil_akhir = 'Pending' THEN interview_invitation.id_interview_invitation END) as total_pending")
            )
            ->groupBy('company.id_company', 'company.nama_perusahaan', 'company.industri')
            ->orderByDesc('total_accepted');

        // Jika yang login adalah HR, filter data hanya untuk perusahaan tempat HR tersebut bernaung
        if ($isHr) {
            $hrProfile = DB::table('hr_profile')
                ->where('id_user', $user->id_user)
                ->first();

            if ($hrProfile) {
                $recruitmentQuery->where('company.id_company', $hrProfile->id_company);
            }
        }

        $recruitmentReport = $recruitmentQuery->get();

        return view('laporan.index', compact('skillReport', 'recruitmentReport', 'isHr'));
    }
}
