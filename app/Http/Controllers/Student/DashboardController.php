<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

// Ambil profil mahasiswa milik user yang sedang login
$studentProfile = DB::table('student_profiles')
    ->where('user_id', $user->id)
    ->first();

$stats = [
    'invitations_total'   => 0,
    'invitations_pending' => 0,
    'reschedule_total'    => 0,
    'results_total'       => 0,
];

if ($studentProfile) {
    $stats['invitations_total'] = DB::table('interview_invitations')
        ->where('student_id', $studentProfile->id)
        ->count();

    $stats['invitations_pending'] = DB::table('interview_invitations')
        ->where('student_id', $studentProfile->id)
        ->where('status_undangan', 'Pending') // sesuaikan dengan nama kolom status di tabelmu
        ->count();

    $stats['reschedule_total'] = DB::table('interview_reschedules')
        ->join('interview_invitations', 'interview_reschedules.interview_invitation_id', '=', 'interview_invitations.id')
        ->where('interview_invitations.student_id', $studentProfile->id)
        ->count();

    $stats['results_total'] = DB::table('interview_invitations')
        ->where('student_id', $studentProfile->id)
        ->whereIn('hasil_akhir', ['Accepted', 'Rejected'])
        ->count();
}

return view('student.dashboard.index', compact('stats')); // sesuaikan path view dashboard student
        return view('student.dashboard.index');
    }
}
