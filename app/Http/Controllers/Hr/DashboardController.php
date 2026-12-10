<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil profil HR milik user yang sedang login
        $hrProfile = DB::table('hr_profiles')
            ->where('user_id', $user->id)
            ->first();

        $stats = [
            'invitations_total'   => 0,
            'invitations_pending' => 0,
            'reschedule_pending'  => 0,
            'selection_pending'   => 0,
        ];

        if ($hrProfile) {
            // 1. Total undangan wawancara yang dikirim oleh HR ini
            $stats['invitations_total'] = DB::table('interview_invitations')
                ->where('hr_id', $hrProfile->id)
                ->count();

            // 2. Undangan yang statusnya masih menunggu respons kandidat
            $stats['invitations_pending'] = DB::table('interview_invitations')
                ->where('hr_id', $hrProfile->id)
                ->whereIn('status_undangan', ['Pending', 'Sent', 'Menunggu'])
                ->count();

            // 3. Pengajuan reschedule dari kandidat yang belum ditinjau HR
            $stats['reschedule_pending'] = DB::table('interview_reschedules')
                ->join('interview_invitations', 'interview_reschedules.interview_invitation_id', '=', 'interview_invitations.id')
                ->where('interview_invitations.hr_id', $hrProfile->id)
                ->whereIn('interview_reschedules.status_reschedule', ['Pending', 'Menunggu'])
                ->count();

            // 4. Kandidat yang sudah menerima wawancara tapi hasil akhirnya masih Pending
            $stats['selection_pending'] = DB::table('interview_invitations')
                ->where('hr_id', $hrProfile->id)
                ->where('hasil_akhir', 'Pending')
                ->whereNotIn('status_undangan', ['Declined', 'Rejected', 'Expired', 'Ditolak'])
                ->count();
        }

        return view('hr.dashboard.index', compact('stats'));
    }
}