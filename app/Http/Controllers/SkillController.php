<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;


class SkillController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil kata kunci dari form pencarian
        $keyword = trim((string) $request->query('q', ''));

        // 2. Ambil data skill dari PostgreSQL
        $skills = Skill::query()
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_skill', 'ILIKE', "%{$keyword}%")
                        ->orWhere('kategori_teknis', 'ILIKE', "%{$keyword}%");
                });
            })
            ->orderBy('nama_skill')
            ->paginate(10)
            ->withQueryString();

        // 3. Kirim data ke halaman Blade
       return view('admin.skills.index', compact('skills', 'keyword'));
    }

    public function create()
    {
        // Menampilkan formulir tambah keahlian
        return view('admin.skills.create');
    }

    public function store(Request $request)
    {
        // 1. Validasi input
        $data = $request->validate([
            'nama_skill' => [
                'required',
                'string',
                'max:80',
                Rule::unique('skills', 'nama_skill'),
            ],
            'kategori_teknis' => [
                'nullable',
                'string',
                'max:60',
            ],
        ]);

        // 2. Periksa duplikat tanpa membedakan kapital
        $exists = Skill::whereRaw(
            'LOWER(BTRIM(nama_skill)) = LOWER(BTRIM(?))',
            [$data['nama_skill']]
        )->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'nama_skill' => 'Nama keahlian sudah terdaftar.',
            ]);
        }

        // 3. Simpan ke tabel skills
        Skill::create([
            'nama_skill' => $data['nama_skill'],
            'kategori_teknis' => $data['kategori_teknis'] ?? null,
        ]);

        // 4. Kembali ke daftar keahlian
        return redirect()
            ->route('skills.index')
            ->with('success', 'Keahlian berhasil ditambahkan.');
    }

    public function edit(int $id)
    {
        // Ambil skill berdasarkan ID
        $skill = Skill::findOrFail($id);

        return view('admin.skills.edit', compact('skill'));
    }

    public function update(Request $request, int $id)
    {
        // 1. Ambil skill yang akan diperbarui
        $skill = Skill::findOrFail($id);

        // 2. Validasi input
        $data = $request->validate([
            'nama_skill' => [
                'required',
                'string',
                'max:80',
                Rule::unique('skills', 'nama_skill')->ignore($skill->id),
            ],
            'kategori_teknis' => [
                'nullable',
                'string',
                'max:60',
            ],
        ]);

        // 3. Periksa duplikat tanpa membedakan kapital Kecualikan skill yang sedang diedit
        $exists = Skill::whereRaw(
            'LOWER(BTRIM(nama_skill)) = LOWER(BTRIM(?))',
            [$data['nama_skill']]
        )
            ->where('id', '!=', $skill->id)
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'nama_skill' => 'Nama keahlian sudah terdaftar.',
            ]);
        }

        // 4. Perbarui data skill
        $skill->update([
            'nama_skill' => trim($data['nama_skill']),
            'kategori_teknis' => $data['kategori_teknis'] ?? null,
        ]);

        // 5. Kembali ke daftar
        return redirect()
            ->route('skills.index')
            ->with('success', 'Keahlian berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        // 1. Cari keahlian berdasarkan ID
        $skill = Skill::findOrFail($id);

        // 2. Periksa apakah skill digunakan portofolio
        $isUsed = DB::table('portfolio_skill')
            ->where('skill_id', $skill->id)
            ->exists();

        // 3. Jika digunakan, jangan hapus
        if ($isUsed) {
            return redirect()
                ->route('skills.index')
                ->with(
                    'error',
                    'Keahlian tidak dapat dihapus karena digunakan dalam portofolio mahasiswa.'
                );
        }

        // 4. Hapus skill jika tidak digunakan
        $skill->delete();

        // 5. Kembali ke halaman daftar
        return redirect()
            ->route('skills.index')
            ->with('success', 'Keahlian berhasil dihapus.');
    }
}
