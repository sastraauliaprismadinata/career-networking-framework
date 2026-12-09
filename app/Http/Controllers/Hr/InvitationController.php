<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InvitationController extends Controller
{
    // hr_id = hr_profiles.id milik HR yang login
    private function hrId(): int
    {
        $hrId = DB::table('hr_profiles')->where('user_id', Auth::id())->value('id');
        abort_if(! $hrId, 403);

        // HR yang belum disetujui Admin tidak boleh mengirim undangan
        $statusHr = Auth::user()->status_persetujuan_hr ?? null;
        abort_if(in_array($statusHr, ['Pending', 'Rejected'], true), 403, 'Akun HR belum disetujui Admin.');

        return (int) $hrId;
    }

    public function index()
    {
        $hrId = $this->hrId();

        $invitations = DB::table('interview_invitations as i')
            ->join('student_profiles as sp', 'sp.id', '=', 'i.student_id')
            ->join('users as u', 'u.id', '=', 'sp.user_id')
            ->where('i.hr_id', $hrId)
            ->select('i.*', 'u.name as nama_mahasiswa')
            ->orderByDesc('i.created_at')
            ->paginate(10);

        return view('hr.invitations.index', compact('invitations'));
    }

    public function create(Request $request)
    {
        $hrId = $this->hrId();

        $student = DB::table('student_profiles as sp')
            ->join('users as u', 'u.id', '=', 'sp.user_id')
            ->where('sp.id', $request->query('student_id'))
            ->where('u.status_akun', 'Active')
            ->select('sp.id', 'u.name')
            ->first();
        abort_if(! $student, 404);

        $candidateShortlistId = $this->ownedShortlistRow(
            $hrId, $student->id, $request->query('candidate_shortlist_id')
        );

        return view('hr.invitations.create', compact('student', 'candidateShortlistId'));
    }

    public function store(Request $request)
    {
        $hrId = $this->hrId();

        $rules = [
            'student_id'             => ['required', 'integer', 'exists:student_profiles,id'],
            'candidate_shortlist_id' => ['nullable', 'integer'],
            'posisi_magang'          => ['required', 'string', 'max:100'],
            'jadwal_wawancara'       => ['required', 'date', 'after:now'],
            'metode_wawancara'       => ['required', Rule::in(['Online', 'Offline'])],
            'lokasi_atau_link'       => array_filter([
                'required', 'string', 'max:500',
                Rule::when($request->input('metode_wawancara') === 'Online', ['url']),
            ]),
            'batas_respons'          => ['required', 'date', 'after:now', 'before:jadwal_wawancara'],
            'pesan_hr'               => ['nullable', 'string'],
        ];

        $messages = [
            'jadwal_wawancara.after'  => 'Jadwal wawancara harus di masa depan.',
            'batas_respons.after'     => 'Batas respons harus di masa depan.',
            'batas_respons.before'    => 'Batas respons harus sebelum jadwal wawancara.',
            'lokasi_atau_link.url'    => 'Untuk wawancara online, isi dengan link meeting yang valid (awali https://).',
            'lokasi_atau_link.required' => 'Lokasi atau link meeting wajib diisi.',
        ];

        $data = $request->validate($rules, $messages);

        // Mahasiswa harus berakun aktif
        $aktif = DB::table('student_profiles as sp')
            ->join('users as u', 'u.id', '=', 'sp.user_id')
            ->where('sp.id', $data['student_id'])
            ->where('u.status_akun', 'Active')
            ->exists();
        abort_if(! $aktif, 404);

        // Cegah undangan ganda yang masih aktif untuk mahasiswa dan posisi yang sama
        $ganda = DB::table('interview_invitations')
            ->where('hr_id', $hrId)
            ->where('student_id', $data['student_id'])
            ->whereRaw('LOWER(posisi_magang) = ?', [mb_strtolower(trim($data['posisi_magang']))])
            ->whereIn('status_undangan', ['Pending', 'Accepted'])
            ->where('hasil_akhir', 'Pending')
            ->exists();

        if ($ganda) {
            return back()->withInput()
                ->with('error', 'Masih ada undangan aktif untuk mahasiswa dan posisi ini.');
        }

        $candidateShortlistId = $this->ownedShortlistRow(
            $hrId, (int) $data['student_id'], $data['candidate_shortlist_id'] ?? null
        );

        DB::table('interview_invitations')->insert([
            'candidate_shortlist_id' => $candidateShortlistId,
            'hr_id'                  => $hrId,
            'student_id'             => $data['student_id'],
            'posisi_magang'          => trim($data['posisi_magang']),
            'jadwal_wawancara'       => $data['jadwal_wawancara'],
            'metode_wawancara'       => $data['metode_wawancara'],
            'lokasi_atau_link'       => $data['lokasi_atau_link'],
            'batas_respons'          => $data['batas_respons'],
            'pesan_hr'               => $data['pesan_hr'] ?? null,
            'status_undangan'        => 'Pending',   // harus sama dengan yang dibaca T4
            'hasil_akhir'            => 'Pending',
            'created_at'             => now(),
            'updated_at'             => now(),
        ]);

        return redirect()->route('hr.invitations.index')
            ->with('success', 'Undangan wawancara berhasil dikirim.');
    }

    // Kembalikan candidate_shortlists.id hanya jika baris itu milik HR ini dan mahasiswanya sama
    private function ownedShortlistRow(int $hrId, int $studentId, $candidateShortlistId): ?int
    {
        if (! $candidateShortlistId) {
            return null;
        }

        $id = DB::table('candidate_shortlists as cs')
            ->join('shortlist_lists as sl', 'sl.id', '=', 'cs.shortlist_list_id')
            ->where('cs.id', $candidateShortlistId)
            ->where('cs.student_id', $studentId)
            ->where('sl.hr_id', $hrId)
            ->value('cs.id');

        return $id ? (int) $id : null;
    }
}