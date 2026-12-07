<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class InterviewScheduleController extends Controller
{
    /**
     * T4 - Halaman Student: Menampilkan daftar undangan wawancara masuk beserta riwayat reschedule
     */
    public function studentInvitations()
    {
        $studentProfile = DB::table('student_profiles')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $invitations = DB::table('interview_invitations')
            ->join('hr_profiles', 'interview_invitations.hr_id', '=', 'hr_profiles.id')
            ->join('companies', 'hr_profiles.company_id', '=', 'companies.id')
            ->join('users as hr_user', 'hr_profiles.user_id', '=', 'hr_user.id')
            ->where('interview_invitations.student_id', $studentProfile->id)
            ->select(
                'interview_invitations.*',
                'companies.nama_perusahaan',
                'hr_user.name as nama_hr'
            )
            ->orderByDesc('interview_invitations.created_at')
            ->get();

        // Ambil riwayat reschedule yang terkait dengan undangan milik student ini
        $invitationIds = $invitations->pluck('id');
        $reschedules = DB::table('interview_reschedules')
            ->whereIn('interview_invitation_id', $invitationIds)
            ->orderBy('urutan_pengajuan', 'asc')
            ->get()
            ->groupBy('interview_invitation_id');

        return view('transaksi4.student_index', compact('invitations', 'reschedules'));
    }

    /**
     * T4 - Aksi Student: Terima atau Tolak Undangan Wawancara
     */
    public function respondInvitation(Request $request, $id)
    {
        $request->validate([
            'status_undangan' => 'required|in:Accepted,Declined',
            'catatan_mahasiswa' => 'nullable|string|max:500',
        ]);

        $studentProfile = DB::table('student_profiles')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $invitation = DB::table('interview_invitations')
            ->where('id', $id)
            ->where('student_id', $studentProfile->id)
            ->firstOrFail();

        if (!in_array($invitation->status_undangan, ['Pending', 'Menunggu Respons'])) {
            return back()->with('error', 'Undangan ini sudah direspons atau telah berakhir.');
        }

        DB::table('interview_invitations')
            ->where('id', $id)
            ->update([
                'status_undangan' => $request->status_undangan,
                'catatan_mahasiswa' => $request->catatan_mahasiswa,
                'responded_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Respons undangan wawancara berhasil disimpan.');
    }

    /**
     * T4 - Aksi Student: Mengajukan Reschedule (Maksimal 2x)
     */
    public function requestReschedule(Request $request, $id)
    {
        $request->validate([
            'jadwal_usulan' => 'required|date|after:now',
            'catatan_mahasiswa' => 'required|string|max:500',
        ]);

        $studentProfile = DB::table('student_profiles')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $invitation = DB::table('interview_invitations')
            ->where('id', $id)
            ->where('student_id', $studentProfile->id)
            ->firstOrFail();

        if (in_array($invitation->status_undangan, ['Berakhir', 'Declined'])) {
            return back()->with('error', 'Tidak dapat mengajukan reschedule pada undangan yang sudah ditolak atau berakhir.');
        }

        $reschedules = DB::table('interview_reschedules')
            ->where('interview_invitation_id', $id)
            ->orderBy('urutan_pengajuan', 'asc')
            ->get();

        $totalPengajuan = $reschedules->count();

        if ($totalPengajuan >= 2) {
            return back()->with('error', 'Batas maksimal pengajuan reschedule (2 kali) telah tercapai.');
        }

        // Pengajuan kedua hanya dapat dilakukan jika pengajuan pertama ditolak HR
        if ($totalPengajuan === 1 && $reschedules->first()->status_reschedule !== 'Rejected') {
            return back()->with('error', 'Pengajuan reschedule kedua hanya dapat dilakukan jika pengajuan pertama ditolak HR.');
        }

        DB::transaction(function () use ($id, $totalPengajuan, $request) {
            DB::table('interview_reschedules')->insert([
                'interview_invitation_id' => $id,
                'urutan_pengajuan' => $totalPengajuan + 1,
                'jadwal_usulan' => $request->jadwal_usulan,
                'catatan_mahasiswa' => $request->catatan_mahasiswa,
                'status_reschedule' => 'Pending',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('interview_invitations')
                ->where('id', $id)
                ->update([
                    'status_undangan' => 'Reschedule Requested',
                    'updated_at' => now(),
                ]);
        });

        return back()->with('success', 'Pengajuan perubahan jadwal berhasil dikirim ke HR.');
    }

    /**
     * T4 - Halaman HR: Menampilkan daftar pengajuan reschedule dari kandidat
     */
    public function hrReschedules()
    {
        $hrProfile = DB::table('hr_profiles')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $reschedules = DB::table('interview_reschedules')
            ->join('interview_invitations', 'interview_reschedules.interview_invitation_id', '=', 'interview_invitations.id')
            ->join('student_profiles', 'interview_invitations.student_id', '=', 'student_profiles.id')
            ->join('users as student_user', 'student_profiles.user_id', '=', 'student_user.id')
            ->where('interview_invitations.hr_id', $hrProfile->id)
            ->select(
                'interview_reschedules.*',
                'interview_invitations.posisi_magang',
                'interview_invitations.jadwal_wawancara as jadwal_awal',
                'student_user.name as nama_mahasiswa'
            )
            ->orderByDesc('interview_reschedules.created_at')
            ->get();

        return view('transaksi4.hr_reschedules', compact('reschedules'));
    }

    /**
     * T4 - Aksi HR: Menerima atau Menolak Pengajuan Reschedule
     */
    public function reviewReschedule(Request $request, $rescheduleId)
    {
        $request->validate([
            'status_reschedule' => 'required|in:Approved,Rejected',
            'catatan_hr' => 'nullable|string|max:500',
        ]);

        $hrProfile = DB::table('hr_profiles')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $reschedule = DB::table('interview_reschedules')
            ->join('interview_invitations', 'interview_reschedules.interview_invitation_id', '=', 'interview_invitations.id')
            ->where('interview_reschedules.id', $rescheduleId)
            ->where('interview_invitations.hr_id', $hrProfile->id)
            ->select('interview_reschedules.*')
            ->firstOrFail();

        if ($reschedule->status_reschedule !== 'Pending') {
            return back()->with('error', 'Pengajuan reschedule ini sudah ditinjau sebelumnya.');
        }

        DB::transaction(function () use ($reschedule, $request) {
            DB::table('interview_reschedules')
                ->where('id', $reschedule->id)
                ->update([
                    'status_reschedule' => $request->status_reschedule,
                    'catatan_hr' => $request->catatan_hr,
                    'reviewed_at' => now(),
                    'updated_at' => now(),
                ]);

            if ($request->status_reschedule === 'Approved') {
                DB::table('interview_invitations')
                    ->where('id', $reschedule->interview_invitation_id)
                    ->update([
                        'jadwal_wawancara' => $reschedule->jadwal_usulan,
                        'status_undangan' => 'Accepted',
                        'responded_at' => now(),
                        'updated_at' => now(),
                    ]);
            } else {
                // Jika pengajuan ke-2 ditolak, status undangan menjadi Berakhir
                $newInvitationStatus = ($reschedule->urutan_pengajuan >= 2) ? 'Berakhir' : 'Pending';

                DB::table('interview_invitations')
                    ->where('id', $reschedule->interview_invitation_id)
                    ->update([
                        'status_undangan' => $newInvitationStatus,
                        'updated_at' => now(),
                    ]);
            }
        });

        return back()->with('success', 'Keputusan pengajuan reschedule berhasil disimpan.');
    }
}
