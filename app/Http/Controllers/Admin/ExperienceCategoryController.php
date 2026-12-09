<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExperienceCategory;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExperienceCategoryController extends Controller
{
    public function index(Request $request)
    {
        $kategori = ExperienceCategory::query()
            ->withCount('portfolios')
            ->when($request->search, function ($q, $search) {
                $q->where('nama_kategori', 'ilike', "%{$search}%");
            })
            ->orderBy('nama_kategori')
            ->paginate(10)
            ->withQueryString();

        return view('admin.experience-categories.index', compact('kategori'));
    }

    public function create()
    {
        return view('admin.experience-categories.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:experience_categories,nama_kategori'],
            'deskripsi'     => ['nullable', 'string', 'max:1000'],
        ], $this->messages());

        ExperienceCategory::create($validated);

        return redirect()
            ->route('admin.kategori-pengalaman.index')
            ->with('success', 'Kategori pengalaman berhasil ditambahkan.');
    }

    public function edit(ExperienceCategory $kategori_pengalaman)
    {
        return view('admin.experience-categories.edit', [
            'kategori' => $kategori_pengalaman,
        ]);
    }

    public function update(Request $request, ExperienceCategory $kategori_pengalaman)
    {
        $validated = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('experience_categories', 'nama_kategori')->ignore($kategori_pengalaman->id),
            ],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ], $this->messages());

        $kategori_pengalaman->update($validated);

        return redirect()
            ->route('admin.kategori-pengalaman.index')
            ->with('success', 'Kategori pengalaman berhasil diperbarui.');
    }

    public function destroy(ExperienceCategory $kategori_pengalaman)
    {
        // Penanganan data yang sudah digunakan
        if ($kategori_pengalaman->portfolios()->exists()) {
            return redirect()
                ->route('admin.kategori-pengalaman.index')
                ->with('error', 'Kategori tidak dapat dihapus karena sudah digunakan pada portofolio mahasiswa.');
        }

        $kategori_pengalaman->delete();

        return redirect()
            ->route('admin.kategori-pengalaman.index')
            ->with('success', 'Kategori pengalaman berhasil dihapus.');
    }

    private function messages(): array
    {
        return [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.max'      => 'Nama kategori maksimal 100 karakter.',
            'nama_kategori.unique'   => 'Nama kategori sudah digunakan.',
            'deskripsi.max'          => 'Deskripsi maksimal 1000 karakter.',
        ];
    }
}
