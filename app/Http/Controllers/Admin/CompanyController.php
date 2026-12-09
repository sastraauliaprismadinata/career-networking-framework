<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CompanyController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil kata kunci dari form pencarian
        $keyword = trim((string) $request->query('q', ''));

        // 2. Ambil data perusahaan (search + pagination)
        $companies = Company::query()
            ->withCount('hrProfiles')
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_perusahaan', 'ILIKE', "%{$keyword}%")
                        ->orWhere('industri', 'ILIKE', "%{$keyword}%")
                        ->orWhere('lokasi_kota', 'ILIKE', "%{$keyword}%");
                });
            })
            ->orderBy('nama_perusahaan')
            ->paginate(10)
            ->withQueryString();

        // 3. Kirim ke Blade
        return view('admin.companies.index', compact('companies', 'keyword'));
    }

    public function create()
{
    $company = null;

    return view('admin.companies.create', compact('company'));
}

    public function store(Request $request)
    {
        // 1. Validasi input
        $data = $request->validate($this->rules());

        // 2. Periksa duplikat nama tanpa membedakan kapital
        $this->cekNamaDuplikat($data['nama_perusahaan']);

        // 3. Simpan logo (jika ada) ke storage/app/public/logos
        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        // 4. Simpan ke tabel companies
        $data['nama_perusahaan'] = trim($data['nama_perusahaan']);
        Company::create($data);

        return redirect()
            ->route('admin.companies.index')
            ->with('success', 'Perusahaan berhasil ditambahkan.');
    }

   public function edit($id)
{
    $company = Company::findOrFail($id);

    return view('admin.companies.edit', compact('company'));
}

    public function update(Request $request, int $id)
    {
        // 1. Ambil perusahaan yang akan diperbarui
        $company = Company::findOrFail($id);

        // 2. Validasi (abaikan data milik perusahaan ini sendiri)
        $data = $request->validate($this->rules($company->id));
        $this->cekNamaDuplikat($data['nama_perusahaan'], $company->id);

        // 3. Ganti logo bila ada file baru (hapus file lama)
        if ($request->hasFile('logo')) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        // 4. Perbarui data
        $data['nama_perusahaan'] = trim($data['nama_perusahaan']);
        $company->update($data);

        return redirect()
            ->route('admin.companies.index')
            ->with('success', 'Perusahaan berhasil diperbarui.');
    }

    public function destroy(int $id)
    {
        // 1. Cari perusahaan
        $company = Company::findOrFail($id);

        // 2. Perusahaan yang sudah terhubung dengan akun HR tidak boleh dihapus
        if ($company->hrProfiles()->exists()) {
            return redirect()
                ->route('admin.companies.index')
                ->with(
                    'error',
                    'Perusahaan tidak dapat dihapus karena sudah terhubung dengan akun HR.'
                );
        }

        // 3. Hapus file logo lalu datanya
        $logo = $company->logo;
        $company->delete();

        if ($logo) {
            Storage::disk('public')->delete($logo);
        }

        return redirect()
            ->route('admin.companies.index')
            ->with('success', 'Perusahaan berhasil dihapus.');
    }

    /**
     * Aturan validasi untuk store dan update.
     */
    private function rules(?int $ignoreId = null): array
    {
        return [
            'nama_perusahaan' => [
                'required',
                'string',
                'max:150',
                Rule::unique('companies', 'nama_perusahaan')->ignore($ignoreId),
            ],
            'industri' => ['required', 'string', 'max:100'],
            'lokasi_kota' => ['nullable', 'string', 'max:100'],
            'deskripsi' => ['nullable', 'string'],
            'website' => ['nullable', 'url', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status_perusahaan' => ['required', Rule::in(Company::STATUS_OPTIONS)],
        ];
    }

    /**
     * Cek nama duplikat tanpa membedakan huruf besar/kecil.
     */
    private function cekNamaDuplikat(string $nama, ?int $ignoreId = null): void
    {
        $exists = Company::whereRaw(
            'LOWER(BTRIM(nama_perusahaan)) = LOWER(BTRIM(?))',
            [$nama]
        )
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'nama_perusahaan' => 'Nama perusahaan sudah terdaftar.',
            ]);
        }
    }
}
