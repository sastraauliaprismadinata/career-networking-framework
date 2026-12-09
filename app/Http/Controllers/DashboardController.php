<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $studentProfile = DB::table('student_profiles')
            ->where('user_id', Auth::id())
            ->first();

        $stats = [
            'invitations_total'   => 0,
            'invitations_pending' => 0,
            'reschedule_total'    => 0,
            'results_total'       => 0,
        ];

        if ($studentProfile) {
            $invitations = DB::table('interview_invitations')
                ->where('student_id', $studentProfile->id);

            $stats['invitations_total'] = (clone $invitations)->count();

            // Undangan yang masih menunggu respons mahasiswa
            $stats['invitations_pending'] = (clone $invitations)
                ->whereIn('status_undangan', ['Pending', 'Menunggu Respons'])
                ->count();

            // Hasil seleksi = undangan yang sudah diputuskan HR (Accepted/Rejected)
            $stats['results_total'] = (clone $invitations)
                ->whereIn('hasil_akhir', ['Accepted', 'Rejected'])
                ->count();

            // Pengajuan reschedule milik mahasiswa ini
            $stats['reschedule_total'] = DB::table('interview_reschedules')
                ->join('interview_invitations', 'interview_reschedules.interview_invitation_id', '=', 'interview_invitations.id')
                ->where('interview_invitations.student_id', $studentProfile->id)
                ->count();
        }

        return view('student.dashboard.index', compact('stats'));
    }
}
