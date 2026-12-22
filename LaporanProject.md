# Laporan Dokumentasi Kode Proyek: Career Networking & Talent Discovery Platform (UNAIR Talent IT)

<!-- > Dokumentasi teknis menyeluruh atas seluruh file yang dibuat dan di-commit oleh **seluruh anggota tim** pada tujuh bagian inti aplikasi: `/controller`, `/middleware`, `/models`, `/migrations`, `/seeders`, `/views` (seluruh file `.blade.php` di dalamnya), dan `routes/web.php`. -->

<!-- --- -->

## Daftar Isi

1. [Controller (`app/Http/Controllers/` — 20 file)](#1-controller-apphttpcontrollers--20-file)
2. [Middleware (`app/Http/Middleware/` — 2 file)](#2-middleware-apphttpmiddleware--2-file)
3. [Models (`app/Models/` — 10 file)](#3-models-appmodels--10-file)
4. [Migrations (`database/migrations/` — 18 file)](#4-migrations-databasemigrations--18-file)
5. [Seeders (`database/seeders/` — 7 file)](#5-seeders-databaseseeders--7-file)
6. [Views (`resources/views/` — 46 file `.blade.php`)](#6-views-resourcesviews--46-file-bladephp)
7. [Routes (`routes/web.php` — 66 route web)](#7-routes-routeswebphp--66-route-web)

<!-- > **Cakupan Dokumentasi**: Total **104 file** kode sumber dari seluruh anggota tim (**Sastra Aulia Prismadinata**, **Naura Putri Prasanti**, **Dava Celica Gladys**, dan **Syahrisam Rafif Thufail**). File di luar daftar di atas tidak disertakan sesuai ruang lingkup laporan. -->

---

## 1. Controller (`app/Http/Controllers/` — 20 file)

<!-- ### 1.1 `app/Http/Controllers/Controller.php`
- **Fungsi**: Kelas abstrak induk (`abstract class`) bawaan Laravel yang di-extend oleh seluruh controller aplikasi.
- **Cuplikan Kode**:
```php
abstract class Controller
{
    //
}
```
- **Penjelasan**: Menjadi titik pewarisan dasar seluruh controller di bawah `App\Http\Controllers`.

--- -->

### 1.2 `app/Http/Controllers/AuthController.php` *(Auth & T1 — Sastra)*
- **Fungsi**: Mengelola autentikasi pengguna (`showLogin`, `login`, `logout`) serta registrasi akun `Student` dan `HR` (`showRegister`, `register`), termasuk pendaftaran perusahaan baru berstatus `Inactive` secara transaksional.
- **Method Publik**:
  - `showLogin()`: Menampilkan view `auth.login`.
  - `login(Request $request)`: Memvalidasi kredensial (`Auth::attempt`), memeriksa role valid, mewajibkan `status_persetujuan_hr === 'Approved'` khusus HR dan `status_akun === 'Active'` untuk semua role. Jika ditolak, memanggil helper `rejectLogin()` (logout, invalidate session, regenerate CSRF token). Jika lolos, regenerasi session dan redirect ke `auth.home`.
  - `logout(Request $request)`: Logout, invalidate session, regenerate token, redirect ke `login`.
  - `showRegister()`: Mengirim daftar perusahaan `Active` ke view `auth.register`.
  - `register(Request $request)`: Validasi dinamis berdasarkan `role` (`Student`/`HR`) dan `company_mode` (`existing`/`new`). Menyimpan perusahaan baru (jika `new`), `User`, serta profil (`student_profiles` atau `hr_profiles`) secara atomik di dalam `DB::transaction()`.
- **Cuplikan Kode Krusial**:
```php
        // 5. Khusus HR, wajib disetujui Admin
        if (
            $role === 'HR' &&
            $user->status_persetujuan_hr !== 'Approved'
        ) {
            return $this->rejectLogin(
                $request,
                'Akun HR belum disetujui oleh Admin.'
            );
        }

        // 6. Semua akun wajib aktif
        if ($user->status_akun !== 'Active') {
            return $this->rejectLogin(
                $request,
                'Akun tidak aktif. Hubungi Admin.'
            );
        }

        // 7. Regenerasi session setelah login
        $request->session()->regenerate();

        return redirect()->route('auth.home');
```
```php
                    $existingCompany = DB::table('companies')
                        ->whereRaw(
                            "LOWER(REGEXP_REPLACE(
                                BTRIM(nama_perusahaan),
                                '[[:space:]]+',
                                ' ',
                                'g'
                            )) = ?",
                            [mb_strtolower($companyName)]
                        )
                        ->first();
```
- **Penjelasan**: Saat login, verifikasi status dilakukan **setelah** kredensial cocok agar akun nonaktif/belum disetujui tetap ditolak. Saat registrasi HR mode `new`, normalisasi regex PostgreSQL mencegah duplikasi nama perusahaan akibat perbedaan huruf besar/kecil maupun spasi berlebih.

---

### 1.3 `app/Http/Controllers/DashboardController.php` *(Duplikat Namespace)*
- **Fungsi**: File duplikat yang mendeklarasikan `namespace App\Http\Controllers\Student;` meski berada di folder root `app/Http/Controllers/` (tidak direferensikan oleh route aktif).
- **Method Publik**: `index()` — menghitung `invitations_total`, `invitations_pending` (`whereIn(['Pending', 'Menunggu Respons'])`), `results_total` (`Accepted`/`Rejected`), dan `reschedule_total` menggunakan `(clone $invitations)`.
- **Cuplikan Kode**:
```php
        if ($studentProfile) {
            $invitations = DB::table('interview_invitations')
                ->where('student_id', $studentProfile->id);

            $stats['invitations_total'] = (clone $invitations)->count();

            $stats['invitations_pending'] = (clone $invitations)
                ->whereIn('status_undangan', ['Pending', 'Menunggu Respons'])
                ->count();

            $stats['results_total'] = (clone $invitations)
                ->whereIn('hasil_akhir', ['Accepted', 'Rejected'])
                ->count();

            $stats['reschedule_total'] = DB::table('interview_reschedules')
                ->join('interview_invitations', 'interview_reschedules.interview_invitation_id', '=', 'interview_invitations.id')
                ->where('interview_invitations.student_id', $studentProfile->id)
                ->count();
        }
```
- **Penjelasan**: Penggunaan `(clone $invitations)` mencegah query builder termutasi antar perhitungan. Karena ketidaksesuaian lokasi PSR-4, controller ini sebaiknya dirapikan atau dihapus bila tidak lagi dipakai.

---

### 1.4 `app/Http/Controllers/LandingController.php` *(Landing Publik — Naura)*
- **Fungsi**: Menyediakan data statistik publik (`skills` dan `companies`) untuk halaman landing `dashboard.blade.php` dengan perlindungan *graceful degradation*.
- **Cuplikan Kode**:
```php
    public function index()
    {
        try {
            $stats = [
                'skills'    => Skill::count(),
                'companies' => Company::count(),
            ];
        } catch (\Throwable $e) {
            report($e);
            $stats = null; // landing tetap tampil tanpa statistik
        }

        return view('dashboard', compact('stats'));
    }
```
- **Penjelasan**: Apabila koneksi/query database gagal, halaman landing tetap dirender normal tanpa angka statistik sementara error tetap dicatat ke log aplikasi.

---

### 1.5 `app/Http/Controllers/LaporanController.php` *(Laporan Query Builder — Rafif)*
- **Fungsi**: Menghasilkan laporan rekapitulasi untuk `Admin` (seluruh perusahaan) dan `HR` (hanya perusahaan tempat HR bekerja) menggunakan Query Builder.
- **Method Publik**: `index(Request $request)` — melakukan pengecekan role ulang (*defense-in-depth*), menjalankan 2 query agregasi (`$skillReport` dan `$recruitmentReport`), dan memfilter `$recruitmentQuery` berdasarkan `company_id` HR jika `$isHr`.
- **Cuplikan Kode**:
```php
        $skillReport = DB::table('skills')
            ->leftJoin('portfolio_skill', 'skills.id', '=', 'portfolio_skill.skill_id')
            ->leftJoin('portfolios', 'portfolio_skill.portfolio_id', '=', 'portfolios.id')
            ->select(
                'skills.id as id_skill',
                'skills.nama_skill',
                'skills.kategori_teknis',
                DB::raw('COUNT(DISTINCT portfolios.user_id) as total_students'),
                DB::raw('COUNT(DISTINCT portfolios.id) as total_portfolios')
            )
            ->groupBy('skills.id', 'skills.nama_skill', 'skills.kategori_teknis')
            ->orderByDesc('total_students')
            ->get();

        $recruitmentQuery = DB::table('companies')
            ->leftJoin('hr_profiles', 'companies.id', '=', 'hr_profiles.company_id')
            ->leftJoin('interview_invitations', 'hr_profiles.id', '=', 'interview_invitations.hr_id')
            ->select(
                'companies.id as id_company',
                'companies.nama_perusahaan',
                'companies.industri',
                DB::raw('COUNT(DISTINCT interview_invitations.id) as total_invited'),
                DB::raw("COUNT(DISTINCT CASE WHEN interview_invitations.hasil_akhir = 'Accepted' THEN interview_invitations.id END) as total_accepted"),
                DB::raw("COUNT(DISTINCT CASE WHEN interview_invitations.hasil_akhir = 'Rejected' THEN interview_invitations.id END) as total_rejected"),
                DB::raw("COUNT(DISTINCT CASE WHEN interview_invitations.hasil_akhir = 'Pending' THEN interview_invitations.id END) as total_pending")
            )
            ->groupBy('companies.id', 'companies.nama_perusahaan', 'companies.industri')
            ->orderByDesc('total_accepted');
```
- **Penjelasan**: `leftJoin` memastikan skill tanpa portofolio dan perusahaan tanpa undangan tetap tampil dengan nilai `0`. `COUNT(DISTINCT ...)` mencegah penghitungan ganda dari relasi one-to-many, sedangkan `CASE WHEN` mengelompokkan jumlah berdasarkan status akhir dalam satu query. *(Catatan: jika user HR tidak punya baris `hr_profiles`, filter `company_id` belum dijalankan.)*

---

### 1.6 `app/Http/Controllers/SkillController.php` *(M1 — Sastra)*
- **Fungsi**: Daftar publik keahlian (`index` untuk semua role termasuk Guest) serta CRUD Master Keahlian oleh Admin (`create`, `store`, `edit`, `update`, `destroy`).
- **Cuplikan Kode**:
```php
        // Periksa duplikat tanpa membedakan kapital
        $exists = Skill::whereRaw(
            'LOWER(BTRIM(nama_skill)) = LOWER(BTRIM(?))',
            [$data['nama_skill']]
        )->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'nama_skill' => 'Nama keahlian sudah terdaftar.',
            ]);
        }
```
```php
        // Periksa apakah skill digunakan portofolio
        $isUsed = DB::table('portfolio_skill')
            ->where('skill_id', $skill->id)
            ->exists();

        if ($isUsed) {
            return redirect()
                ->route('skills.index')
                ->with(
                    'error',
                    'Keahlian tidak dapat dihapus karena digunakan dalam portofolio mahasiswa.'
                );
        }

        $skill->delete();
```
- **Penjelasan**: Pencarian memakai `ILIKE` PostgreSQL dengan pagination 10. Cek `LOWER(BTRIM(...))` menutup celah *case-sensitivity* pada `unique` PostgreSQL, sedangkan pengecekan `portfolio_skill` menjaga integritas data saat penghapusan.

---

### 1.7 `app/Http/Controllers/InterviewScheduleController.php` *(T4 — Rafif)*
- **Fungsi**: Mengelola respons undangan wawancara mahasiswa (terima/tolak), pengajuan reschedule maksimal 2 kali, serta review reschedule oleh HR secara transaksional.
- **Method Publik**: `studentInvitations()`, `respondInvitation()`, `requestReschedule()`, `hrReschedules()`, `reviewReschedule()`.
- **Cuplikan Kode**:
```php
        $reschedules = DB::table('interview_reschedules')
            ->where('interview_invitation_id', $id)
            ->orderBy('urutan_pengajuan', 'asc')
            ->get();

        $totalPengajuan = $reschedules->count();

        if ($totalPengajuan >= 2) {
            return back()->with('error', 'Batas maksimal pengajuan reschedule (2 kali) telah tercapai.');
        }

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
```
```php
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
```
- **Penjelasan**: Menegakkan aturan bisnis T4 secara atomik: maksimal 2x reschedule, pengajuan ke-2 hanya dibuka jika ke-1 ditolak, persetujuan HR otomatis mengganti `jadwal_wawancara` utama menjadi `jadwal_usulan` dan mengubah status ke `'Accepted'`, sedangkan penolakan ke-2 mengakhiri undangan (`'Berakhir'`).

---

### 1.8 `app/Http/Controllers/SelectionResultController.php` *(T5 — Rafif)*
- **Fungsi**: Mengelola pencatatan keputusan akhir seleksi magang oleh HR (`Accepted`/`Rejected`) dan pemilihan satu perusahaan magang oleh mahasiswa (*single offer lock*).
- **Method Publik**: `hrIndex()`, `storeDecision()`, `studentIndex()`, `acceptOffer()`.
- **Cuplikan Kode**:
```php
        $alreadySelected = DB::table('interview_invitations')
            ->where('student_id', $studentProfile->id)
            ->where('status_undangan', 'Offer Accepted')
            ->exists();

        if ($alreadySelected) {
            return back()->with('error', 'Anda sudah memilih satu perusahaan untuk menjalani magang dan tidak dapat memilih tawaran lain.');
        }

        DB::transaction(function () use ($chosenInvitation, $studentProfile) {
            // 1. Tandai tawaran yang dipilih sebagai pilihan resmi
            DB::table('interview_invitations')
                ->where('id', $chosenInvitation->id)
                ->update(['status_undangan' => 'Offer Accepted', 'updated_at' => now()]);

            // 2. Tutup seluruh proses aktif lainnya milik mahasiswa
            DB::table('interview_invitations')
                ->where('student_id', $studentProfile->id)
                ->where('id', '!=', $chosenInvitation->id)
                ->whereNotIn('status_undangan', ['Declined', 'Berakhir', 'Closed by Candidate'])
                ->update([
                    'status_undangan' => 'Closed by Candidate',
                    'catatan_mahasiswa' => 'Ditutup otomatis karena mahasiswa telah menerima tawaran magang di perusahaan lain.',
                    'updated_at' => now(),
                ]);

            // 3. Nonaktifkan status Open to Opportunities
            DB::table('student_profiles')
                ->where('id', $studentProfile->id)
                ->update(['is_available' => false, 'updated_at' => now()]);
        });
```
- **Penjelasan**: Ketiga perubahan dieksekusi di dalam satu `DB::transaction()` sehingga mahasiswa dijamin hanya bisa mengunci tepat satu perusahaan magang, sementara tawaran paralel lainnya otomatis ditutup dan status ketersediaan mahasiswa dimatikan.

---

### 1.9 `app/Http/Controllers/Admin/CompanyController.php` *(M3 — Dava)*
- **Fungsi**: Mengelola CRUD Master Perusahaan (`index`, `create`, `store`, `edit`, `update`, `destroy`), pencarian `ILIKE`, jumlah HR (`withCount('hrProfiles')`), siklus hidup file logo di `Storage::disk('public')` (`logos/`), validasi duplikat case-insensitive, dan proteksi hapus.
- **Cuplikan Kode**:
```php
        if ($request->hasFile('logo')) {
            if ($company->logo) {
                Storage::disk('public')->delete($company->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $data['nama_perusahaan'] = trim($data['nama_perusahaan']);
        $company->update($data);
```
```php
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
```
- **Penjelasan**: Menghapus logo lama saat diganti atau setelah record berhasil dihapus. Perusahaan yang masih memiliki relasi `hrProfiles` ditolak untuk dihapus.

---

### 1.10 `app/Http/Controllers/Admin/DashboardController.php` *(Dashboard Admin)*
- **Fungsi**: Menampilkan ringkasan akun aktif (Student & HR), master data (skills, categories, companies), dan total undangan wawancara dengan isolasi error per bagian.
- **Cuplikan Kode**:
```php
    private function section(callable $loader): array
    {
        try {
            return ['error' => false, 'data' => $loader()];
        } catch (\Throwable $e) {
            report($e);

            return ['error' => true, 'data' => null];
        }
    }

    private function accountOverview(): array
    {
        $totals = DB::table('users')
            ->join('roles', 'roles.id', '=', 'users.role_id')
            ->where('users.status_akun', 'Active')
            ->where(function ($q) {
                $q->where('roles.nama_role', 'Student')
                    ->orWhere(function ($q) {
                        $q->where('roles.nama_role', 'HR')
                            ->where('users.status_persetujuan_hr', 'Approved');
                    });
            })
            ->select('roles.nama_role', DB::raw('COUNT(*) as total'))
            ->groupBy('roles.nama_role')
            ->pluck('total', 'nama_role');

        return [
            'students' => (int) ($totals['Student'] ?? 0),
            'hr'       => (int) ($totals['HR'] ?? 0),
        ];
    }
```
- **Penjelasan**: Bila satu bagian gagal query, dua bagian dashboard lain tetap tampil normal. Definisi HR aktif diselaraskan penuh dengan middleware `EnsureActiveAccount`.

---

### 1.11 `app/Http/Controllers/Admin/ExperienceCategoryController.php` *(M2 — Naura)*
- **Fungsi**: CRUD Master Kategori Pengalaman memakai **Eloquent Route Model Binding** (`$kategori_pengalaman`), pencarian `ilike`, `withCount('portfolios')`, validasi unik dengan pesan Indonesia kustom, dan proteksi hapus bila masih dipakai portofolio.
- **Cuplikan Kode**:
```php
    public function destroy(ExperienceCategory $kategori_pengalaman)
    {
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
```
- **Penjelasan**: Mencegah kegagalan foreign key dengan mengembalikan pesan flash yang jelas ketika kategori sudah terpakai pada portofolio mahasiswa.

---

### 1.12 `app/Http/Controllers/Admin/HrApprovalController.php` *(T1 — Sastra)*
- **Fungsi**: Mengelola daftar (`index`), detail (`show`), persetujuan (`approve`), dan penolakan (`reject`) akun HR berstatus `Pending` menggunakan *pessimistic locking* (`lockForUpdate()`).
- **Cuplikan Kode**:
```php
            $company = DB::table('companies')
                ->where('id', $hr->company_id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($company->status_perusahaan === 'Inactive') {
                $hasOtherHr = DB::table('hr_profiles')
                    ->where('company_id', $company->id)
                    ->where('user_id', '!=', $hr->id)
                    ->exists();

                if ($hasOtherHr) {
                    throw ValidationException::withMessages([
                        'verify_company' =>
                        'Perusahaan terhubung dengan akun HR lain. '
                            . 'Periksa melalui Master Perusahaan.',
                    ]);
                }

                $request->validate([
                    'verify_company' => ['required', 'accepted'],
                ]);

                DB::table('companies')
                    ->where('id', $company->id)
                    ->update(['status_perusahaan' => 'Active', 'updated_at' => now()]);
            }

            DB::table('users')
                ->where('id', $hr->id)
                ->where('status_persetujuan_hr', 'Pending')
                ->update([
                    'status_akun' => 'Active',
                    'status_persetujuan_hr' => 'Approved',
                    'updated_at' => now(),
                ]);
```
- **Penjelasan**: Mengunci baris HR & perusahaan dalam satu transaksi guna mencegah *race condition* persetujuan ganda. Perusahaan `Inactive` hanya dapat diaktifkan jika tidak terbagi dengan HR lain dan Admin mencentang konfirmasi `verify_company`. Pada `reject()`, status perusahaan sengaja tidak diubah.

---

### 1.13 `app/Http/Controllers/Admin/SkillSuggestionReviewController.php` *(M1 — Sastra)*
- **Fungsi**: Antrean review usulan skill mahasiswa (`index` FIFO, `approve`, `reject`).
- **Cuplikan Kode**:
```php
        DB::transaction(function () use ($id) {
            $suggestion = DB::table('skill_suggestions')
                ->where('id', $id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($suggestion->status !== 'Pending') {
                throw ValidationException::withMessages([
                    'status' => 'Usulan ini sudah diproses.',
                ]);
            }

            $namaSkill = trim(preg_replace('/\s+/u', ' ', $suggestion->nama_skill));
            // ... cek duplikat regex PostgreSQL pada tabel skills ...

            Skill::create([
                'nama_skill' => $namaSkill,
                'kategori_teknis' => $suggestion->kategori_teknis,
            ]);

            DB::table('skill_suggestions')
                ->where('id', $id)
                ->update([
                    'status' => 'Approved',
                    'reviewed_by' => Auth::id(),
                    'reviewed_at' => now(),
                    'updated_at' => now(),
                ]);
        });
```
- **Penjelasan**: Persetujuan usulan otomatis mempromosikan skill ke master `skills`, sekaligus mencatat jejak audit (`reviewed_by`, `reviewed_at`). Pada `reject()`, `catatan_admin` opsional ikut disimpan.

---

### 1.14 `app/Http/Controllers/Hr/CandidateController.php` *(T3 — Dava)*
- **Fungsi**: Pencarian & filter kandidat mahasiswa aktif (`index`) dan tampilan profil/portofolio lengkap kandidat (`show`).
- **Cuplikan Kode**:
```php
        $candidates = DB::table('student_profiles as sp')
            ->join('users as u', 'u.id', '=', 'sp.user_id')
            ->where('u.status_akun', 'Active')
            ->when($onlyOpen, fn ($q) => $q->where('sp.is_available', true))
            ->when($keyword !== '', fn ($q) => $q->where('u.name', 'ILIKE', "%{$keyword}%"))
            ->when($skillId, function ($q) use ($skillId) {
                $q->whereExists(function ($sub) use ($skillId) {
                    $sub->select(DB::raw(1))
                        ->from('portfolios as p')
                        ->join('portfolio_skill as ps', 'ps.portfolio_id', '=', 'p.id')
                        ->whereColumn('p.user_id', 'sp.user_id')
                        ->where('ps.skill_id', $skillId);
                });
            })
            ->select('sp.id', 'sp.user_id', 'u.name', 'sp.angkatan', 'sp.bio', 'sp.is_available')
            ->orderBy('u.name')
            ->paginate(10)
            ->withQueryString();

        $skillsByStudent = DB::table('portfolios as p')
            ->join('portfolio_skill as ps', 'ps.portfolio_id', '=', 'p.id')
            ->join('skills as s', 's.id', '=', 'ps.skill_id')
            ->whereIn('p.user_id', $candidates->pluck('user_id'))
            ->select('p.user_id', 's.nama_skill')
            ->distinct()
            ->get()
            ->groupBy('user_id');
```
- **Penjelasan**: `whereExists` mencegah duplikasi baris saat kandidat punya banyak portofolio dengan skill sama. Batch query `whereIn` + `groupBy('user_id')` menghilangkan masalah **N+1 query**.

---

### 1.15 `app/Http/Controllers/Hr/DashboardController.php` *(Dashboard HR — Rafif)*
- **Fungsi**: Menghitung 4 statistik aktivitas rekrutmen yang di-scope ke `hr_id` pengguna yang login (`invitations_total`, `invitations_pending`, `reschedule_pending`, `selection_pending`).
- **Cuplikan Kode**:
```php
        if ($hrProfile) {
            $stats['invitations_total'] = DB::table('interview_invitations')
                ->where('hr_id', $hrProfile->id)
                ->count();

            $stats['invitations_pending'] = DB::table('interview_invitations')
                ->where('hr_id', $hrProfile->id)
                ->whereIn('status_undangan', ['Pending', 'Sent', 'Menunggu'])
                ->count();

            $stats['reschedule_pending'] = DB::table('interview_reschedules')
                ->join('interview_invitations', 'interview_reschedules.interview_invitation_id', '=', 'interview_invitations.id')
                ->where('interview_invitations.hr_id', $hrProfile->id)
                ->whereIn('interview_reschedules.status_reschedule', ['Pending', 'Menunggu'])
                ->count();

            $stats['selection_pending'] = DB::table('interview_invitations')
                ->where('hr_id', $hrProfile->id)
                ->where('hasil_akhir', 'Pending')
                ->whereNotIn('status_undangan', ['Declined', 'Rejected', 'Expired', 'Ditolak'])
                ->count();
        }
```
- **Penjelasan**: Jika profil HR belum ada, nilai default tetap `0` agar halaman dashboard tidak crash.

---

### 1.16 `app/Http/Controllers/Hr/InvitationController.php` *(T3 — Dava)*
- **Fungsi**: Mengelola daftar (`index`), form (`create`), dan pengiriman (`store`) undangan wawancara HR ke mahasiswa aktif.
- **Cuplikan Kode**:
```php
    private function hrId(): int
    {
        $hrId = DB::table('hr_profiles')->where('user_id', Auth::id())->value('id');
        abort_if(! $hrId, 403);

        $statusHr = Auth::user()->status_persetujuan_hr ?? null;
        abort_if(in_array($statusHr, ['Pending', 'Rejected'], true), 403, 'Akun HR belum disetujui Admin.');

        return (int) $hrId;
    }
```
```php
            'lokasi_atau_link' => array_filter([
                'required', 'string', 'max:500',
                Rule::when($request->input('metode_wawancara') === 'Online', ['url']),
            ]),
            'batas_respons' => ['required', 'date', 'after:now', 'before:jadwal_wawancara'],
```
```php
        $ganda = DB::table('interview_invitations')
            ->where('hr_id', $hrId)
            ->where('student_id', $data['student_id'])
            ->whereRaw('LOWER(posisi_magang) = ?', [mb_strtolower(trim($data['posisi_magang']))])
            ->whereIn('status_undangan', ['Pending', 'Accepted'])
            ->where('hasil_akhir', 'Pending')
            ->exists();
```
- **Penjelasan**: Validasi kondisional `Rule::when` mewajibkan URL valid hanya untuk metode `Online`. Guard `$ganda` mencegah duplikasi undangan aktif untuk kombinasi mahasiswa & posisi yang sama, sementara `ownedShortlistRow()` mencegah penautan shortlist milik HR lain.

---

### 1.17 `app/Http/Controllers/Hr/ShortlistController.php` *(T3 — Dava)*
- **Fungsi**: Mengelola folder shortlist (`index`, `store`, `show`, `destroy`) dan anggota kandidat (`addCandidate`, `removeCandidate`).
- **Cuplikan Kode**:
```php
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
```
- **Penjelasan**: Seluruh method dilindungi `ownedList()` (404 bila bukan milik HR). Penghapusan dilakukan anak-lalu-induk dalam `DB::transaction()` karena foreign key `candidate_shortlists` bersifat `restrict`.

---

### 1.18 `app/Http/Controllers/Student/DashboardController.php` *(Dashboard Student — Rafif)*
- **Fungsi**: Controller aktif untuk menampilkan ringkasan statistik mahasiswa (`invitations_total`, `invitations_pending`, `reschedule_total`, `results_total`).
- **Cuplikan Kode**:
```php
if ($studentProfile) {
    $stats['invitations_total'] = DB::table('interview_invitations')
        ->where('student_id', $studentProfile->id)
        ->count();

    $stats['invitations_pending'] = DB::table('interview_invitations')
        ->where('student_id', $studentProfile->id)
        ->where('status_undangan', 'Pending')
        ->count();

    $stats['reschedule_total'] = DB::table('interview_reschedules')
        ->join('interview_invitations', 'interview_reschedules.interview_invitation_id', '=', 'interview_invitations.id')
        ->where('interview_invitations.student_id', $studentProfile->id)
        ->count();

    $stats['results_total'] = DB::table('interview_invitations')
        ->where('student_id', $studentProfile->id)
        ->whereIn('hasil_akhir', ['Accepted', 'Rejected'])
        ->count();
}

return view('student.dashboard.index', compact('stats'));
        return view('student.dashboard.index');
```
- **Penjelasan**: Terdapat satu baris `return` duplikat (*unreachable code*) di akhir method yang tidak pernah dieksekusi karena sudah didahului `return view('student.dashboard.index', compact('stats'));`.

---

### 1.19 `app/Http/Controllers/Student/PortfolioController.php` *(T2 — Naura)*
- **Fungsi**: CRUD portofolio milik mahasiswa login (`index`, `create`, `store`, `edit`, `update`, `destroy`), relasi M:N `skills` (`sync`), multi-lampiran campuran (`file` PDF/JPG/PNG maks 5 MB ke disk `public` atau `link` URL), otorisasi pemilik (`authorizeOwner()`, 403), dan *two-phase file cleanup*.
- **Cuplikan Kode**:
```php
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
```
- **Penjelasan**: Bila transaksi gagal, file baru yang terlanjur terunggah langsung dihapus (`$stored`); sebaliknya file lama (`$deleted`) baru dihapus dari disk setelah commit database sukses.

---

### 1.20 `app/Http/Controllers/Student/SkillSuggestionController.php` *(M1 — Sastra)*
- **Fungsi**: Memungkinkan mahasiswa melihat riwayat usulan skill (`index`) dan mengajukan keahlian baru (`store`).
- **Cuplikan Kode**:
```php
        $namaSkill = trim(preg_replace('/\s+/u', ' ', $data['nama_skill']));

        $exists = DB::table('skills')
            ->whereRaw('LOWER(BTRIM(nama_skill)) = LOWER(?)', [$namaSkill])
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'nama_skill' => 'Keahlian sudah tersedia di master.',
            ]);
        }

        $pending = DB::table('skill_suggestions')
            ->whereRaw('LOWER(BTRIM(nama_skill)) = LOWER(?)', [$namaSkill])
            ->where('status', 'Pending')
            ->exists();

        if ($pending) {
            throw ValidationException::withMessages([
                'nama_skill' => 'Keahlian ini sudah diajukan dan menunggu review Admin.',
            ]);
        }
```
- **Penjelasan**: Menjaga antrean review Admin tetap bersih dari usulan yang sudah ada di tabel `skills` maupun yang sedang menunggu review (`Pending`).

---

## 2. Middleware (`app/Http/Middleware/` — 2 file)

### 2.1 `app/Http/Middleware/CheckRole.php` *(RBAC — Sastra)*
- **Fungsi**: Membatasi akses route hanya bagi pengguna dengan `nama_role` yang termasuk dalam daftar parameter variadic `...$roles` (alias `'role'`).
- **Cuplikan Kode**:
```php
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $userRole = $user->role?->nama_role;

        if (!in_array($userRole, $roles, true)) {
            abort(403, 'Anda tidak memiliki akses ke halaman ini.');
        }

        return $next($request);
    }
```
- **Penjelasan**: Perbandingan ketat (`true`) memastikan pencocokan role bersifat *case-sensitive* dan menolak pengguna tanpa izin dengan kode HTTP `403`.

### 2.2 `app/Http/Middleware/EnsureActiveAccount.php` *(Auth/RBAC — Sastra)*
- **Fungsi**: Memastikan setiap pengguna terautentikasi memiliki role valid (`Admin`/`Student`/`HR`), `status_akun === 'Active'`, serta khusus HR wajib `status_persetujuan_hr === 'Approved'` (alias `'account.active'`).
- **Cuplikan Kode**:
```php
        $validRole = in_array($role, ['Admin', 'Student', 'HR'], true);
        $isActive = $user->status_akun === 'Active';
        $hrApproved = $role !== 'HR' || $user->status_persetujuan_hr === 'Approved';

        if (!$validRole || !$isActive || !$hrApproved) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Akun tidak aktif atau belum disetujui Admin.',
                ]);
        }
```
- **Penjelasan**: Pemeriksaan dijalankan di setiap request terproteksi. Jika status akun berubah saat sesi masih hidup, pengguna langsung di-logout, sesi diinvalidasi, dan CSRF token diregenerasi.

---

## 3. Models (`app/Models/` — 10 file)

> **Catatan**: Tabel `shortlist_lists`, `candidate_shortlists`, `interview_invitations`, dan `interview_reschedules` belum memiliki model Eloquent karena seluruh operasinya menggunakan Query Builder (`DB::table(...)`).

### 3.1 `app/Models/Company.php`
- **Fungsi**: Representasi tabel `companies` (M3).
- **Cuplikan Kode**:
```php
class Company extends Model
{
    protected $table = 'companies';

    public const STATUS_OPTIONS = ['Active', 'Inactive'];

    protected $fillable = [
        'nama_perusahaan', 'lokasi_kota', 'deskripsi', 'industri',
        'website', 'alamat', 'logo', 'status_perusahaan',
    ];

    public function hrProfiles(): HasMany
    {
        return $this->hasMany(HrProfile::class, 'company_id');
    }
}
```
- **Penjelasan**: Menyediakan konstanta `STATUS_OPTIONS` untuk validasi & dropdown form, serta relasi `hasMany` ke `HrProfile` via `company_id`.

### 3.2 `app/Models/ExperienceCategory.php`
- **Fungsi**: Representasi tabel `experience_categories` (M2).
- **Cuplikan Kode**:
```php
class ExperienceCategory extends Model
{
    protected $table = 'experience_categories';

    protected $fillable = ['nama_kategori', 'deskripsi'];

    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class, 'experience_category_id');
    }
}
```
- **Penjelasan**: Relasi `hasMany` ke `Portfolio` dipakai untuk menghitung `withCount('portfolios')` dan mencegah penghapusan kategori yang sudah digunakan.

### 3.3 `app/Models/HrProfile.php`
- **Fungsi**: Model penghubung 1:1 ke `User` dan N:1 ke `Company`.
- **Cuplikan Kode**:
```php
class HrProfile extends Model
{
    protected $table = 'hr_profiles';
    protected $fillable = ['user_id', 'company_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }
}
```
- **Penjelasan**: Memetakan akun HR ke perusahaan tempatnya bernaung.

### 3.4 `app/Models/Portfolio.php`
- **Fungsi**: Model entri portofolio/pengalaman mahasiswa (T2).
- **Cuplikan Kode**:
```php
class Portfolio extends Model
{
    protected $fillable = [
        'user_id', 'experience_category_id', 'judul', 'deskripsi', 'tahun',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExperienceCategory::class, 'experience_category_id');
    }

    public function skills(): BelongsToMany
    {
        return $this->belongsToMany(Skill::class, 'portfolio_skill', 'portfolio_id', 'skill_id')
            ->withPivot('created_at');
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(PortfolioAttachment::class);
    }
}
```
- **Penjelasan**: Mendefinisikan relasi lengkap ke pemilik `User`, kategori, pivot M:N `Skill` (beserta timestamp `created_at`), dan 1:N `PortfolioAttachment`.

### 3.5 `app/Models/PortfolioAttachment.php`
- **Fungsi**: Model lampiran file atau tautan eksternal milik satu portofolio.
- **Cuplikan Kode**:
```php
class PortfolioAttachment extends Model
{
    protected $fillable = [
        'portfolio_id', 'tipe_lampiran', 'nama_file', 'path_file', 'url',
    ];

    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class);
    }
}
```
- **Penjelasan**: `path_file` terisi saat `tipe_lampiran === 'file'`, sedangkan `url` terisi saat `tipe_lampiran === 'link'`.

### 3.6 `app/Models/Role.php`
- **Fungsi**: Model peran pengguna (`Admin`, `HR`, `Student`).
- **Cuplikan Kode**:
```php
class Role extends Model
{
    protected $fillable = ['nama_role', 'deskripsi'];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
```
- **Penjelasan**: Menyimpan definisi role dan relasi balik ke seluruh `User`.

### 3.7 `app/Models/Skill.php`
- **Fungsi**: Model master keahlian teknis (M1).
- **Cuplikan Kode**:
```php
class Skill extends Model
{
    protected $table = 'skills';
    protected $fillable = ['nama_skill', 'kategori_teknis'];
}
```
- **Penjelasan**: Digunakan oleh `SkillController`, `LandingController`, dan `SkillSuggestionReviewController`.

### 3.8 `app/Models/SkillSuggestion.php`
- **Fungsi**: Model usulan skill baru dari mahasiswa beserta review Admin (M1).
- **Cuplikan Kode**:
```php
#[Fillable([
    'student_id', 'nama_skill', 'kategori_teknis', 'alasan',
    'status', 'reviewed_by', 'reviewed_at', 'catatan_admin',
])]
class SkillSuggestion extends Model
{
    public const STATUS_PENDING = 'Pending';

    public function student(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeWithStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    protected function casts(): array
    {
        return ['reviewed_at' => 'datetime'];
    }
}
```
- **Penjelasan**: Memakai PHP attribute `#[Fillable]` gaya Laravel terbaru, menyediakan relasi ke pengusul (`StudentProfile`) dan reviewer (`User`), serta dua *local scope* filter status.

### 3.9 `app/Models/StudentProfile.php`
- **Fungsi**: Model profil mahasiswa (1:1 ke `User`, 1:N ke `SkillSuggestion`).
- **Cuplikan Kode**:
```php
#[Fillable([
    'user_id', 'nim', 'angkatan', 'program_studi', 'nomor_hp', 'bio',
])]
class StudentProfile extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function skillSuggestions(): HasMany
    {
        return $this->hasMany(SkillSuggestion::class, 'student_id');
    }
}
```
- **Penjelasan**: **Catatan penting**: Atribut `#[Fillable]` masih memuat `nim`, `program_studi`, dan `nomor_hp` yang tidak ada di migrasi `student_profiles`, sementara kolom `is_available` (boolean) belum tercantum di `#[Fillable]` maupun `casts()`.

### 3.10 `app/Models/User.php`
- **Fungsi**: Model autentikasi utama untuk seluruh role pengguna.
- **Cuplikan Kode**:
```php
#[Fillable([
    'name', 'email', 'password', 'role_id', 'status_akun', 'status_persetujuan_hr',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
```
- **Penjelasan**: Menggunakan PHP attributes `#[Fillable]` dan `#[Hidden]`, cast `password => hashed` untuk hashing otomatis, dan relasi `role()` yang dipakai oleh middleware RBAC.

---

## 4. Migrations (`database/migrations/` — 18 file)

Seluruh migrasi domain menggunakan PostgreSQL dengan `timestampsTz()` / `timestampTz()`.

### 4.1 `0001_01_01_000000_create_users_table.php`
- **Fungsi**: Migrasi bawaan Laravel membuat tabel `users`, `password_reset_tokens`, dan `sessions`.
```php
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
```
- **Penjelasan**: Menyediakan kolom identitas akun dasar, token reset password (PK `email`), dan penyimpanan sesi database (`sessions` dengan index `user_id` & `last_activity`).

### 4.2 `0001_01_01_000001_create_cache_table.php`
- **Fungsi**: Migrasi bawaan Laravel membuat tabel `cache` dan `cache_locks`.
```php
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->mediumText('value');
            $table->bigInteger('expiration')->index();
        });
```
- **Penjelasan**: Menyimpan data cache dan lock atomik di database.

### 4.3 `0001_01_01_000002_create_jobs_table.php`
- **Fungsi**: Migrasi bawaan Laravel membuat tabel `jobs`, `job_batches`, dan `failed_jobs`.
```php
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('queue')->index();
            $table->longText('payload');
            $table->unsignedSmallInteger('attempts');
            $table->unsignedInteger('reserved_at')->nullable();
            $table->unsignedInteger('available_at');
            $table->unsignedInteger('created_at');
        });
```
- **Penjelasan**: Mendukung antrean pekerjaan (*queue*), batching, dan pencatatan job gagal (`failed_jobs` dengan `uuid` unique).

### 4.4 `2026_12_02_182134_create_roles_table.php`
- **Fungsi**: Membuat tabel master peran pengguna (`roles`).
```php
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nama_role', 30)->unique();
            $table->text('deskripsi')->nullable();
            $table->timestampsTz();
        });
```
- **Penjelasan**: `nama_role` unik (`Admin`, `HR`, `Student`).

### 4.5 `2026_12_02_182809_add_role_and_status_to_users_table.php`
- **Fungsi**: Menambahkan kolom RBAC dan status ke tabel `users`.
```php
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->constrained('roles')->restrictOnDelete();
            $table->string('status_akun', 20)->default('Inactive');
            $table->string('status_persetujuan_hr', 20)->nullable();
        });
```
- **Penjelasan**: `role_id` memakai `restrictOnDelete()` agar role tidak dapat dihapus selama masih dipakai user. Default `status_akun` adalah `'Inactive'` demi keamanan (fail-closed).

### 4.6 `2026_12_04_103629_create_skills_table.php`
- **Fungsi**: Membuat tabel master keahlian (`skills` — M1).
```php
        Schema::create('skills', function (Blueprint $table) {
            $table->id();
            $table->string('nama_skill', 80)->unique();
            $table->string('kategori_teknis', 60)->nullable();
            $table->timestampsTz();
        });
```
- **Penjelasan**: `nama_skill` unik (maks 80 karakter), `kategori_teknis` opsional (maks 60 karakter).

### 4.7 `2026_12_04_105102_create_experience_categories_table.php`
- **Fungsi**: Membuat tabel master kategori pengalaman (`experience_categories` — M2).
```php
        Schema::create('experience_categories', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori', 100)->unique();
            $table->text('deskripsi')->nullable();
            $table->timestampsTz();
        });
```
- **Penjelasan**: `nama_kategori` unik untuk mengelompokkan portofolio mahasiswa.

### 4.8 `2026_12_04_105205_create_companies_table.php`
- **Fungsi**: Membuat tabel master perusahaan mitra (`companies` — M3).
```php
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('nama_perusahaan', 150);
            $table->string('lokasi_kota', 100)->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('industri', 100);
            $table->string('website', 255)->nullable();
            $table->text('alamat')->nullable();
            $table->string('logo', 255)->nullable();
            $table->string('status_perusahaan', 20);
            $table->timestampsTz();
        });
```
- **Penjelasan**: Kolom wajib: `nama_perusahaan`, `industri`, dan `status_perusahaan` (`Active`/`Inactive`). Kolom lainnya opsional.

### 4.9 `2026_12_04_111100_create_student_profiles_table.php`
- **Fungsi**: Membuat profil 1:1 khusus mahasiswa (`student_profiles`).
```php
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->smallInteger('angkatan');
            $table->text('bio')->nullable();
            $table->boolean('is_available')->default(false);
            $table->timestampsTz();
        });
```
- **Penjelasan**: `user_id` unique menjamin relasi 1:1 dengan `users` (`cascadeOnDelete`). `is_available` menandai status *Open to Opportunities*.

### 4.10 `2026_12_04_111211_create_hr_profiles_table.php`
- **Fungsi**: Membuat profil 1:1 khusus HR (`hr_profiles`).
```php
        Schema::create('hr_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('company_id')->constrained('companies')->restrictOnDelete();
            $table->timestampsTz();
        });
```
- **Penjelasan**: `company_id` memakai `restrictOnDelete()` sehingga perusahaan yang masih memiliki akun HR tidak dapat dihapus.

### 4.11 `2026_12_04_112949_create_portfolios_table.php`
- **Fungsi**: Membuat tabel portofolio mahasiswa (`portfolios` — T2).
```php
        Schema::create('portfolios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('experience_category_id')->constrained('experience_categories')->restrictOnDelete();
            $table->string('judul', 150);
            $table->text('deskripsi')->nullable();
            $table->smallInteger('tahun')->nullable();
            $table->timestampsTz();
        });
```
- **Penjelasan**: Berelasi langsung ke `users.id` dan `experience_categories.id` dengan `restrictOnDelete()`.

### 4.12 `2026_12_04_113011_create_portfolio_skill_table.php`
- **Fungsi**: Tabel pivot many-to-many `portfolios` ↔ `skills`.
```php
        Schema::create('portfolio_skill', function (Blueprint $table) {
            $table->foreignId('portfolio_id')->constrained('portfolios')->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained('skills')->restrictOnDelete();
            $table->primary(['portfolio_id', 'skill_id']);
            $table->timestampTz('created_at')->useCurrent();
        });
```
- **Penjelasan**: Composite primary key mencegah duplikasi skill pada satu portofolio. `skill_id` memakai `restrictOnDelete()` agar skill yang dipakai tidak bisa dihapus.

### 4.13 `2026_12_04_113036_create_portfolio_attachments_table.php`
- **Fungsi**: Menyimpan lampiran file atau tautan milik portofolio (`portfolio_attachments`).
```php
        Schema::create('portfolio_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('portfolio_id')->constrained('portfolios')->cascadeOnDelete();
            $table->string('tipe_lampiran', 20);
            $table->string('nama_file', 255);
            $table->string('path_file', 255)->nullable();
            $table->string('url', 255)->nullable();
            $table->timestampsTz();
        });
```
- **Penjelasan**: Saat portofolio dihapus, seluruh baris lampiran ikut terhapus otomatis (`cascadeOnDelete`).

### 4.14 `2026_12_04_113235_create_skill_suggestions_table.php`
- **Fungsi**: Menyimpan usulan skill baru dari mahasiswa beserta audit review Admin (`skill_suggestions`).
```php
        Schema::create('skill_suggestions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('student_profiles')->restrictOnDelete();
            $table->string('nama_skill', 80);
            $table->string('kategori_teknis', 60);
            $table->text('alasan')->nullable();
            $table->string('status', 20)->default('Pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestampTz('reviewed_at')->nullable();
            $table->text('catatan_admin')->nullable();
            $table->timestampsTz();
        });
```
- **Penjelasan**: `reviewed_by` menggunakan `nullOnDelete()` agar riwayat review tetap terjaga bila akun Admin dihapus.

### 4.15 `2026_12_04_114220_create_shortlist_lists_table.php`
- **Fungsi**: Daftar folder shortlist kandidat milik HR (`shortlist_lists` — T3).
```php
        Schema::create('shortlist_lists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hr_id')->constrained('hr_profiles')->restrictOnDelete();
            $table->string('nama_shortlist', 100);
            $table->text('deskripsi')->nullable();
            $table->timestampsTz();
        });
```
- **Penjelasan**: Setiap HR dapat membuat banyak daftar shortlist berbeda berdasarkan posisi/kebutuhan.

### 4.16 `2026_12_04_114233_create_candidate_shortlists_table.php`
- **Fungsi**: Tabel penghubung kandidat mahasiswa yang dimasukkan ke daftar shortlist (`candidate_shortlists`).
```php
        Schema::create('candidate_shortlists', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shortlist_list_id')->constrained('shortlist_lists')->restrictOnDelete();
            $table->foreignId('student_id')->constrained('student_profiles')->restrictOnDelete();
            $table->text('catatan_hr')->nullable();
            $table->timestampsTz();
            $table->unique(['shortlist_list_id', 'student_id']);
        });
```
- **Penjelasan**: Unique constraint gabungan mencegah mahasiswa yang sama ditambahkan dua kali ke satu daftar shortlist.

### 4.17 `2026_12_04_114249_create_interview_invitations_table.php`
- **Fungsi**: Menyimpan undangan wawancara, jadwal, batas respons, status, dan hasil akhir (`interview_invitations` — T3/T4/T5).
```php
        Schema::create('interview_invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_shortlist_id')->nullable()->constrained('candidate_shortlists')->restrictOnDelete();
            $table->foreignId('hr_id')->constrained('hr_profiles')->restrictOnDelete();
            $table->foreignId('student_id')->constrained('student_profiles')->restrictOnDelete();
            $table->string('posisi_magang', 100);
            $table->timestampTz('jadwal_wawancara');
            $table->string('metode_wawancara', 30);
            $table->text('lokasi_atau_link')->nullable();
            $table->timestampTz('batas_respons');
            $table->text('pesan_hr')->nullable();
            $table->text('catatan_mahasiswa')->nullable();
            $table->string('status_undangan', 30);
            $table->string('hasil_akhir', 20)->default('Pending');
            $table->timestampTz('responded_at')->nullable();
            $table->timestampTz('decided_at')->nullable();
            $table->timestampsTz();
        });
```
- **Penjelasan**: `candidate_shortlist_id` nullable sehingga HR bisa mengundang langsung dari profil kandidat tanpa shortlist.

### 4.18 `2026_12_04_114304_create_interview_reschedules_table.php`
- **Fungsi**: Menyimpan riwayat pengajuan reschedule wawancara mahasiswa (`interview_reschedules` — T4).
```php
        Schema::create('interview_reschedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_invitation_id')->constrained('interview_invitations')->restrictOnDelete();
            $table->smallInteger('urutan_pengajuan');
            $table->timestampTz('jadwal_usulan');
            $table->text('catatan_mahasiswa')->nullable();
            $table->string('status_reschedule', 20)->default('Pending');
            $table->text('catatan_hr')->nullable();
            $table->timestampTz('reviewed_at')->nullable();
            $table->timestampsTz();
            $table->unique(['interview_invitation_id', 'urutan_pengajuan']);
        });

        DB::statement("
            ALTER TABLE interview_reschedules
            ADD CONSTRAINT chk_reschedule_urutan
            CHECK (urutan_pengajuan IN (1, 2))
        ");
```
- **Penjelasan**: Raw SQL `CHECK` constraint `chk_reschedule_urutan` mengunci aturan bisnis maksimal 2 kali reschedule langsung pada level database PostgreSQL.

---

## 5. Seeders (`database/seeders/` — 7 file)

> **Catatan**: `DatabaseSeeder.php` tidak ada di repository saat ini sehingga tiap seeder dijalankan per class (`--class=...`).

### 5.1 `database/seeders/RoleSeeder.php`
- **Fungsi**: Mengisi 3 role dasar (`Admin`, `HR`, `Student`) secara idempoten.
```php
        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['nama_role' => $role['nama_role']],
                ['deskripsi' => $role['deskripsi']]
            );
        }
```
- **Penjelasan**: Aman dijalankan berulang kali karena memakai `updateOrCreate` pada `nama_role`.

### 5.2 `database/seeders/CompanySeeder.php`
- **Fungsi**: Mengisi 3 perusahaan simulasi aktif (*PT Demo Solusi Digital*, *PT Demo Analitika Data*, *PT Demo Kreasi Teknologi*).
```php
        foreach ($companies as $company) {
            $exists = DB::table('companies')
                ->where('nama_perusahaan', $company['nama_perusahaan'])
                ->exists();

            if (!$exists) {
                DB::table('companies')->insert(
                    array_merge($company, ['created_at' => now(), 'updated_at' => now()])
                );
            }
        }
```
- **Penjelasan**: Pengecekan `exists()` mencegah duplikasi data saat seeder dijalankan ulang.

### 5.3 `database/seeders/ExperienceCategorySeeder.php`
- **Fungsi**: Mengisi 4 kategori pengalaman (`Organisasi`, `Magang`, `Proyek`, `Kompetisi`).
```php
            $exists = DB::table('experience_categories')
                ->where('nama_kategori', $category['nama_kategori'])
                ->exists();
```
- **Penjelasan**: Insert idempoten berdasarkan `nama_kategori`.

### 5.4 `database/seeders/SkillSeeder.php`
- **Fungsi**: Mengisi 15 skill teknis lintas kategori (`Programming`, `Web Development`, `Database`, `UI/UX Design`, `Artificial Intelligence`, `Data Science`).
```php
        $skills = [
            ['nama_skill' => 'PHP', 'kategori_teknis' => 'Programming'],
            ['nama_skill' => 'Laravel', 'kategori_teknis' => 'Web Development'],
            ['nama_skill' => 'PostgreSQL', 'kategori_teknis' => 'Database'],
            ['nama_skill' => 'Figma', 'kategori_teknis' => 'UI/UX Design'],
            // ... total 15 skill
        ];
```
- **Penjelasan**: Pengecekan `exists()` berdasarkan `nama_skill` mencegah duplikasi.

### 5.5 `database/seeders/UserSeeder.php`
- **Fungsi**: Membuat akun demo **Admin** (`admin.demo@example.test` / `DemoAdmin123!`).
```php
        $adminRole = Role::where('nama_role', 'Admin')->firstOrFail();

        User::firstOrCreate(
            ['email' => 'admin.demo@example.test'],
            [
                'name' => 'Admin Demo',
                'password' => Hash::make('DemoAdmin123!'),
                'role_id' => $adminRole->id,
                'status_akun' => 'Active',
                'status_persetujuan_hr' => null,
            ]
        );
```
- **Penjelasan**: Bergantung pada `RoleSeeder`; menggunakan `firstOrCreate` dengan status akun langsung `Active`.

### 5.6 `database/seeders/DemoAccountSeeder.php`
- **Fungsi**: Membuat akun demo **Student** (`student.demo@example.test` / `StudentDemo123!`, angkatan 2024, `is_available = true`) dan **HR** (`hr.demo@example.test` / `HrDemo123!`, `Approved`, terhubung ke *PT Demo Solusi Digital*) dalam satu `DB::transaction()`.
```php
            $hr = User::firstOrCreate(
                ['email' => 'hr.demo@example.test'],
                [
                    'name' => 'HR Demo',
                    'password' => Hash::make('HrDemo123!'),
                    'role_id' => $hrRole->id,
                    'status_akun' => 'Active',
                    'status_persetujuan_hr' => 'Approved',
                ]
            );
```
- **Penjelasan**: Memastikan baris profil di `student_profiles` dan `hr_profiles` hanya dibuat bila belum ada.

### 5.7 `database/seeders/PortofolioSeeder.php`
- **Fungsi**: Mengisi 4 portofolio contoh (Proyek, Magang, Kompetisi, Organisasi), masing-masing dengan 3 skill acak dan lampiran file/link.
```php
            $userId = $studentIds[$i % $studentIds->count()];

            $portfolio = DB::table('portfolios')
                ->where('user_id', $userId)
                ->where('judul', $data['judul'])
                ->first();

            if (! $portfolio) {
                $portfolioId = DB::table('portfolios')->insertGetId([...]);

                foreach ($skillIds->shuffle()->take(3) as $skillId) {
                    DB::table('portfolio_skill')->insertOrIgnore([
                        'portfolio_id' => $portfolioId,
                        'skill_id'     => $skillId,
                        'created_at'   => now(),
                    ]);
                }
                // ... insert ke portfolio_attachments
            }
```
- **Penjelasan**: Membagi portofolio secara round-robin ke hingga 3 user mahasiswa; bila data prasyarat (`users`, `skills`, atau `experience_categories`) masih kosong, seeder otomatis melewati dengan pesan peringatan.

---

## 6. Views (`resources/views/` — 46 file `.blade.php`)

### 6.1 Layouts & Partials (5 file)

#### 6.1.1 `resources/views/layouts/app.blade.php`
- **Fungsi**: Layout utama seluruh halaman terautentikasi berbasis AdminLTE 4, Bootstrap 5.3.8, OverlayScrollbars, Bootstrap Icons, dan tema Sage Green (`public/css/app.css`).
```blade
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.10.0/dist/css/adminlte.min.css">

    {{-- Tema Sage Green UNAIR Talent IT (dimuat setelah CSS AdminLTE) --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
```
- **Penjelasan**: Menyertakan `navbar`, `sidebar`, `footer`, merender flash `session('success')`, `session('error')`, dan `$errors->any()` secara global, serta menyediakan `@yield('title')`, `@yield('content')`, `@stack('styles')`, dan `@stack('scripts')`. *(Catatan: `@yield('breadcrumb')` tidak dirender meski beberapa view mendefinisikan `@section('breadcrumb')`.)*

#### 6.1.2 `resources/views/layouts/guest.blade.php`
- **Fungsi**: Layout *split-screen* dua panel (branding kiri + form kanan) untuk halaman Login dan Register tanpa AdminLTE/Vite.
```javascript
        document.querySelectorAll('[data-toggle-password]')
            .forEach(function(button) {
                button.addEventListener('click', function() {
                    const input = document.getElementById(button.dataset.togglePassword);
                    if (!input) return;
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    button.textContent = show ? 'Sembunyikan' : 'Tampilkan';
                });
            });
```
- **Penjelasan**: Memuat `public/css/auth.css` dan menyediakan skrip global *show/hide password* berbasis atribut `data-toggle-password`.

#### 6.1.3 `resources/views/layouts/partials/navbar.blade.php`
- **Fungsi**: Top header AdminLTE dengan tombol toggle sidebar, dropdown profil pengguna, badge peran, dan tombol Logout.
```blade
@php
    $role = strtolower(Auth::user()?->role?->nama_role ?? '');

    $roleLabels = [
        'admin'   => 'ADMIN',
        'hr'      => 'HR',
        'student' => 'MAHASISWA',
    ];
@endphp
```
- **Penjelasan**: Menyesuaikan label badge peran yang tampil di sebelah nama pengguna dan mengirim form `POST` ke `route('logout')`.

#### 6.1.4 `resources/views/layouts/partials/sidebar.blade.php`
- **Fungsi**: Sidebar navigasi dinamis berdasarkan peran pengguna (`admin`, `hr`, `student`) dengan penanda menu aktif (`request()->routeIs(...)`).
```blade
@php
    $role = strtolower(Auth::user()?->role?->nama_role ?? '');

    $dashboardUrl = [
        'admin'   => route('admin.dashboard'),
        'hr'      => route('hr.dashboard'),
        'student' => route('student.dashboard'),
    ][$role] ?? '/';
@endphp
```
- **Penjelasan**: Menampilkan kelompok menu berbeda untuk Admin (Dashboard, Master Data, Verifikasi, Laporan), HR (Dashboard, Referensi, Kandidat, Rekrutmen, Laporan), dan Student (Dashboard, Portofolio, Referensi, Undangan, Seleksi).

#### 6.1.5 `resources/views/layouts/partials/footer.blade.php`
- **Fungsi**: Footer sederhana untuk seluruh halaman terautentikasi.
```blade
<footer class="app-footer">
    <strong>UNAIR Talent IT</strong> &copy; {{ date('Y') }}
</footer>
```
- **Penjelasan**: Menampilkan nama platform dan tahun berjalan secara otomatis via `date('Y')`.

---

### 6.2 Root, Auth, & Laporan Views (6 file)

#### 6.2.1 `resources/views/dashboard.blade.php`
- **Fungsi**: Halaman *landing page* publik bagi pengunjung/guest (memuat Bootstrap 5.3.8 CDN, Bootstrap Icons, font Manrope, dan `public/css/landing.css`).
```blade
                    @if (!empty($stats))
                        <div class="d-flex flex-wrap gap-4 mt-3 small fw-semibold">
                            <span><i class="bi bi-tools me-1" style="color:var(--sage-500)"></i>
                                {{ number_format($stats['skills'], 0, ',', '.') }} keahlian IT</span>
                            <span><i class="bi bi-building me-1" style="color:var(--sage-500)"></i>
                                {{ number_format($stats['companies'], 0, ',', '.') }} perusahaan mitra</span>
                        </div>
                    @endif
```
- **Penjelasan**: Menampilkan navbar sticky, hero dengan statistik agregat opsional (hilang otomatis jika query gagal), 6 kartu Fitur, 4 langkah Cara Kerja, 3 kartu Untuk Siapa, CTA, dan skrip `IntersectionObserver` untuk animasi `.reveal`.

#### 6.2.2 `resources/views/tes-layout.blade.php`
- **Fungsi**: Halaman uji visual (sandbox) palet tema Sage Green di atas AdminLTE 4 (satu-satunya view pemakai `@vite`).
```blade
    @vite(['resources/css/app.css', 'resources/js/app.js'])
```
- **Penjelasan**: Hanya tersedia di environment `local` untuk mempratinjau tombol, form, tabel, pagination, dan `.guest-card-header`.

#### 6.2.3 `resources/views/auth/home.blade.php`
- **Fungsi**: Halaman HTML sederhana fallback pasca-login menampilkan info pengguna login dan tombol Logout.
```blade
    <p>Nama: {{ auth()->user()->name }}</p>
    <p>Email: {{ auth()->user()->email }}</p>
    <p>Role: {{ auth()->user()->role->nama_role }}</p>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>
```
- **Penjelasan**: Belum memperluas `layouts.app`; dipertahankan sebagai halaman fallback autentikasi.

#### 6.2.4 `resources/views/auth/login.blade.php`
- **Fungsi**: Form login pengguna (`@extends('layouts.guest')`).
```blade
        <form method="POST" action="{{ route('login.submit') }}" class="auth-form">
            @csrf
            <div class="auth-form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="auth-input @error('email') is-invalid @enderror"
                    value="{{ old('email') }}" placeholder="Masukkan email" autocomplete="email" required autofocus>
            </div>
```
- **Penjelasan**: Menampilkan notifikasi `session('success')` / error validasi pertama, input email & password dengan toggle `[data-toggle-password]`, dan tautan menuju `route('register')`.

#### 6.2.5 `resources/views/auth/register.blade.php`
- **Fungsi**: Form registrasi dinamis multi-peran (`Student` / `HR`) dengan pilihan perusahaan terdaftar atau pendaftaran perusahaan baru.
```javascript
            function updateFields() {
                const isHr = role.value === 'HR';
                const isNew = companyMode.value === 'new';

                toggleFields(studentFields, !isHr);
                toggleFields(hrFields, isHr);
                toggleFields(existingFields, isHr && !isNew);
                toggleFields(newFields, isHr && isNew);
            }
```
- **Penjelasan**: Menonaktifkan (`disabled`) section form yang sedang tersembunyi sehingga hanya field relevan sesuai role dan `company_mode` yang dikirim ke server.

#### 6.2.6 `resources/views/laporan/index.blade.php`
- **Fungsi**: Halaman Laporan Rekapitulasi Query Builder untuk Admin dan HR.
```blade
                <h5 class="card-title fw-bold mb-0">
                    2. Rekapitulasi Rekrutmen {{ $isHr ? '(Perusahaan Anda)' : 'Seluruh Perusahaan' }}
                </h5>
```
- **Penjelasan**: Menampilkan dua tabel: (1) Rekapitulasi Talenta Mahasiswa per Keahlian (`total_students`, `total_portfolios`), dan (2) Rekapitulasi Rekrutmen per Perusahaan (`total_invited`, `total_pending`, `total_accepted`, `total_rejected`).

---

### 6.3 Admin Views (`resources/views/admin/**` — 17 file)

#### 6.3.1 `resources/views/admin/dashboard/index.blade.php`
- **Fungsi**: Dashboard ringkasan Admin (Account Overview, Master Data Overview, Recruitment Overview).
```blade
        @if ($accounts['error'])
            @include('admin.dashboard.partials._error')
        @else
            @include('admin.dashboard.partials._stat', [
                'label' => 'Mahasiswa Aktif', 'icon' => 'bi-mortarboard',
                'value' => $accounts['data']['students'],
            ])
```
- **Penjelasan**: Merender tiap seksi secara independen. **Catatan bug**: panggilan `@include('admin.dashboard.partials._error')` tidak cocok dengan nama file `_eror.blade.php`.

#### 6.3.2 `resources/views/admin/dashboard/partials/_eror.blade.php`
- **Fungsi**: Komponen alert warning ketika satu bagian statistik dashboard Admin gagal dimuat.
```blade
<div class="col-12">
    <div class="alert alert-warning d-flex justify-content-between align-items-center mb-3" role="alert">
        <span><i class="bi bi-exclamation-triangle me-2"></i>Data gagal dimuat.</span>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-primary">Coba Lagi</a>
    </div>
</div>
```
- **Penjelasan**: Menyediakan tombol *Coba Lagi* untuk me-refresh dashboard. *(Perlu disamakan ejaannya dengan `_error` di `index.blade.php`.)*

#### 6.3.3 `resources/views/admin/dashboard/partials/_stat.blade.php`
- **Fungsi**: Partial kartu statistik reusable dengan dukungan tautan opsional `$href`.
```blade
                <div class="fs-3 fw-bold" style="color: var(--sage-900)">{{ number_format($value, 0, ',', '.') }}</div>
                <div class="text-muted">{{ $label }}</div>
```
- **Penjelasan**: Memformat angka dengan pemisah ribuan titik khas Indonesia.

#### 6.3.4 `resources/views/admin/companies/index.blade.php`
- **Fungsi**: Tabel daftar master perusahaan dengan logo, industri, kota, status badge, jumlah HR, pencarian, dan pagination.
```blade
                                @if ($company->logo)
                                    <img src="{{ asset('storage/' . $company->logo) }}"
                                         width="50" height="50"
                                         class="rounded object-fit-contain">
                                @else
                                    -
                                @endif
```
- **Penjelasan**: Tombol hapus mengirim `DELETE` ke `admin.companies.destroy` dengan dialog konfirmasi.

#### 6.3.5 `resources/views/admin/companies/create.blade.php`
- **Fungsi**: Form tambah perusahaan baru (`POST` ke `admin.companies.store` dengan `enctype="multipart/form-data"`).
```blade
        <form action="{{ route('admin.companies.store') }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.companies.form', ['company' => null])
```
- **Penjelasan**: Memakai ulang partial `admin.companies.form` dengan `$company = null`.

#### 6.3.6 `resources/views/admin/companies/edit.blade.php`
- **Fungsi**: Form ubah data perusahaan (`PUT` ke `admin.companies.update` dengan `enctype="multipart/form-data"`).
```blade
        <form action="{{ route('admin.companies.update', $company->id) }}"
              method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.companies.form', ['company' => $company])
```
- **Penjelasan**: Menggunakan method spoofing `@method('PUT')` dan memuat ulang partial `admin.companies.form`.

#### 6.3.7 `resources/views/admin/companies/form.blade.php`
- **Fungsi**: Partial field input perusahaan (`nama_perusahaan`, `industri`, `lokasi_kota`, `deskripsi`, `website`, `alamat`, `status_perusahaan`).
```blade
        @foreach (\App\Models\Company::STATUS_OPTIONS as $status)
            <option value="{{ $status }}"
                {{ old('status_perusahaan', $company?->status_perusahaan ?? 'Active') === $status ? 'selected' : '' }}>
                {{ $status }}
            </option>
        @endforeach
```
- **Penjelasan**: Membaca opsi status langsung dari konstanta model `Company::STATUS_OPTIONS`. *(Catatan: input file `logo` belum tersedia di partial ini meskipun controller & index sudah mendukung logo.)*

#### 6.3.8 `resources/views/admin/experience-categories/index.blade.php`
- **Fungsi**: Daftar master kategori pengalaman (M2) dengan pencarian GET `search`, badge jumlah pemakaian, aksi edit/hapus, dan pagination.
```blade
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            @disabled($item->portfolios_count > 0)
                                            title="{{ $item->portfolios_count > 0 ? 'Sudah digunakan, tidak dapat dihapus' : 'Hapus' }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
```
- **Penjelasan**: Menonaktifkan tombol hapus secara visual bila kategori sudah digunakan oleh portofolio mahasiswa.

#### 6.3.9 `resources/views/admin/experience-categories/create.blade.php`
- **Fungsi**: Form tambah kategori pengalaman (`POST` ke `admin.kategori-pengalaman.store`).
```blade
    <form action="{{ route('admin.kategori-pengalaman.store') }}" method="POST">
        @csrf
        <div class="card-body">
            @include('admin.experience-categories._form')
        </div>
```
- **Penjelasan**: Membungkus partial `_form` di dalam card Bootstrap.

#### 6.3.10 `resources/views/admin/experience-categories/edit.blade.php`
- **Fungsi**: Form edit kategori pengalaman (`PUT` ke `admin.kategori-pengalaman.update`).
```blade
    <form action="{{ route('admin.kategori-pengalaman.update', $kategori) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('admin.experience-categories._form', ['kategori' => $kategori])
        </div>
```
- **Penjelasan**: Meneruskan model `$kategori` ke partial `_form` untuk mengisi nilai awal.

#### 6.3.11 `resources/views/admin/experience-categories/_form.blade.php`
- **Fungsi**: Partial input `nama_kategori` (wajib, `maxlength="100"`) dan `deskripsi` (opsional) dengan pesan error validasi.
```blade
    <input type="text" id="nama_kategori" name="nama_kategori"
           value="{{ old('nama_kategori', $kategori->nama_kategori ?? '') }}"
           class="form-control @error('nama_kategori') is-invalid @enderror" maxlength="100">
    @error('nama_kategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
```
- **Penjelasan**: Mendukung mode create maupun edit sekaligus menampilkan feedback validasi inline.

#### 6.3.12 `resources/views/admin/hr-approvals/index.blade.php`
- **Fungsi**: Tabel antrean pendaftaran akun HR berstatus `Pending` (tema `.t1-page`).
```blade
                <span class="badge t1-count-badge">
                    {{ $pendingHrs->total() }} Menunggu Persetujuan
                </span>
```
- **Penjelasan**: Menampilkan jumlah total antrean, status perusahaan (`Active`/`Inactive`), status persetujuan HR, dan tautan ke halaman detail peninjauan.

#### 6.3.13 `resources/views/admin/hr-approvals/show.blade.php`
- **Fungsi**: Halaman detail akun HR beserta perusahaan terkait dan form keputusan Approve/Reject (tema `.t1-page`).
```blade
                                @if ($hr->status_perusahaan === 'Inactive')
                                    <div class="form-check mb-3">
                                        <input type="checkbox" name="verify_company" value="1" id="verify_company"
                                            class="form-check-input @error('verify_company') is-invalid @enderror" required>
                                        <label for="verify_company" class="form-check-label">
                                            Saya sudah memverifikasi perusahaan ini.
                                        </label>
                                    </div>
                                @endif
```
- **Penjelasan**: Mewajibkan Admin mencentang konfirmasi verifikasi perusahaan apabila perusahaan pendaftar masih berstatus `Inactive`.

#### 6.3.14 `resources/views/admin/skill-suggestions/index.blade.php`
- **Fungsi**: Halaman review usulan keahlian baru dari mahasiswa dengan aksi Approve dan Reject (disertai textarea `catatan_admin` opsional).
```blade
                                            <form method="POST"
                                                action="{{ route('admin.skill-suggestions.reject', $suggestion->id) }}"
                                                onsubmit="return confirm('Tolak usulan keahlian ini?')">
                                                @csrf
                                                <textarea id="catatan_{{ $suggestion->id }}" name="catatan_admin" rows="2" maxlength="1000"
                                                    class="form-control form-control-sm mb-2" placeholder="Alasan penolakan..."></textarea>
```
- **Penjelasan**: Memakai tema `.m1-page` dan pagination Bootstrap 5. *(Catatan: tag `<div class="m1-page">` belum ditutup sebelum `@endsection`.)*

#### 6.3.15 `resources/views/admin/skills/index.blade.php`
- **Fungsi**: Halaman acuan UI master keahlian (`.m1-page`) yang menyesuaikan tombol aksi berdasarkan role pengguna (`Admin` vs `Student`).
```blade
    @php
        $role = strtolower(auth()->user()?->role?->nama_role ?? '');
        $isAdmin = $role === 'admin';
        $isStudent = $role === 'student';
        $keyword = $keyword ?? request('q', '');
    @endphp
```
- **Penjelasan**: Menampilkan pencarian GET `q`, tombol `Usulkan Keahlian` (Student), serta `Review Usulan`, `Tambah Keahlian`, `Edit`, dan `Hapus` (Admin). *(Tag `<div class="m1-page">` belum ditutup.)*

#### 6.3.16 `resources/views/admin/skills/create.blade.php`
- **Fungsi**: Form tambah master keahlian baru (`POST` ke `admin.skills.store`).
```blade
                                <input type="text" id="nama_skill" name="nama_skill" value="{{ old('nama_skill') }}"
                                    class="form-control @error('nama_skill') is-invalid @enderror" maxlength="80"
                                    placeholder="Contoh: Laravel" required>
```
- **Penjelasan**: Menerima `nama_skill` (wajib, maks 80 karakter) dan `kategori_teknis` (opsional, maks 60 karakter) dengan tema `.m1-page`. *(Tag wrapper belum ditutup lengkap.)*

#### 6.3.17 `resources/views/admin/skills/edit.blade.php`
- **Fungsi**: Form ubah master keahlian (`PUT` ke `admin.skills.update`).
```blade
                        <form method="POST" action="{{ route('admin.skills.update', $skill->id) }}">
                            @csrf
                            @method('PUT')
```
- **Penjelasan**: Mengisi nilai awal dari `$skill` dan menampilkan feedback validasi inline. *(Tag wrapper belum ditutup lengkap.)*

---

### 6.4 HR Views (`resources/views/hr/**` — 9 file)

#### 6.4.1 `resources/views/hr/dashboard/index.blade.php`
- **Fungsi**: Dashboard HR dengan 4 kartu statistik (`.st-stat`) yang bisa diklik dan 7 kartu menu cepat (`.st-menu`).
```blade
        $statCards = [
            ['bi-send',            'Undangan Terkirim',         $stats['invitations_total']   ?? 0, 'hr.invitations.index'],
            ['bi-hourglass-split', 'Menunggu Respons Kandidat', $stats['invitations_pending'] ?? 0, 'hr.invitations.index'],
            ['bi-arrow-repeat',    'Reschedule Perlu Ditinjau', $stats['reschedule_pending']  ?? 0, 'hr.reschedules'],
            ['bi-clipboard-check', 'Menunggu Keputusan Akhir',  $stats['selection_pending']   ?? 0, 'hr.selections'],
        ];
```
- **Penjelasan**: Menampilkan badge counter pada menu *Tinjau Reschedule* dan *Hasil Akhir Seleksi*, serta menghormati preferensi `prefers-reduced-motion`.

#### 6.4.2 `resources/views/hr/candidates/index.blade.php`
- **Fungsi**: Halaman pencarian dan filter kandidat mahasiswa berdasarkan nama (`q`), keahlian (`skill_id`), dan ketersediaan (`open=1`).
```blade
                        <input type="checkbox" id="open" name="open" value="1"
                            class="form-check-input" {{ $onlyOpen ? 'checked' : '' }}>
                        <label for="open" class="form-check-label">
                            Hanya Open to Opportunities
                        </label>
```
- **Penjelasan**: Menampilkan badge skill kandidat dari batch query `$skillsByStudent->get($c->user_id)`, status ketersediaan, tombol `Lihat Profil`, dan pagination.

#### 6.4.3 `resources/views/hr/candidates/show.blade.php`
- **Fungsi**: Detail profil kandidat mahasiswa, tombol undang wawancara, aksi cepat tambah ke shortlist, dan daftar kartu portofolio lengkap dengan skill & lampiran.
```blade
                            @foreach ($lists as $l)
                                <form method="POST" action="{{ route('hr.shortlists.candidates.add', $l->id) }}" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="student_id" value="{{ $candidate->id }}">
                                    <button type="submit" class="btn btn-sm btn-outline-primary">
                                        + {{ $l->nama_shortlist }}
                                    </button>
                                </form>
                            @endforeach
```
- **Penjelasan**: Memudahkan HR memasukkan kandidat ke daftar shortlist langsung dari halaman profil serta membuka tautan file/URL lampiran portofolio.

#### 6.4.4 `resources/views/hr/invitations/index.blade.php`
- **Fungsi**: Riwayat undangan wawancara yang dikirim HR dengan badge warna status dinamis.
```blade
                                $statusLower = strtolower((string) $i->status_undangan);
                                $statusBadge = match (true) {
                                    str_contains($statusLower, 'terima'), str_contains($statusLower, 'setuju'), str_contains($statusLower, 'accept') => 'text-bg-success',
                                    str_contains($statusLower, 'tolak'), str_contains($statusLower, 'batal'), str_contains($statusLower, 'decline'), str_contains($statusLower, 'reject') => 'text-bg-danger',
                                    default => 'text-bg-warning',
                                };
```
- **Penjelasan**: Memakai ekspresi `match (true)` PHP 8 dan format tanggal Carbon (`d M Y H:i`).

#### 6.4.5 `resources/views/hr/invitations/create.blade.php`
- **Fungsi**: Form pengiriman undangan wawancara ke kandidat terpilih.
```blade
                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                        <input type="hidden" name="candidate_shortlist_id" value="{{ $candidateShortlistId }}">
```
- **Penjelasan**: Memuat input `posisi_magang`, `jadwal_wawancara` (`datetime-local`), `metode_wawancara` (`Online`/`Offline`), `lokasi_atau_link`, `batas_respons`, dan `pesan_hr`.

#### 6.4.6 `resources/views/hr/reschedules/index.blade.php`
- **Fungsi**: Panel HR untuk meninjau pengajuan perubahan jadwal (reschedule) dari mahasiswa.
```blade
                                    @if ($item->status_reschedule === 'Pending')
                                        <form action="{{ route('reschedules.review', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="mb-2">
                                                <input type="text" name="catatan_hr" class="form-control form-control-sm" placeholder="Catatan HR (opsional)">
                                            </div>
                                            <div class="d-flex gap-1">
                                                <button type="submit" name="status_reschedule" value="Approved" class="btn btn-sm btn-primary w-50">Approve</button>
                                                <button type="submit" name="status_reschedule" value="Rejected" class="btn btn-sm btn-danger w-50" onclick="return confirm('Tolak usulan jadwal ini?')">Reject</button>
                                            </div>
                                        </form>
```
- **Penjelasan**: Menampilkan urutan pengajuan (`1/2` atau `2/2`), perbandingan jadwal awal vs jadwal usulan, alasan mahasiswa, dan tombol Approve/Reject.

#### 6.4.7 `resources/views/hr/selections/index.blade.php`
- **Fungsi**: Panel HR untuk menetapkan hasil akhir seleksi (`Accepted` atau `Rejected`) setelah wawancara.
```blade
                                    @if (
                                        $item->hasil_akhir === 'Pending' &&
                                            !in_array($item->status_undangan, ['Declined', 'Berakhir', 'Closed by Candidate']))
                                        <form action="{{ route('hr.selections.decide', $item->id) }}" method="POST">
                                            @csrf
```
- **Penjelasan**: Form keputusan hanya muncul bila hasil masih `Pending` dan proses belum berakhir/ditolak/ditutup kandidat.

#### 6.4.8 `resources/views/hr/shortlists/index.blade.php`
- **Fungsi**: Manajemen daftar shortlist HR (form buat daftar baru + tabel daftar dengan jumlah kandidat).
```blade
            <form method="POST" action="{{ route('hr.shortlists.store') }}" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-5">
                    <label for="nama_shortlist" class="form-label">Nama Daftar</label>
                    <input type="text" id="nama_shortlist" name="nama_shortlist" maxlength="100" value="{{ old('nama_shortlist') }}"
                        class="form-control @error('nama_shortlist') is-invalid @enderror" placeholder="Nama daftar">
```
- **Penjelasan**: Menyediakan tombol `Buka` untuk melihat isi kandidat dan `Hapus` untuk menghapus daftar beserta isinya.

#### 6.4.9 `resources/views/hr/shortlists/show.blade.php`
- **Fungsi**: Halaman isi kandidat pada satu daftar shortlist beserta tombol `Lihat Profil`, `Undang`, dan `Hapus` dari daftar.
```blade
                                        <a href="{{ route('hr.invitations.create', ['student_id' => $c->student_id, 'candidate_shortlist_id' => $c->candidate_shortlist_id]) }}"
                                            class="btn btn-sm btn-primary">
                                            Undang
                                        </a>
```
- **Penjelasan**: Meneruskan `candidate_shortlist_id` saat mengundang agar undangan tercatat berasal dari shortlist tersebut.

---

### 6.5 Student Views (`resources/views/student/**` — 9 file)

#### 6.5.1 `resources/views/student/dashboard/index.blade.php`
- **Fungsi**: Dashboard Mahasiswa dengan 4 kartu statistik dan 5 kartu menu cepat beserta badge undangan masuk.
```blade
        $statCards = [
            ['bi-envelope-paper',  'Undangan Diterima',   $stats['invitations_total']    ?? 0],
            ['bi-hourglass-split', 'Menunggu Responsmu',  $stats['invitations_pending']  ?? 0],
            ['bi-calendar2-week',  'Reschedule Diajukan', $stats['reschedule_total']     ?? 0],
            ['bi-clipboard-check', 'Hasil Seleksi',       $stats['results_total']        ?? 0],
        ];
```
- **Penjelasan**: Menggunakan desain seragam `.st-stat` dan `.st-menu` seperti dashboard HR.

#### 6.5.2 `resources/views/student/invitations/index.blade.php`
- **Fungsi**: Daftar undangan wawancara masuk mahasiswa, aksi terima/tolak, riwayat reschedule, dan form pengajuan reschedule (maks. 2x).
```blade
                $bisaReschedule =
                    !in_array($inv->status_undangan, ['Berakhir', 'Declined']) &&
                    ($jumlahReschedule === 0 ||
                        ($jumlahReschedule === 1 && $reschedulePertama->status_reschedule === 'Rejected'));
```
- **Penjelasan**: Menyinkronkan tampilan form pengajuan reschedule dengan aturan bisnis backend (kuota < 2 dan pengajuan ke-2 hanya dibuka jika ke-1 berstatus `Rejected`).

#### 6.5.3 `resources/views/student/portfolios/index.blade.php`
- **Fungsi**: Daftar portofolio mahasiswa dengan filter judul (`search`), dropdown kategori (`kategori`), badge skill, jumlah lampiran, tombol edit/hapus, dan pagination.
```blade
                                @forelse ($p->skills as $s)
                                    <span class="badge text-bg-info">{{ $s->nama_skill }}</span>
                                @empty
                                    <span class="text-muted">-</span>
                                @endforelse
```
- **Penjelasan**: Memanfaatkan hasil eager loading `$p->category`, `$p->skills`, dan `attachments_count` dari `Student\PortfolioController`.

#### 6.5.4 `resources/views/student/portfolios/create.blade.php`
- **Fungsi**: Form tambah portofolio baru (`POST` ke `mahasiswa.portofolio.store`, `enctype="multipart/form-data"`).
```blade
    <form action="{{ route('mahasiswa.portofolio.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="card-body">
            @include('student.portfolios._form')
        </div>
```
- **Penjelasan**: Membungkus partial `student.portfolios._form` agar mendukung upload file lampiran.

#### 6.5.5 `resources/views/student/portfolios/edit.blade.php`
- **Fungsi**: Form edit portofolio (`PUT` ke `mahasiswa.portofolio.update`, `enctype="multipart/form-data"`).
```blade
    <form action="{{ route('mahasiswa.portofolio.update', $portfolio) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="card-body">
            @include('student.portfolios._form', ['portfolio' => $portfolio])
        </div>
```
- **Penjelasan**: Meneruskan model `$portfolio` ke partial `_form` untuk mengisi data eksisting beserta daftar lampiran lama.

#### 6.5.6 `resources/views/student/portfolios/_form.blade.php`
- **Fungsi**: Partial form portofolio lengkap (judul, tahun, kategori, deskripsi, checkbox multi-skill, hapus lampiran lama `hapus_lampiran[]`, dan generator baris lampiran baru file/link via JS).
```javascript
            function toggle() {
                const isFile = tipe.value === 'file';
                urlInput.classList.toggle('d-none', isFile);
                fileInput.classList.toggle('d-none', !isFile);
                urlInput.disabled = isFile;
                fileInput.disabled = !isFile;
            }
```
- **Penjelasan**: Menonaktifkan input yang tidak relevan (`urlInput` vs `fileInput`) serta memulihkan baris `old('lampiran', [])` saat validasi gagal.

#### 6.5.7 `resources/views/student/selections/index.blade.php`
- **Fungsi**: Daftar hasil seleksi magang mahasiswa dan tombol pemilihan satu perusahaan magang.
```blade
                                    @if ($item->status_undangan === 'Offer Accepted')
                                        <span class="badge bg-primary">Pilihan Magang Aktif</span>
                                    @elseif ($item->hasil_akhir === 'Accepted' && !$selectedOffer && $item->status_undangan !== 'Closed by Candidate')
                                        <form action="{{ route('student.selections.accept', $item->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success">
                                                Pilih Perusahaan Ini
                                            </button>
                                        </form>
```
- **Penjelasan**: Menampilkan banner informasi *"Status Magang Terkunci"* begitu mahasiswa sudah menerima satu tawaran magang.

#### 6.5.8 `resources/views/student/skill-suggestions/index.blade.php`
- **Fungsi**: Halaman dua kolom untuk mengajukan usulan keahlian baru dan memantau riwayat status (`Pending`/`Approved`/`Rejected`).
```blade
                        <form method="POST" action="{{ route('student.skill-suggestions.store') }}">
                            @csrf
                            <input type="text" id="nama_skill" name="nama_skill" value="{{ old('nama_skill') }}"
                                class="form-control @error('nama_skill') is-invalid @enderror" maxlength="80"
                                placeholder="Contoh: Kubernetes" required>
```
- **Penjelasan**: Memakai tema `.m1-page`. *(Catatan: tag `<div class="m1-page">` belum ditutup sebelum `@endsection`.)*

#### 6.5.9 `resources/views/student/skills/index.blade.php`
- **Fungsi**: Halaman read-only referensi daftar keahlian IT dengan pencarian GET `q`, tombol `Usulkan Keahlian` (khusus Student), dan pagination.
```blade
                @if ($isStudent)
                    <a href="{{ route('student.skill-suggestions.index') }}" class="btn btn-primary">
                        <i class="bi bi-lightbulb"></i>
                        Usulkan Keahlian
                    </a>
                @endif
```
- **Penjelasan**: Memakai tema `.m1-page`. *(Catatan: tag `<div class="m1-page">` belum ditutup sebelum `@endsection`.)*


---

## 7. Routes (`routes/web.php` — 66 route web)

Bagian ini menampilkan **seluruh kode sumber `routes/web.php`** beserta tabel penjelasan lengkap untuk setiap route berdasarkan kelompok akses (Publik, Guest-Only, Auth Semua Role, Laporan Admin & HR, Admin, HR, dan Mahasiswa/Student).

### 7.1 Kode Sumber Lengkap `routes/web.php`

```php
<?php

use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ExperienceCategoryController;
use App\Http\Controllers\Admin\HrApprovalController;
use App\Http\Controllers\Admin\SkillSuggestionReviewController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Hr\CandidateController;
use App\Http\Controllers\Hr\DashboardController as HrDashboardController;
use App\Http\Controllers\Hr\InvitationController;
use App\Http\Controllers\Hr\ShortlistController;
use App\Http\Controllers\InterviewScheduleController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\SelectionResultController;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\PortfolioController;
use App\Http\Controllers\Student\SkillSuggestionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| PUBLIK (bisa dibuka siapa saja, login atau belum)
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('home');

// Guest menuju Landing Page.
// Pengguna login menuju dashboard sesuai role.
Route::get('/dashboard', function (Request $request) {
    return $request->user()
        ? redirect()->route('auth.home')
        : redirect()->route('home');
})->name('dashboard');

// M1 - Daftar Master Keahlian
// Dapat diakses Guest, Student, HR, dan Admin
Route::get('/skills', [SkillController::class, 'index'])
    ->name('skills.index');

// Halaman uji layout hanya di environment lokal
if (app()->environment('local')) {
    Route::get('/tes-layout', function () {
        return view('tes-layout');
    });
}

/*
|| GUEST-ONLY (hanya yang belum login)
*/

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');
});

/*
|--------------------------------------------------------------------------
| SUDAH LOGIN (SEMUA ROLE)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Arahkan pengguna ke dashboard berdasarkan role
    Route::get('/auth-home', function (Request $request) {

        $role = strtolower(
            $request->user()?->role?->nama_role ?? ''
        );

        $target = [
            'admin'   => 'admin.dashboard',
            'hr'      => 'hr.dashboard',
            'student' => 'student.dashboard',
        ][$role] ?? null;

        abort_unless($target, 403);

        return redirect()->route($target);
    })
        ->middleware('account.active')
        ->name('auth.home');
});

/*
|--------------------------------------------------------------------------
| LAPORAN - ADMIN DAN HR
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.active',
    'role:Admin,HR'
])->group(function () {

    Route::get('/reports', [LaporanController::class, 'index'])
        ->name('laporan.index');
});

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.active',
    'role:Admin'
])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // =====================================
        // DASHBOARD ADMIN
        // =====================================

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');


        // =====================================
        // T1 - PERSETUJUAN AKUN HR
        // =====================================

        Route::get('/hr-approvals', [HrApprovalController::class, 'index'])
            ->name('hr-approvals.index');

        Route::get('/hr-approvals/{id}', [HrApprovalController::class, 'show'])
            ->whereNumber('id')
            ->name('hr-approvals.show');

        Route::post('/hr-approvals/{id}/approve', [HrApprovalController::class, 'approve'])
            ->whereNumber('id')
            ->name('hr-approvals.approve');

        Route::post('/hr-approvals/{id}/reject', [HrApprovalController::class, 'reject'])
            ->whereNumber('id')
            ->name('hr-approvals.reject');


        // =====================================
        // M1 - MASTER KEAHLIAN
        // =====================================

        Route::get('/skills/create', [SkillController::class, 'create'])
            ->name('skills.create');

        Route::post('/skills', [SkillController::class, 'store'])
            ->name('skills.store');

        Route::get('/skills/{id}/edit', [SkillController::class, 'edit'])
            ->whereNumber('id')
            ->name('skills.edit');

        Route::put('/skills/{id}', [SkillController::class, 'update'])
            ->whereNumber('id')
            ->name('skills.update');

        Route::delete('/skills/{id}', [SkillController::class, 'destroy'])
            ->whereNumber('id')
            ->name('skills.destroy');


        // =====================================
        // M1 - REVIEW USULAN KEAHLIAN
        // =====================================

        Route::get('/skill-suggestions', [SkillSuggestionReviewController::class, 'index'])
            ->name('skill-suggestions.index');

        Route::post('/skill-suggestions/{id}/approve', [SkillSuggestionReviewController::class, 'approve'])
            ->whereNumber('id')
            ->name('skill-suggestions.approve');

        Route::post('/skill-suggestions/{id}/reject', [SkillSuggestionReviewController::class, 'reject'])
            ->whereNumber('id')
            ->name('skill-suggestions.reject');


        // =====================================
        // M2 - KATEGORI PENGALAMAN
        // =====================================

        Route::resource(
            'kategori-pengalaman',
            ExperienceCategoryController::class
        )
            ->except(['show'])
            ->parameters([
                'kategori-pengalaman' => 'kategori_pengalaman'
            ]);


        // =====================================
        // M3 - MASTER PERUSAHAAN
        // =====================================

        Route::get('/companies', [CompanyController::class, 'index'])
            ->name('companies.index');

        Route::get('/companies/create', [CompanyController::class, 'create'])
            ->name('companies.create');

        Route::post('/companies', [CompanyController::class, 'store'])
            ->name('companies.store');

        Route::get('/companies/{id}/edit', [CompanyController::class, 'edit'])
            ->whereNumber('id')
            ->name('companies.edit');

        Route::put('/companies/{id}', [CompanyController::class, 'update'])
            ->whereNumber('id')
            ->name('companies.update');

        Route::delete('/companies/{id}', [CompanyController::class, 'destroy'])
            ->whereNumber('id')
            ->name('companies.destroy');
    });


/*
|--------------------------------------------------------------------------
| HR
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.active',
    'role:HR'
])->group(function () {

    // T4 - Review reschedule
    // URL lama tetap dipertahankan
    Route::post(
        '/reschedules/{rescheduleId}/review',
        [InterviewScheduleController::class, 'reviewReschedule']
    )
        ->whereNumber('rescheduleId')
        ->name('reschedules.review');


    Route::prefix('hr')
        ->name('hr.')
        ->group(function () {

            // =====================================
            // DASHBOARD HR
            // =====================================

            Route::get('/dashboard', [HrDashboardController::class, 'index'])
                ->name('dashboard');


            // =====================================
            // T3 - PENCARIAN KANDIDAT
            // =====================================

            Route::get('/candidates', [CandidateController::class, 'index'])
                ->name('candidates.index');

            Route::get('/candidates/{id}', [CandidateController::class, 'show'])
                ->whereNumber('id')
                ->name('candidates.show');


            // =====================================
            // T3 - SHORTLIST
            // =====================================

            Route::get('/shortlists', [ShortlistController::class, 'index'])
                ->name('shortlists.index');

            Route::post('/shortlists', [ShortlistController::class, 'store'])
                ->name('shortlists.store');

            Route::get('/shortlists/{id}', [ShortlistController::class, 'show'])
                ->whereNumber('id')
                ->name('shortlists.show');

            Route::delete('/shortlists/{id}', [ShortlistController::class, 'destroy'])
                ->whereNumber('id')
                ->name('shortlists.destroy');

            Route::post('/shortlists/{id}/candidates', [ShortlistController::class, 'addCandidate'])
                ->whereNumber('id')
                ->name('shortlists.candidates.add');

            Route::delete(
                '/shortlists/{id}/candidates/{studentId}',
                [ShortlistController::class, 'removeCandidate']
            )
                ->whereNumber(['id', 'studentId'])
                ->name('shortlists.candidates.remove');


            // =====================================
            // T3 - UNDANGAN WAWANCARA
            // =====================================

            Route::get('/invitations', [InvitationController::class, 'index'])
                ->name('invitations.index');

            Route::get('/invitations/create', [InvitationController::class, 'create'])
                ->name('invitations.create');

            Route::post('/invitations', [InvitationController::class, 'store'])
                ->name('invitations.store');


            // =====================================
            // T4 - RESCHEDULE WAWANCARA
            // =====================================

            Route::get('/reschedules', [InterviewScheduleController::class, 'hrReschedules'])
                ->name('reschedules');


            // =====================================
            // T5 - HASIL SELEKSI
            // =====================================

            Route::get('/selections', [SelectionResultController::class, 'hrIndex'])
                ->name('selections');

            Route::post('/selections/{id}/decide', [SelectionResultController::class, 'storeDecision'])
                ->whereNumber('id')
                ->name('selections.decide');
        });
});


/*
|--------------------------------------------------------------------------
| MAHASISWA / STUDENT
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'account.active',
    'role:Student'
])->group(function () {

    // =====================================
    // T4 - RESPONS UNDANGAN
    // =====================================

    Route::post('/invitations/{id}/respond', [InterviewScheduleController::class, 'respondInvitation'])
        ->whereNumber('id')
        ->name('invitations.respond');

    Route::post('/invitations/{id}/reschedule', [InterviewScheduleController::class, 'requestReschedule'])
        ->whereNumber('id')
        ->name('invitations.reschedule');


    Route::prefix('student')
        ->name('student.')
        ->group(function () {

            // =====================================
            // DASHBOARD STUDENT
            // =====================================

            Route::get('/dashboard', [StudentDashboardController::class, 'index'])
                ->name('dashboard');


            // =====================================
            // M1 - USULAN KEAHLIAN
            // =====================================

            Route::get('/skill-suggestions', [SkillSuggestionController::class, 'index'])
                ->name('skill-suggestions.index');

            Route::post('/skill-suggestions', [SkillSuggestionController::class, 'store'])
                ->name('skill-suggestions.store');


            // =====================================
            // T4 - UNDANGAN WAWANCARA
            // =====================================

            Route::get('/invitations', [InterviewScheduleController::class, 'studentInvitations'])
                ->name('invitations');


            // =====================================
            // T5 - HASIL SELEKSI
            // =====================================

            Route::get('/selections', [SelectionResultController::class, 'studentIndex'])
                ->name('selections');

            Route::post('/selections/{id}/accept', [SelectionResultController::class, 'acceptOffer'])
                ->whereNumber('id')
                ->name('selections.accept');
        });


    // =====================================
    // PORTOFOLIO STUDENT
    // =====================================
    // URL dan nama route lama dipertahankan

    Route::prefix('mahasiswa')
        ->name('mahasiswa.')
        ->group(function () {

            Route::resource('portofolio', PortfolioController::class)
                ->except(['show']);
        });
});
```

### 7.2 Tabel Penjelasan Lengkap Seluruh Route

#### A. Publik (4 route)

| No | Method | URI | Nama Route | Middleware | Action / Controller | Penjelasan Fungsi |
|---|---|---|---|---|---|---|
| 1 | `GET` | `/` | `home` | `web` | `LandingController@index` | Menampilkan halaman landing publik lengkap dengan statistik agregat jumlah skill & perusahaan. |
| 2 | `GET` | `/dashboard` | `dashboard` | `web` | Closure | Redirect pintar: bila sudah login diarahkan ke `auth.home`, bila belum login diarahkan ke landing page `home`. |
| 3 | `GET` | `/skills` | `skills.index` | `web` | `SkillController@index` | Menampilkan katalog master keahlian IT (M1), dapat dicari (`?q=`) dan diakses semua role termasuk Guest. |
| 4 | `GET` | `/tes-layout` | *(unnamed)* | `web` *(hanya `local`)* | Closure → `view('tes-layout')` | Halaman sandbox pengujian palet tema Sage Green AdminLTE 4 + Vite; hanya aktif di environment lokal. |

#### B. Guest-Only (4 route)

| No | Method | URI | Nama Route | Middleware | Action / Controller | Penjelasan Fungsi |
|---|---|---|---|---|---|---|
| 5 | `GET` | `/login` | `login` | `guest` | `AuthController@showLogin` | Menampilkan form login. Pengguna yang sudah login otomatis dialihkan. |
| 6 | `POST` | `/login` | `login.submit` | `guest` | `AuthController@login` | Memproses autentikasi, memeriksa `status_akun === 'Active'` dan `status_persetujuan_hr === 'Approved'` (khusus HR), lalu meregenerasi session. |
| 7 | `GET` | `/register` | `register` | `guest` | `AuthController@showRegister` | Menampilkan form registrasi multi-peran (`Student`/`HR`) beserta daftar perusahaan aktif. |
| 8 | `POST` | `/register` | `register.submit` | `guest` | `AuthController@register` | Memproses registrasi Student (langsung aktif) atau HR (status `Inactive`/`Pending`, opsi pilih perusahaan aktif atau daftar perusahaan baru berstatus `Inactive`). |

#### C. Authenticated — Semua Role (2 route)

| No | Method | URI | Nama Route | Middleware | Action / Controller | Penjelasan Fungsi |
|---|---|---|---|---|---|---|
| 9 | `POST` | `/logout` | `logout` | `auth` | `AuthController@logout` | Mengeluarkan pengguna, menginvalidasi session, dan meregenerasi CSRF token lalu redirect ke `login`. |
| 10 | `GET` | `/auth-home` | `auth.home` | `auth`, `account.active` | Closure | Dispatcher dashboard berdasarkan `nama_role`: Admin → `admin.dashboard`, HR → `hr.dashboard`, Student → `student.dashboard`, selain itu `403`. |

#### D. Laporan Bersama Admin & HR (1 route)

| No | Method | URI | Nama Route | Middleware | Action / Controller | Penjelasan Fungsi |
|---|---|---|---|---|---|---|
| 11 | `GET` | `/reports` | `laporan.index` | `auth`, `account.active`, `role:Admin,HR` | `LaporanController@index` | Menampilkan laporan Query Builder: rekap talenta per skill & rekap rekrutmen per perusahaan (HR difilter hanya perusahaannya sendiri). |

#### E. Admin (`prefix: /admin`, `name: admin.*`, middleware: `auth`, `account.active`, `role:Admin`) — 25 route

| No | Method | URI | Nama Route | Constraint | Action / Controller | Penjelasan Fungsi |
|---|---|---|---|---|---|---|
| 12 | `GET` | `/admin/dashboard` | `admin.dashboard` | — | `Admin\DashboardController@index` | Dashboard ringkasan Admin (akun aktif, master data, total undangan) dengan isolasi error per bagian. |
| 13 | `GET` | `/admin/hr-approvals` | `admin.hr-approvals.index` | — | `Admin\HrApprovalController@index` | Daftar antrean pendaftar HR berstatus `Pending` (T1). |
| 14 | `GET` | `/admin/hr-approvals/{id}` | `admin.hr-approvals.show` | `id` numerik | `Admin\HrApprovalController@show` | Detail akun HR & perusahaan terkait untuk peninjauan Admin. |
| 15 | `POST` | `/admin/hr-approvals/{id}/approve` | `admin.hr-approvals.approve` | `id` numerik | `Admin\HrApprovalController@approve` | Menyetujui & mengaktifkan akun HR (dengan `lockForUpdate()`; wajib konfirmasi `verify_company` jika perusahaan masih `Inactive`). |
| 16 | `POST` | `/admin/hr-approvals/{id}/reject` | `admin.hr-approvals.reject` | `id` numerik | `Admin\HrApprovalController@reject` | Menolak pendaftaran HR (`status_persetujuan_hr = 'Rejected'`, akun tetap `Inactive`, status perusahaan tidak diubah). |
| 17 | `GET` | `/admin/skills/create` | `admin.skills.create` | — | `SkillController@create` | Form tambah master keahlian baru (M1). |
| 18 | `POST` | `/admin/skills` | `admin.skills.store` | — | `SkillController@store` | Menyimpan keahlian baru dengan validasi unik case-insensitive PostgreSQL. |
| 19 | `GET` | `/admin/skills/{id}/edit` | `admin.skills.edit` | `id` numerik | `SkillController@edit` | Form edit keahlian. |
| 20 | `PUT` | `/admin/skills/{id}` | `admin.skills.update` | `id` numerik | `SkillController@update` | Memperbarui data keahlian dengan validasi unik kecuali ID sendiri. |
| 21 | `DELETE` | `/admin/skills/{id}` | `admin.skills.destroy` | `id` numerik | `SkillController@destroy` | Menghapus keahlian jika belum dipakai pada tabel `portfolio_skill`. |
| 22 | `GET` | `/admin/skill-suggestions` | `admin.skill-suggestions.index` | — | `Admin\SkillSuggestionReviewController@index` | Daftar antrean usulan skill baru dari mahasiswa (urut FIFO). |
| 23 | `POST` | `/admin/skill-suggestions/{id}/approve` | `admin.skill-suggestions.approve` | `id` numerik | `Admin\SkillSuggestionReviewController@approve` | Menyetujui usulan, otomatis menambahkan ke tabel `skills` secara transaksional dengan `lockForUpdate()`. |
| 24 | `POST` | `/admin/skill-suggestions/{id}/reject` | `admin.skill-suggestions.reject` | `id` numerik | `Admin\SkillSuggestionReviewController@reject` | Menolak usulan skill beserta catatan Admin opsional (`catatan_admin`). |
| 25 | `GET` | `/admin/kategori-pengalaman` | `admin.kategori-pengalaman.index` | — | `Admin\ExperienceCategoryController@index` | Daftar master kategori pengalaman (M2) dengan jumlah pemakaian & pencarian. |
| 26 | `GET` | `/admin/kategori-pengalaman/create` | `admin.kategori-pengalaman.create` | — | `Admin\ExperienceCategoryController@create` | Form tambah kategori pengalaman. |
| 27 | `POST` | `/admin/kategori-pengalaman` | `admin.kategori-pengalaman.store` | — | `Admin\ExperienceCategoryController@store` | Menyimpan kategori pengalaman baru. |
| 28 | `GET` | `/admin/kategori-pengalaman/{kategori_pengalaman}/edit` | `admin.kategori-pengalaman.edit` | Route Model Binding | `Admin\ExperienceCategoryController@edit` | Form edit kategori pengalaman. |
| 29 | `PUT`/`PATCH` | `/admin/kategori-pengalaman/{kategori_pengalaman}` | `admin.kategori-pengalaman.update` | Route Model Binding | `Admin\ExperienceCategoryController@update` | Memperbarui kategori pengalaman. |
| 30 | `DELETE` | `/admin/kategori-pengalaman/{kategori_pengalaman}` | `admin.kategori-pengalaman.destroy` | Route Model Binding | `Admin\ExperienceCategoryController@destroy` | Menghapus kategori jika belum dipakai portofolio. |
| 31 | `GET` | `/admin/companies` | `admin.companies.index` | — | `Admin\CompanyController@index` | Daftar master perusahaan (M3) dengan pencarian, jumlah HR, dan pagination. |
| 32 | `GET` | `/admin/companies/create` | `admin.companies.create` | — | `Admin\CompanyController@create` | Form tambah perusahaan. |
| 33 | `POST` | `/admin/companies` | `admin.companies.store` | — | `Admin\CompanyController@store` | Menyimpan perusahaan baru (dukungan upload logo ke disk `public` & cek duplikat case-insensitive). |
| 34 | `GET` | `/admin/companies/{id}/edit` | `admin.companies.edit` | `id` numerik | `Admin\CompanyController@edit` | Form edit perusahaan. |
| 35 | `PUT` | `/admin/companies/{id}` | `admin.companies.update` | `id` numerik | `Admin\CompanyController@update` | Memperbarui perusahaan & mengganti file logo lama bila ada upload baru. |
| 36 | `DELETE` | `/admin/companies/{id}` | `admin.companies.destroy` | `id` numerik | `Admin\CompanyController@destroy` | Menghapus perusahaan (dan file logo) hanya jika tidak terhubung dengan akun HR. |

#### F. HR (middleware: `auth`, `account.active`, `role:HR`) — 16 route

| No | Method | URI | Nama Route | Constraint | Action / Controller | Penjelasan Fungsi |
|---|---|---|---|---|---|---|
| 37 | `POST` | `/reschedules/{rescheduleId}/review` | `reschedules.review` | `rescheduleId` numerik | `InterviewScheduleController@reviewReschedule` | Menyetujui/menolak pengajuan reschedule mahasiswa (T4); URL lama dipertahankan di luar prefix `/hr`. |
| 38 | `GET` | `/hr/dashboard` | `hr.dashboard` | — | `Hr\DashboardController@index` | Dashboard statistik & menu cepat aktivitas rekrutmen HR. |
| 39 | `GET` | `/hr/candidates` | `hr.candidates.index` | — | `Hr\CandidateController@index` | Pencarian & filter kandidat mahasiswa aktif berdasarkan nama, skill, dan `is_available` (T3). |
| 40 | `GET` | `/hr/candidates/{id}` | `hr.candidates.show` | `id` numerik | `Hr\CandidateController@show` | Detail profil, portofolio, skill, lampiran kandidat, serta aksi cepat tambah ke shortlist. |
| 41 | `GET` | `/hr/shortlists` | `hr.shortlists.index` | — | `Hr\ShortlistController@index` | Daftar folder shortlist milik HR beserta jumlah kandidat di tiap daftar. |
| 42 | `POST` | `/hr/shortlists` | `hr.shortlists.store` | — | `Hr\ShortlistController@store` | Membuat daftar shortlist baru milik HR. |
| 43 | `GET` | `/hr/shortlists/{id}` | `hr.shortlists.show` | `id` numerik | `Hr\ShortlistController@show` | Menampilkan isi kandidat pada satu daftar shortlist milik HR. |
| 44 | `DELETE` | `/hr/shortlists/{id}` | `hr.shortlists.destroy` | `id` numerik | `Hr\ShortlistController@destroy` | Menghapus daftar shortlist beserta seluruh anggotanya dalam transaksi DB. |
| 45 | `POST` | `/hr/shortlists/{id}/candidates` | `hr.shortlists.candidates.add` | `id` numerik | `Hr\ShortlistController@addCandidate` | Menambahkan kandidat ke daftar shortlist (mencegah duplikasi dalam daftar sama). |
| 46 | `DELETE` | `/hr/shortlists/{id}/candidates/{studentId}` | `hr.shortlists.candidates.remove` | keduanya numerik | `Hr\ShortlistController@removeCandidate` | Mengeluarkan kandidat dari daftar shortlist. |
| 47 | `GET` | `/hr/invitations` | `hr.invitations.index` | — | `Hr\InvitationController@index` | Riwayat undangan wawancara yang dikirim HR yang login. |
| 48 | `GET` | `/hr/invitations/create` | `hr.invitations.create` | — | `Hr\InvitationController@create` | Form kirim undangan wawancara kepada kandidat terpilih (`?student_id=`). |
| 49 | `POST` | `/hr/invitations` | `hr.invitations.store` | — | `Hr\InvitationController@store` | Menyimpan undangan baru dengan validasi jadwal, batas respons, URL jika Online, dan anti-duplikasi aktif. |
| 50 | `GET` | `/hr/reschedules` | `hr.reschedules` | — | `InterviewScheduleController@hrReschedules` | Daftar pengajuan perubahan jadwal wawancara dari kandidat milik HR ini (T4). |
| 51 | `GET` | `/hr/selections` | `hr.selections` | — | `SelectionResultController@hrIndex` | Daftar kandidat wawancara untuk pencatatan keputusan akhir seleksi (T5). |
| 52 | `POST` | `/hr/selections/{id}/decide` | `hr.selections.decide` | `id` numerik | `SelectionResultController@storeDecision` | Menetapkan keputusan akhir (`Accepted`/`Rejected`) beserta `pesan_hr` dan `decided_at`. |

#### G. Mahasiswa / Student (middleware: `auth`, `account.active`, `role:Student`) — 14 route

| No | Method | URI | Nama Route | Constraint | Action / Controller | Penjelasan Fungsi |
|---|---|---|---|---|---|---|
| 53 | `POST` | `/invitations/{id}/respond` | `invitations.respond` | `id` numerik | `InterviewScheduleController@respondInvitation` | Mahasiswa menerima (`Accepted`) atau menolak (`Declined`) undangan wawancara (T4). |
| 54 | `POST` | `/invitations/{id}/reschedule` | `invitations.reschedule` | `id` numerik | `InterviewScheduleController@requestReschedule` | Mahasiswa mengajukan jadwal wawancara baru (maks. 2x; ke-2 hanya jika ke-1 ditolak HR). |
| 55 | `GET` | `/student/dashboard` | `student.dashboard` | — | `Student\DashboardController@index` | Dashboard ringkasan undangan, reschedule, dan hasil seleksi milik mahasiswa. |
| 56 | `GET` | `/student/skill-suggestions` | `student.skill-suggestions.index` | — | `Student\SkillSuggestionController@index` | Riwayat & form pengajuan usulan keahlian baru oleh mahasiswa (M1). |
| 57 | `POST` | `/student/skill-suggestions` | `student.skill-suggestions.store` | — | `Student\SkillSuggestionController@store` | Menyimpan usulan skill baru (dicek agar belum ada di master maupun antrean `Pending`). |
| 58 | `GET` | `/student/invitations` | `student.invitations` | — | `InterviewScheduleController@studentInvitations` | Daftar undangan wawancara masuk beserta riwayat reschedule milik mahasiswa (T4). |
| 59 | `GET` | `/student/selections` | `student.selections` | — | `SelectionResultController@studentIndex` | Melihat hasil akhir seleksi magang & status tawaran aktif (T5). |
| 60 | `POST` | `/student/selections/{id}/accept` | `student.selections.accept` | `id` numerik | `SelectionResultController@acceptOffer` | Memilih **satu** tawaran magang `Accepted`; otomatis menutup tawaran lain (`Closed by Candidate`) dan mengubah `is_available = false`. |
| 61 | `GET` | `/mahasiswa/portofolio` | `mahasiswa.portofolio.index` | — | `Student\PortfolioController@index` | Daftar portofolio milik mahasiswa dengan filter judul & kategori (T2). |
| 62 | `GET` | `/mahasiswa/portofolio/create` | `mahasiswa.portofolio.create` | — | `Student\PortfolioController@create` | Form tambah portofolio baru beserta pilihan skill & multi-lampiran. |
| 63 | `POST` | `/mahasiswa/portofolio` | `mahasiswa.portofolio.store` | — | `Student\PortfolioController@store` | Menyimpan portofolio, pivot skill, dan upload file/link lampiran secara transaksional. |
| 64 | `GET` | `/mahasiswa/portofolio/{portofolio}/edit` | `mahasiswa.portofolio.edit` | Route Model Binding | `Student\PortfolioController@edit` | Form edit portofolio milik sendiri (cek otorisasi 403). |
| 65 | `PUT`/`PATCH` | `/mahasiswa/portofolio/{portofolio}` | `mahasiswa.portofolio.update` | Route Model Binding | `Student\PortfolioController@update` | Memperbarui portofolio, `sync` skill, hapus lampiran terpilih, dan tambah lampiran baru dengan *two-phase file cleanup*. |
| 66 | `DELETE` | `/mahasiswa/portofolio/{portofolio}` | `mahasiswa.portofolio.destroy` | Route Model Binding | `Student\PortfolioController@destroy` | Menghapus portofolio milik sendiri beserta seluruh file fisik lampirannya. |
