<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\ExperienceCategory;
use App\Models\Portfolio;
use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class PortfolioController extends Controller
{
    public function index(Request $request)
    {
        $portfolios = Portfolio::query()
            ->where('user_id', Auth::id())
            ->with(['category', 'skills'])
            ->withCount('attachments')
            ->when($request->search, function ($q, $search) {
                $q->where('judul', 'ilike', "%{$search}%");
            })
            ->when($request->kategori, function ($q, $kategori) {
                $q->where('experience_category_id', $kategori);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = ExperienceCategory::orderBy('nama_kategori')->get();

        return view('mahasiswa.portofolio.index', compact('portfolios', 'categories'));
    }

    public function create()
    {
        return view('mahasiswa.portofolio.create', [
            'categories' => ExperienceCategory::orderBy('nama_kategori')->get(),
            'skills'     => Skill::orderBy('nama_skill')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules(), $this->messages());

        $stored = [];

        try {
            DB::transaction(function () use ($request, $validated, &$stored) {
                $portfolio = Portfolio::create([
                    'user_id'                => Auth::id(),
                    'experience_category_id' => $validated['experience_category_id'],
                    'judul'                  => $validated['judul'],
                    'deskripsi'              => $validated['deskripsi'] ?? null,
                    'tahun'                  => $validated['tahun'] ?? null,
                ]);

                $portfolio->skills()->sync($validated['skill_ids'] ?? []);

                $this->saveAttachments($request, $portfolio, $stored);
            });
        } catch (Throwable $e) {
            // Hapus file yang sudah terlanjur diupload kalau transaksi gagal
            Storage::disk('public')->delete($stored);
            throw $e;
        }

        return redirect()
            ->route('mahasiswa.portofolio.index')
            ->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Portfolio $portofolio)
    {
        $this->authorizeOwner($portofolio);

        $portofolio->load(['skills', 'attachments']);

        return view('mahasiswa.portofolio.edit', [
            'portfolio'  => $portofolio,
            'categories' => ExperienceCategory::orderBy('nama_kategori')->get(),
            'skills'     => Skill::orderBy('nama_skill')->get(),
        ]);
    }

    public function update(Request $request, Portfolio $portofolio)
    {
        $this->authorizeOwner($portofolio);

        $validated = $request->validate(
            $this->rules() + [
                'hapus_lampiran'   => ['nullable', 'array'],
                'hapus_lampiran.*' => ['integer'],
            ],
            $this->messages()
        );

        $stored  = [];
        $deleted = [];

        try {
            DB::transaction(function () use ($request, $validated, $portofolio, &$stored, &$deleted) {
                $portofolio->update([
                    'experience_category_id' => $validated['experience_category_id'],
                    'judul'                  => $validated['judul'],
                    'deskripsi'              => $validated['deskripsi'] ?? null,
                    'tahun'                  => $validated['tahun'] ?? null,
                ]);

                $portofolio->skills()->sync($validated['skill_ids'] ?? []);

                // Hapus lampiran yang dicentang (hanya milik portofolio ini)
                if (! empty($validated['hapus_lampiran'])) {
                    $toDelete = $portofolio->attachments()
                        ->whereIn('id', $validated['hapus_lampiran'])
                        ->get();

                    foreach ($toDelete as $att) {
                        if ($att->path_file) {
                            $deleted[] = $att->path_file;
                        }
                        $att->delete();
                    }
                }

                $this->saveAttachments($request, $portofolio, $stored);
            });
        } catch (Throwable $e) {
            Storage::disk('public')->delete($stored);
            throw $e;
        }

        // File lama baru dihapus dari disk setelah transaksi sukses
        Storage::disk('public')->delete($deleted);

        return redirect()
            ->route('mahasiswa.portofolio.index')
            ->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portofolio)
    {
        $this->authorizeOwner($portofolio);

        $files = $portofolio->attachments()
            ->whereNotNull('path_file')
            ->pluck('path_file')
            ->all();

        // portfolio_skill dan portfolio_attachments ikut terhapus (cascadeOnDelete)
        $portofolio->delete();

        Storage::disk('public')->delete($files);

        return redirect()
            ->route('mahasiswa.portofolio.index')
            ->with('success', 'Portofolio berhasil dihapus.');
    }

    // ------------------------------------------------------------------

    private function authorizeOwner(Portfolio $portfolio): void
    {
        abort_unless((int) $portfolio->user_id === (int) Auth::id(), 403);
    }

    private function saveAttachments(Request $request, Portfolio $portfolio, array &$stored): void
    {
        foreach ($request->input('lampiran', []) as $i => $row) {
            if (($row['tipe'] ?? null) === 'file') {
                $file = $request->file("lampiran.$i.file");
                $path = $file->store('portfolio', 'public');
                $stored[] = $path;

                $portfolio->attachments()->create([
                    'tipe_lampiran' => 'file',
                    'nama_file'     => $row['nama_file'],
                    'path_file'     => $path,
                    'url'           => null,
                ]);
            } else {
                $portfolio->attachments()->create([
                    'tipe_lampiran' => 'link',
                    'nama_file'     => $row['nama_file'],
                    'path_file'     => null,
                    'url'           => $row['url'],
                ]);
            }
        }
    }

    private function rules(): array
    {
        return [
            'experience_category_id' => ['required', 'exists:experience_categories,id'],
            'judul'                  => ['required', 'string', 'max:150'],
            'deskripsi'              => ['nullable', 'string', 'max:2000'],
            'tahun'                  => ['nullable', 'integer', 'between:1990,' . ((int) date('Y') + 1)],

            'skill_ids'              => ['nullable', 'array'],
            'skill_ids.*'            => ['integer', 'exists:skills,id'],

            'lampiran'               => ['nullable', 'array'],
            'lampiran.*.tipe'        => ['required', 'in:file,link'],
            'lampiran.*.nama_file'   => ['required', 'string', 'max:255'],
            'lampiran.*.url'         => ['required_if:lampiran.*.tipe,link', 'nullable', 'url', 'max:255'],
            'lampiran.*.file'        => ['required_if:lampiran.*.tipe,file', 'nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ];
    }

    private function messages(): array
    {
        return [
            'experience_category_id.required' => 'Kategori pengalaman wajib dipilih.',
            'experience_category_id.exists'   => 'Kategori tidak valid.',
            'judul.required'                  => 'Judul wajib diisi.',
            'judul.max'                       => 'Judul maksimal 150 karakter.',
            'tahun.between'                   => 'Tahun tidak valid.',
            'skill_ids.*.exists'              => 'Skill tidak valid.',
            'lampiran.*.tipe.in'              => 'Tipe lampiran harus file atau tautan.',
            'lampiran.*.nama_file.required'   => 'Nama lampiran wajib diisi.',
            'lampiran.*.url.required_if'      => 'URL wajib diisi untuk lampiran tautan.',
            'lampiran.*.url.url'              => 'Format URL tidak valid.',
            'lampiran.*.file.required_if'     => 'File wajib diunggah untuk lampiran file.',
            'lampiran.*.file.mimes'           => 'File harus berformat PDF, JPG, atau PNG.',
            'lampiran.*.file.max'             => 'Ukuran file maksimal 5 MB.',
        ];
    }
}
