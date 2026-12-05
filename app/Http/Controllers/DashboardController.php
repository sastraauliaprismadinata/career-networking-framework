<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Dashboard Admin
    public function admin()
    {
        // Hitung user berdasarkan nama role
        $totalMahasiswa = User::whereHas('role', fn ($q) => $q->where('nama_role', 'Student'))->count();
        $totalHr = User::whereHas('role', fn ($q) => $q->where('nama_role', 'HR'))->count();

        // Kartu statistik: [label, angka, ikon Bootstrap Icons]
        $stats = [
            ['Mahasiswa', $totalMahasiswa, 'bi-mortarboard'],
            ['HR', $totalHr, 'bi-person-badge'],
            ['HR Menunggu Persetujuan', User::where('status_persetujuan_hr', 'Pending')->count(), 'bi-hourglass-split'],
            ['Perusahaan Aktif', DB::table('companies')->where('status_perusahaan', 'Active')->count(), 'bi-building-check'],
            ['Perusahaan Belum Aktif', DB::table('companies')->where('status_perusahaan', 'Inactive')->count(), 'bi-building-exclamation'],
            ['Mahasiswa Open to Opportunities', DB::table('student_profiles')->where('is_available', true)->count(), 'bi-toggle-on'],
            ['Portofolio', DB::table('portfolios')->count(), 'bi-folder'],
            ['Skill (Master)', DB::table('skills')->count(), 'bi-tools'],
            ['Undangan Wawancara', DB::table('interview_invitations')->count(), 'bi-envelope-paper'],
        ];

        // Jumlah undangan per hasil seleksi: Pending, Accepted, Rejected
        $hasilSeleksi = DB::table('interview_invitations')
            ->select('hasil_akhir', DB::raw('COUNT(*) AS total'))
            ->groupBy('hasil_akhir')
            ->pluck('total', 'hasil_akhir');

        // Jumlah undangan per status proses undangan/penjadwalan
        $statusUndangan = DB::table('interview_invitations')
            ->select('status_undangan', DB::raw('COUNT(*) AS total'))
            ->groupBy('status_undangan')
            ->orderBy('status_undangan')
            ->get();

        // 5 pendaftar HR terbaru yang menunggu persetujuan
        $hrPending = DB::table('users')
            ->join('hr_profiles', 'hr_profiles.user_id', '=', 'users.id')
            ->join('companies', 'companies.id', '=', 'hr_profiles.company_id')
            ->where('users.status_persetujuan_hr', 'Pending')
            ->orderByDesc('users.created_at')
            ->limit(5)
            ->get([
                'users.name',
                'users.email',
                'companies.nama_perusahaan',
                'users.created_at',
            ]);

        return view('admin.index', compact('stats', 'hasilSeleksi', 'statusUndangan', 'hrPending'));
    }

    // Dashboard HR
    public function hr()
    {
        // Data perusahaan milik HR yang login
        $company = DB::table('hr_profiles')
            ->join('companies', 'companies.id', '=', 'hr_profiles.company_id')
            ->where('hr_profiles.user_id', Auth::id())
            ->first([
                'companies.nama_perusahaan',
                'companies.industri',
                'companies.lokasi_kota',
                'companies.status_perusahaan',
            ]);

        // Jumlah mahasiswa yang menandai dirinya tersedia
        $mahasiswaTersedia = DB::table('student_profiles')
            ->where('is_available', true)
            ->count();

        return view('hr.index', compact('company', 'mahasiswaTersedia'));
    }

    // Dashboard Mahasiswa
    public function student()
    {
        // Profil mahasiswa yang login
        $profile = DB::table('student_profiles')
            ->where('user_id', Auth::id())
            ->first();

        return view('student.index', compact('profile'));
    }
}
