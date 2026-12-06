<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Auth;

class SkillSuggestionController extends Controller
{
    public function index()
    {
        // Ambil ID profil Student yang sedang login
        $studentId = DB::table('student_profiles')
            ->where('user_id', Auth::id())
            ->value('id');

        abort_if(!$studentId, 404, 'Profil mahasiswa tidak ditemukan.');

        // Ambil daftar usulan milik Student
        $suggestions = DB::table('skill_suggestions')
            ->where('student_id', $studentId)
            ->orderByDesc('created_at')
            ->paginate(10);

        return view(
            'student.skill-suggestions.index',
            compact('suggestions')
        );
    }

    public function store(Request $request)
    {
        // 1. Validasi input
        $data = $request->validate([
            'nama_skill' => ['required', 'string', 'max:80'],
            'kategori_teknis' => ['required', 'string', 'max:60'],
            'alasan' => ['nullable', 'string'],
        ]);

        // 2. Ambil profil Student
        $studentId = DB::table('student_profiles')
            ->where('user_id', Auth::id())
            ->value('id');

        abort_if(!$studentId, 404, 'Profil mahasiswa tidak ditemukan.');

        // 3. Rapikan nama skill
        $namaSkill = trim(
            preg_replace('/\s+/u', ' ', $data['nama_skill'])
        );

        // 4. Periksa apakah sudah ada di master
        $exists = DB::table('skills')
            ->whereRaw(
                'LOWER(BTRIM(nama_skill)) = LOWER(?)',
                [$namaSkill]
            )
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'nama_skill' => 'Keahlian sudah tersedia di master.',
            ]);
        }

        // 5. Periksa apakah sudah ada usulan Pending
        $pending = DB::table('skill_suggestions')
            ->whereRaw(
                'LOWER(BTRIM(nama_skill)) = LOWER(?)',
                [$namaSkill]
            )
            ->where('status', 'Pending')
            ->exists();

        if ($pending) {
            throw ValidationException::withMessages([
                'nama_skill' => 'Keahlian ini sudah diajukan dan menunggu review Admin.',
            ]);
        }

        // 6. Simpan usulan
        DB::table('skill_suggestions')->insert([
            'student_id' => $studentId,
            'nama_skill' => $namaSkill,
            'kategori_teknis' => trim($data['kategori_teknis']),
            'alasan' => $data['alasan'] ?? null,
            'status' => 'Pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('student.skill-suggestions.index')
            ->with('success', 'Usulan keahlian berhasil dikirim.');
    }
}
