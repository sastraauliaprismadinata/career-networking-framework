<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class ShortlistController extends Controller
{
    // hr_id = hr_profiles.id milik HR yang login
    private function hrId(): int
    {
        $hrId = DB::table('hr_profiles')->where('user_id', Auth::id())->value('id');
        abort_if(! $hrId, 403);

        return (int) $hrId;
    }

    // Pastikan daftar ini milik HR yang login
    private function ownedList(int $id, int $hrId)
    {
        $list = DB::table('shortlist_lists')
            ->where('id', $id)
            ->where('hr_id', $hrId)
            ->first();
        abort_if(! $list, 404);

        return $list;
    }

    public function index()
    {
        $hrId = $this->hrId();

        $lists = DB::table('shortlist_lists as sl')
            ->leftJoin('candidate_shortlists as cs', 'cs.shortlist_list_id', '=', 'sl.id')
            ->where('sl.hr_id', $hrId)
            ->groupBy('sl.id', 'sl.nama_shortlist', 'sl.deskripsi')
            ->select('sl.id', 'sl.nama_shortlist', 'sl.deskripsi', DB::raw('COUNT(cs.id) as jumlah_kandidat'))
            ->orderBy('sl.nama_shortlist')
            ->get();

        return view('hr.shortlists.index', compact('lists'));
    }

    public function store(Request $request)
    {
        $hrId = $this->hrId();

        $data = $request->validate([
            'nama_shortlist' => ['required', 'string', 'max:100'],
            'deskripsi'      => ['nullable', 'string'],
        ]);

        DB::table('shortlist_lists')->insert([
            'hr_id'          => $hrId,
            'nama_shortlist' => trim($data['nama_shortlist']),
            'deskripsi'      => $data['deskripsi'] ?? null,
            'created_at'     => now(),
            'updated_at'     => now(),
        ]);

        return redirect()->route('hr.shortlists.index')
            ->with('success', 'Daftar shortlist berhasil dibuat.');
    }

    public function show($id)
    {
        $list = $this->ownedList((int) $id, $this->hrId());

        $candidates = DB::table('candidate_shortlists as cs')
            ->join('student_profiles as sp', 'sp.id', '=', 'cs.student_id')
            ->join('users as u', 'u.id', '=', 'sp.user_id')
            ->where('cs.shortlist_list_id', $list->id)
            ->select('cs.id as candidate_shortlist_id', 'cs.student_id', 'cs.catatan_hr', 'sp.angkatan', 'u.name')
            ->orderBy('u.name')
            ->get();

        return view('hr.shortlists.show', compact('list', 'candidates'));
    }

    public function destroy($id)
    {
        $list = $this->ownedList((int) $id, $this->hrId());

        // FK candidate_shortlists bersifat restrict, jadi detail dihapus dulu
        DB::transaction(function () use ($list) {
            DB::table('candidate_shortlists')->where('shortlist_list_id', $list->id)->delete();
            DB::table('shortlist_lists')->where('id', $list->id)->delete();
        });

        return redirect()->route('hr.shortlists.index')
            ->with('success', 'Daftar shortlist berhasil dihapus.');
    }

    public function addCandidate(Request $request, $id)
    {
        $list = $this->ownedList((int) $id, $this->hrId());

        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:student_profiles,id'],
            'catatan_hr' => ['nullable', 'string'],
        ]);

        $exists = DB::table('candidate_shortlists')
            ->where('shortlist_list_id', $list->id)
            ->where('student_id', $data['student_id'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'Kandidat sudah ada di daftar "' . $list->nama_shortlist . '".');
        }

        DB::table('candidate_shortlists')->insert([
            'shortlist_list_id' => $list->id,
            'student_id'        => $data['student_id'],
            'catatan_hr'        => $data['catatan_hr'] ?? null,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        return back()->with('success', 'Kandidat ditambahkan ke "' . $list->nama_shortlist . '".');
    }

    public function removeCandidate($id, $studentId)
    {
        $list = $this->ownedList((int) $id, $this->hrId());

        DB::table('candidate_shortlists')
            ->where('shortlist_list_id', $list->id)
            ->where('student_id', $studentId)
            ->delete();

        return back()->with('success', 'Kandidat dihapus dari daftar.');
    }
}