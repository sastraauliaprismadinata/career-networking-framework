<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SelectionResultController extends Controller
{
    /**
     * T5 - Halaman HR: Menampilkan daftar kandidat untuk pencatatan hasil akhir seleksi
     */
    public function hrIndex()
    {
        $hrProfile = DB::table('hr_profiles')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $candidates = DB::table('interview_invitations')
            ->join('student_profiles', 'interview_invitations.student_id', '=', 'student_profiles.id')
            ->join('users as student_user', 'student_profiles.user_id', '=', 'student_user.id')
            ->where('interview_invitations.hr_id', $hrProfile->id)
            ->select(
                'interview_invitations.*',
                'student_user.name as nama_mahasiswa',
                'student_user.email as email_mahasiswa',
                'student_profiles.angkatan',
                'student_profiles.is_available'
            )
            ->orderByDesc('interview_invitations.jadwal_wawancara')
            ->get();

        return view('transaksi5.hr_index', compact('candidates'));
    }

    /**
     * T5 - Aksi HR: Mencatat hasil akhir seleksi kandidat (Accepted / Rejected)
     */
    public function storeDecision(Request $request, $id)
    {
        $request->validate([
            'hasil_akhir' => 'required|in:Accepted,Rejected',
            'pesan_hr' => 'nullable|string|max:500',
        ]);

        $hrProfile = DB::table('hr_profiles')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $invitation = DB::table('interview_invitations')
            ->where('id', $id)
            ->where('hr_id', $hrProfile->id)
            ->firstOrFail();

        if (in_array($invitation->status_undangan, ['Declined', 'Berakhir', 'Closed by Candidate'])) {
            return back()->with('error', 'Tidak dapat mencatat hasil seleksi pada undangan yang sudah ditolak atau berakhir.');
        }

        if ($invitation->hasil_akhir !== 'Pending') {
            return back()->with('error', 'Hasil akhir seleksi untuk kandidat ini sudah ditetapkan sebelumnya.');
        }

        DB::table('interview_invitations')
            ->where('id', $id)
            ->update([
                'hasil_akhir' => $request->hasil_akhir,
                'pesan_hr' => $request->filled('pesan_hr') ? $request->pesan_hr : $invitation->pesan_hr,
                'decided_at' => now(),
                'updated_at' => now(),
            ]);

        return back()->with('success', 'Hasil akhir seleksi kandidat berhasil disimpan.');
    }

    /**
     * T5 - Halaman Student: Melihat seluruh hasil seleksi dan memilih satu tawaran magang
     */
    public function studentIndex()
    {
        $studentProfile = DB::table('student_profiles')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $results = DB::table('interview_invitations')
            ->join('hr_profiles', 'interview_invitations.hr_id', '=', 'hr_profiles.id')
            ->join('companies', 'hr_profiles.company_id', '=', 'companies.id')
            ->join('users as hr_user', 'hr_profiles.user_id', '=', 'hr_user.id')
            ->where('interview_invitations.student_id', $studentProfile->id)
            ->select(
                'interview_invitations.*',
                'companies.nama_perusahaan',
                'companies.industri',
                'hr_user.name as nama_hr'
            )
            ->orderByDesc('interview_invitations.updated_at')
            ->get();

        // Cek apakah mahasiswa sudah memilih satu perusahaan magang
        $selectedOffer = $results->firstWhere('status_undangan', 'Offer Accepted');

        return view('transaksi5.student_index', compact('results', 'studentProfile', 'selectedOffer'));
    }

    /**
     * T5 - Aksi Student: Memilih satu tawaran magang (menutup tawaran perusahaan lain & update is_available)
     */
    public function acceptOffer($id)
    {
        $studentProfile = DB::table('student_profiles')
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Cek aturan bisnis: Mahasiswa hanya boleh memilih satu perusahaan magang
        $alreadySelected = DB::table('interview_invitations')
            ->where('student_id', $studentProfile->id)
            ->where('status_undangan', 'Offer Accepted')
            ->exists();

        if ($alreadySelected) {
            return back()->with('error', 'Anda sudah memilih satu perusahaan untuk menjalani magang dan tidak dapat memilih tawaran lain.');
        }

        $chosenInvitation = DB::table('interview_invitations')
            ->where('id', $id)
            ->where('student_id', $studentProfile->id)
            ->firstOrFail();

        if ($chosenInvitation->hasil_akhir !== 'Accepted') {
            return back()->with('error', 'Hanya tawaran dengan hasil seleksi Accepted yang dapat dipilih.');
        }

        DB::transaction(function () use ($chosenInvitation, $studentProfile) {
            // 1. Tandai tawaran yang dipilih sebagai pilihan resmi magang mahasiswa
            DB::table('interview_invitations')
                ->where('id', $chosenInvitation->id)
                ->update([
                    'status_undangan' => 'Offer Accepted',
                    'updated_at' => now(),
                ]);

            // 2. Konsekuensi terhadap tawaran perusahaan lain: tutup seluruh proses aktif lainnya
            DB::table('interview_invitations')
                ->where('student_id', $studentProfile->id)
                ->where('id', '!=', $chosenInvitation->id)
                ->whereNotIn('status_undangan', ['Declined', 'Berakhir', 'Closed by Candidate'])
                ->update([
                    'status_undangan' => 'Closed by Candidate',
                    'catatan_mahasiswa' => 'Ditutup otomatis karena mahasiswa telah menerima tawaran magang di perusahaan lain.',
                    'updated_at' => now(),
                ]);

            // 3. Ubah status kesiapan kerja mahasiswa pada tabel student_profiles menjadi false
            DB::table('student_profiles')
                ->where('id', $studentProfile->id)
                ->update([
                    'is_available' => false,
                    'updated_at' => now(),
                ]);
        });

        return back()->with('success', 'Selamat! Pilihan magang Anda telah dikonfirmasi dan tawaran dari perusahaan lain otomatis ditutup.');
    }
}
