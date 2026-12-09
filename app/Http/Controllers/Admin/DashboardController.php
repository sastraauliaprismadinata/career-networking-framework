<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $studentId = DB::table('student_profiles')
            ->where('user_id', Auth::id())
            ->value('id');

        $stats = [
            'invitations_total'   => $this->count(fn () => $this->invitations($studentId)->count()),
            'invitations_pending' => $this->count(fn () => $this->invitations($studentId)
                ->whereIn('status_undangan', ['Pending', 'Menunggu Respons'])->count()),
            'results_total'       => $this->count(fn () => $this->invitations($studentId)
                ->whereIn('hasil_akhir', ['Accepted', 'Rejected'])->count()),
            'reschedule_total'    => $this->count(fn () => DB::table('interview_reschedules')
                ->join('interview_invitations', 'interview_reschedules.interview_invitation_id', '=', 'interview_invitations.id')
                ->where('interview_invitations.student_id', $studentId)
                ->count()),
        ];

        return view('student.dashboard.index', compact('stats'));
    }

    private function invitations($studentId)
    {
        return DB::table('interview_invitations')->where('student_id', $studentId);
    }

    /** Kalau query gagal, tampil 0 dan error dicatat di storage/logs/laravel.log */
    private function count(callable $loader): int
    {
        try {
            return (int) $loader();
        } catch (\Throwable $e) {
            report($e);

            return 0;
        }
    }
}
