<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Skill;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SkillSuggestionReviewController extends Controller
{
    // Daftar Usulan Skill Pending
    public function index()
    {
        $suggestions = DB::table('skill_suggestions as ss')
            ->join(
                'student_profiles as sp',
                'ss.student_id',
                '=',
                'sp.id'
            )
            ->join(
                'users as u',
                'sp.user_id',
                '=',
                'u.id'
            )
            ->where('ss.status', 'Pending')
            ->select(
                'ss.id',
                'ss.nama_skill',
                'ss.kategori_teknis',
                'ss.alasan',
                'ss.status',
                'ss.created_at',
                'u.name as nama_mahasiswa'
            )
            ->orderBy('ss.created_at')
            ->paginate(10);

        return view(
            'admin.skill-suggestions.index',
            compact('suggestions')
        );
    }

    // Approve Usulan Skill
    public function approve(int $id)
    {
        DB::transaction(function () use ($id) {

            // 1. Ambil usulan dan kunci selama diproses
            $suggestion = DB::table('skill_suggestions')
                ->where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // 2. Pastikan masih Pending
            if ($suggestion->status !== 'Pending') {
                throw ValidationException::withMessages([
                    'status' => 'Usulan ini sudah diproses.',
                ]);
            }

            // 3. Rapikan nama skill
            $namaSkill = trim(
                preg_replace('/\s+/u', ' ', $suggestion->nama_skill)
            );

            // 4. Periksa skill yang sudah tersedia
            $exists = DB::table('skills')
                ->whereRaw(
                    "LOWER(
                        REGEXP_REPLACE(
                            BTRIM(nama_skill),
                            '[[:space:]]+',
                            ' ',
                            'g'
                        )
                    ) = LOWER(?)",
                    [$namaSkill]
                )
                ->exists();

            if ($exists) {
                throw ValidationException::withMessages([
                    'nama_skill' =>
                    'Keahlian sudah tersedia di master.',
                ]);
            }

            // 5. Tambahkan ke master skills
            Skill::create([
                'nama_skill' => $namaSkill,
                'kategori_teknis' => $suggestion->kategori_teknis,
            ]);

            // 6. Perbarui status usulan
            DB::table('skill_suggestions')
                ->where('id', $id)
                ->update([
                    'status' => 'Approved',
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('admin.skill-suggestions.index')
            ->with('success', 'Usulan keahlian berhasil disetujui.');
    }

    // Reject Usulan Skill
    public function reject(Request $request, int $id)
    {
        $data = $request->validate([
            'catatan_admin' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        DB::transaction(function () use ($id, $data) {

            // 1. Ambil usulan
            $suggestion = DB::table('skill_suggestions')
                ->where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            // 2. Pastikan masih Pending
            if ($suggestion->status !== 'Pending') {
                throw ValidationException::withMessages([
                    'status' => 'Usulan ini sudah diproses.',
                ]);
            }

            // 3. Ubah status menjadi Rejected
            DB::table('skill_suggestions')
                ->where('id', $id)
                ->update([
                    'status' => 'Rejected',
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                    'catatan_admin' => $data['catatan_admin'] ?? null,
                    'updated_at' => now(),
                ]);
        });

        return redirect()
            ->route('admin.skill-suggestions.index')
            ->with('success', 'Usulan keahlian berhasil ditolak.');
    }
}
