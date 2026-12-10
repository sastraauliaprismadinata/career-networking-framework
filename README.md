# Career Networking & Talent Discovery Platform

Platform career networking untuk mahasiswa Teknik Informasi UNAIR. Mahasiswa memasang profil, skill, dan portofolio; HR perusahaan mencari kandidat, menyimpan ke shortlist, lalu mengirim undangan wawancara/magang.

Proyek UAS Laravel 

## Anggota Kelompok & Pembagian Peran

| Nama | NIM | Peran | Master / Transaksi | Bagian yang Dikerjakan |
|------|-----|-------|--------------------|------------------------|
| Sastra Aulia Prismadinata (ketua) | 434251141 | Anggota 1 | M1, T1 | Repo & branch, autentikasi, RBAC, seeder akun, migration & seeder data awal |
| Naura Putri Prasanti | 434251150 | Anggota 2 | M2, T2 | Layout Blade, halaman Guest, dashboard tiap role |
| Dava Celica Gladys | 434251146 | Anggota 3 | M3, T3 | Pengujian otomatis, ERD, README, Docker (opsional) |
| Syahrisam Rafif Thufail | 434251151 | Anggota 4 | T4, T5 | Laporan Query Builder, review pull request, Access Matrix, pemeriksaan alur lintas role |

## Detail Pengerjaan Anggota

Bagian ini merinci tanggung jawab masing-masing anggota Kelompok Sastra. Ringkasan peran ada pada tabel *Anggota Kelompok & Pembagian Peran* di atas.

### 1. Sastra Aulia Prismadinata, M1 dan T1

| Bagian | Detail Pengerjaan |
|--------|-------------------|
| Repository & branch | Mengelola repository proyek tim.<br>Mengatur branch kerja dan alur merge antaranggota. |
| Autentikasi | Register, login, dan logout.<br>Pengelolaan proses autentikasi pengguna. |
| RBAC | Pengelolaan role di database dan relasi `users` dengan `roles`.<br>Middleware pembatasan akses dan otorisasi di sisi server.<br>Akses tanpa izin menghasilkan 403, Guest dialihkan ke login. |
| Seeder akun | Akun awal untuk Student, HR, dan Admin (Guest tanpa akun).<br>Menyediakan informasi akun seeder untuk README. |
| Migration & seeder data awal (lintas modul) | Membuat seluruh migration (15 tabel) lengkap dengan primary key, foreign key, dan relasi sesuai ERD.<br>Seeder data awal: 3 role, 15 skill, 4 kategori pengalaman, 3 perusahaan demo, 4 contoh portofolio beserta lampiran.<br>Berkoordinasi dengan semua PIC modul yang menyampaikan kebutuhan tabel, atribut, dan relasi. |
| M1: Master Keahlian (`skills`) | CRUD, validasi, search, dan pagination.<br>Penanganan keahlian yang sudah dipakai bagian lain. |
| T1: Pendaftaran & Persetujuan Akun | Pendaftaran Student dan HR.<br>Admin menyetujui atau menolak pendaftaran HR.<br>Pengelolaan status akun sesuai aturan bisnis. |


### 2. Naura Putri Prasanti, M2 dan T2

| Bagian | Detail Pengerjaan |
|--------|-------------------|
| Layout Blade | Layout utama aplikasi dan struktur layout bersama.<br>Partial navbar, sidebar, dan footer.<br>Tampilan menyesuaikan role bila diperlukan dan konsisten di semua halaman shared layout. |
| Halaman Guest | Halaman yang dapat diakses Guest (katalog publik kandidat, profil dan portofolio publik).<br>Berkoordinasi dengan Sastra untuk halaman autentikasi yang memakai shared layout. |
| Dashboard tiap role | Ringkasan dan statistik sesuai role: Student (milik sendiri), HR (perusahaan), Admin (sistem). |
| M2: Master Kategori Pengalaman (`experience_categories`) | CRUD, validasi, search, dan pagination.<br>Penanganan kategori yang sudah dipakai. |
| T2: Pengisian Portofolio & Skill | Pengelolaan pengalaman mahasiswa dan proyek/portofolio (`portfolios`).<br>Pengelolaan skill pada portofolio (`portfolio_skill`).<br>Lampiran dan tautan: PDF, gambar, GitHub, deployed link (`portfolio_attachments`).<br>Mahasiswa dapat mengedit data portofolionya. |

### 3. Dava Celica Gladys, M3 dan T3

| Bagian | Detail Pengerjaan |
|--------|-------------------|
| Pengujian otomatis | Feature Test: Auth, Register UNAIR, RBAC (403), CRUD Company, Candidate, Shortlist, Invitation. |
| ERD & dokumentasi database | Menyusun dan menyempurnakan ERD berdasarkan CDM yang disepakati.<br>Memastikan relasi antarentitas sesuai proses bisnis dan mendokumentasikan rancangan database. |
| README & dokumentasi setup | Deskripsi aplikasi, anggota dan pembagian tugas, ERD, daftar master dan transaksi.<br>Panduan instalasi, akun seeder (dari Sastra), dan Access Matrix (dari Rafif). |
| Docker (opsional) | Konfigurasi dua service: `app` (PHP 8.3) dan `db` (PostgreSQL 18). |
| M3: Master Perusahaan (`companies`) | CRUD nama, industri, deskripsi, website, alamat, dan logo.<br>Validasi, search, dan pagination.<br>Aturan untuk perusahaan yang sudah terhubung dengan akun HR. |
| T3: Pengajuan Undangan Wawancara | HR mencari dan memfilter kandidat (skill, Open to Opportunities).<br>HR melihat profil dan portofolio kandidat.<br>HR menyimpan kandidat ke shortlist (`shortlist_lists`, `candidate_shortlists`).<br>HR mengirim undangan (`interview_invitations`): posisi magang, tanggal, waktu, metode, lokasi/link meeting, deadline respons, pesan personal. |

### 4. Syahrisam Rafif Thufail, T4 dan T5

| Bagian | Detail Pengerjaan |
|--------|-------------------|
| Laporan Query Builder (`LaporanController`) | Laporan Rekapitulasi untuk Admin dan HR (HR hanya data perusahaannya, Admin semua).<br>Rekap talenta per keahlian: jumlah mahasiswa dan portofolio per skill (join `skills`, `portfolio_skill`, `portfolios`; `groupBy` dan `COUNT DISTINCT`).<br>Rekap rekrutmen per perusahaan: jumlah undangan serta hasil Accepted, Rejected, Pending (join `companies`, `hr_profiles`, `interview_invitations`). |
| Review pull request | Meninjau pull request anggota tim sebelum digabungkan. |
| T4: Terima Undangan & Penjadwalan | Mahasiswa menerima atau menolak undangan wawancara.<br>Mahasiswa mengajukan reschedule, maksimal 2x (`interview_reschedules`).<br>HR menerima atau menolak reschedule.<br>Pengelolaan perubahan status undangan sesuai aturan bisnis. |
| T5: Hasil Seleksi/Penerimaan Magang | HR mencatat hasil seleksi, mahasiswa dapat melihatnya.<br>Status Accepted, Rejected, dan Pending.<br>Mahasiswa hanya dapat memilih satu perusahaan untuk magang.<br>Pengelolaan konsekuensi pemilihan satu tawaran terhadap tawaran perusahaan lain. |
| Access Matrix | Dokumentasi hak akses Guest, Student, HR, dan Admin, konsisten dengan implementasi RBAC.<br>Berkoordinasi dengan Sastra soal middleware dan pembatasan akses. |
| Pemeriksaan alur recruitment lintas role | Memeriksa keterhubungan antarmodul.<br>Menguji alur dari pencarian kandidat, undangan, penjadwalan, sampai hasil seleksi. |

## Fitur Utama

- **Mahasiswa**: kelola profil, skill, dan portofolio; terima atau tolak undangan; ajukan reschedule.
- **HR**: cari dan filter kandidat (skill, Open to Opportunities), lihat profil dan portofolio, simpan ke beberapa daftar shortlist, kirim undangan (posisi magang, tanggal, waktu, metode, lokasi/link meeting, deadline respons, pesan personal).
- **Admin**: CRUD perusahaan (nama, industri, deskripsi, website, alamat, logo) dengan validasi, pencarian, dan pagination.
- Autentikasi dan RBAC (akses tanpa izin menghasilkan 403).

## Data Master dan Transaksi

**Data master**

| Kode | Data Master | PIC | Keterangan |
|------|-------------|-----|------------|
| M1 | Master Keahlian (`skills`) | Sastra | CRUD, validasi, search, pagination; penanganan keahlian yang sudah dipakai |
| M2 | Master Kategori Pengalaman (`experience_categories`) | Naura | CRUD, validasi, search, pagination; penanganan kategori yang sudah dipakai |
| M3 | Master Perusahaan (`companies`) | Dava | CRUD (nama, industri, deskripsi, website, alamat, logo), validasi, search, pagination; aturan untuk perusahaan yang terhubung akun HR |

**Transaksi**

| Kode | Transaksi | Pelaku | Keterangan |
|------|-----------|--------|------------|
| T1 | Pendaftaran & Persetujuan Akun | Student, HR, Admin | Student dan HR mendaftar; Admin menyetujui atau menolak pendaftaran HR; pengelolaan status akun |
| T2 | Pengisian Portofolio & Skill | Student | Pengalaman, proyek/portofolio, skill, lampiran (PDF, gambar, GitHub, deployed link) |
| T3 | Pengajuan Undangan Wawancara | HR | Cari kandidat, lihat profil & portofolio, simpan ke shortlist, kirim undangan (posisi, tanggal, waktu, metode, lokasi/link, deadline respons, pesan) |
| T4 | Terima Undangan & Penjadwalan | Student, HR | Student menerima/menolak undangan dan mengajukan reschedule; HR menerima/menolak reschedule |
| T5 | Hasil Seleksi/Penerimaan Magang | HR, Student | HR mencatat hasil (Accepted, Rejected, Pending); Student hanya dapat memilih satu perusahaan untuk magang |

**Laporan (Query Builder)**: Laporan Rekapitulasi (`LaporanController`, oleh Rafif), hanya untuk Admin dan HR. Berisi (1) rekap talenta per keahlian: jumlah mahasiswa dan portofolio per skill (join `skills`, `portfolio_skill`, `portfolios`; `groupBy` dan `COUNT DISTINCT`), dan (2) rekap rekrutmen per perusahaan: jumlah undangan serta hasil Accepted, Rejected, dan Pending (join `companies`, `hr_profiles`, `interview_invitations`). HR hanya melihat data perusahaannya sendiri, Admin melihat semua.



## Instalasi dari Nol

```bash
# 1. Clone repo
git clone <url-repo> career-networking-framework
cd career-networking-framework

# 2. Install dependency
composer install
npm install && npm run build

# 3. Konfigurasi environment
cp .env.example .env
php artisan key:generate
```

Buat database kosong di PostgreSQL (mis. `career_networking`), lalu sesuaikan `.env`:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=career_networking
DB_USERNAME=postgres
DB_PASSWORD=<password-anda>
```

```bash
# 4. Migrasi dan seeder
php artisan migrate --seed

# 5. Storage link (untuk logo/lampiran)
php artisan storage:link

# 6. Jalankan aplikasi
php artisan serve
```

Buka `http://127.0.0.1:8000`.

## Akun Seeder

Guest tidak memerlukan akun. Akun berikut dibuat otomatis oleh seeder:

| Role | Email | Password |
|------|-------|----------|
| Admin | admin.demo@example.test | DemoAdmin123! |
| HR | hr.demo@example.test | HrDemo123! |
| Student | student.demo@example.test | StudentDemo123! |

Data awal lain dari seeder: 3 role, 15 skill, 4 kategori pengalaman (Organisasi, Magang, Proyek, Kompetisi), 3 perusahaan demo, dan 4 contoh portofolio beserta lampiran. Akun HR demo terhubung ke PT Demo Solusi Digital.

## Matriks Hak Akses

Notasi: C (create), R (read), U (update), D (delete), `-` tidak ada akses.

| Modul / Fitur | Guest | Student | HR | Admin |
|---------------|:-----:|:-------:|:--:|:-----:|
| **Autentikasi & Akun** | | | | |
| Registrasi akun (Student / HR) | C | - | - | - |
| Login & Logout | C | R / D | R / D | R / D |
| Persetujuan / penolakan akun HR (T1) | - | - | - | R, U |
| Manajemen status akun pengguna (`users`) | - | - | - | R, U |
| **Halaman Publik & Dashboard** | | | | |
| Katalog publik kandidat (read-only) | R | R | R | R |
| Profil & portofolio publik mahasiswa | R | R | R | R |
| Dashboard ringkasan sesuai role | - | R (milik sendiri) | R (perusahaan) | R (sistem) |
| **Data Master (M1 - M3)** | | | | |
| M1: Master Keahlian (`skills`) | R | R | R | C, R, U, D |
| Usulan skill baru (`skill_suggestions`) | - | C, R (milik sendiri) | - | R, U (approve/reject) |
| M2: Master Kategori Pengalaman (`experience_categories`) | R | R | R | C, R, U, D |
| M3: Master Perusahaan (`companies`) | R | R | R, U (perusahaannya) | C, R, U, D |
| **Transaksi Utama (T1 - T5)** | | | | |
| Profil mahasiswa & status Open to Opportunities (`student_profiles`) | - | R, U (milik sendiri) | R | R |
| T2: Portofolio & keahlian (`portfolios`, `portfolio_skill`) | R | C, R, U, D (milik sendiri) | R | R |
| T2: Lampiran portofolio (`portfolio_attachments`) | R | C, R, U, D (milik sendiri) | R | R |
| T3: Pencarian & filter kandidat | - | - | R | R |
| T3: Daftar shortlist (`shortlist_lists`, `candidate_shortlists`) | - | - | C, R, U, D (milik sendiri) | R |
| T3: Pengiriman undangan wawancara (`interview_invitations`) | - | - | C, R (milik sendiri) | R |
| T4: Terima / tolak undangan wawancara (`interview_invitations`) | - | R, U (milik sendiri) | R (milik sendiri) | R |
| T4: Pengajuan reschedule maks. 2x (`interview_reschedules`) | - | C, R (milik sendiri) | R (milik sendiri) | R |
| T5: Hasil seleksi | *...* | *...* | *...* | *...* |
| Laporan rekap (Query Builder) | - | - | R (perusahaan sendiri) | R (semua) |

Pembatasan akses dilakukan di sisi server dengan middleware; akses tanpa izin menghasilkan 403, dan Guest dialihkan ke halaman login.

## Database & ERD

Database memiliki 15 tabel: `roles`, `users`, `student_profiles`, `experience_categories`, `portfolios`, `skills`, `portfolio_skill`, `companies`, `hr_profiles`, `candidate_shortlists`, `interview_invitations`, `portfolio_attachments`, `shortlist_lists`, `interview_reschedules`, `skill_suggestions`.

# ERD
![alt text](<ERD Career Networking.png>)


## Menjalankan Pengujian

Buat database khusus testing (mis. `career_networking_test`) dan atur di `.env.testing`, lalu:

```bash
php artisan test
```

Cakupan Feature Test: Auth, Register UNAIR, RBAC (403), CRUD Company, Candidate, Shortlist, Invitation.

## Docker (Opsional)

Docker menjalankan dua service: `app` (PHP 8.3, port 8000) dan `db` (PostgreSQL 18, port host 5433).

```bash
# 1. Siapkan environment
cp .env.example .env

# 2. Buat APP_KEY lalu tempel hasilnya ke baris APP_KEY= di .env
docker compose run --rm app php artisan key:generate --show

# 3. Build dan jalankan
docker compose up -d --build

# 4. Migrasi dan seeder
docker compose exec app php artisan migrate --seed --force
docker compose exec app php artisan storage:link
```

Aplikasi berjalan di `http://localhost:8000`. Konfigurasi database diatur lewat `docker-compose.yml` (database `career_networking`, user `postgres`). Untuk mengakses database dari pgAdmin di komputer, gunakan host `localhost` dan port `5433`.

Menghentikan: `docker compose down` (tambahkan `-v` untuk menghapus data database).

> Image memakai `composer install --no-dev`, jadi pengujian (`php artisan test`) dijalankan di lingkungan lokal.

## Struktur Singkat

```
## Struktur Proyek
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── CompanyController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── ExperienceCategoryController.php
│   │   │   ├── HrApprovalController.php
│   │   │   └── SkillSuggestionReviewController.php
|   |   |
│   │   ├── Hr/
│   │   │   ├── CandidateController.php
│   │   │   ├── DashboardController.php
│   │   │   ├── InvitationController.php
│   │   │   └── ShortlistController.php
|   |   |
│   │   ├── Student/
│   │   │   ├── DashboardController.php
│   │   │   ├── PortfolioController.php
│   │   │   └── SkillSuggestionController.php
|   |   |
│   │   ├── AuthController.php
│   │   ├── Controller.php
│   │   ├── DashboardController.php
│   │   ├── InterviewScheduleController.php
│   │   ├── LandingController.php
│   │   ├── LaporanController.php
│   │   ├── SelectionResultController.php
│   │   └── SkillController.php
|   |
│   └── Middleware/
│       ├── CheckRole.php
│       └── EnsureActiveAccount.php
|
├── Models/
│   ├── Company.php
│   ├── ExperienceCategory.php
│   ├── HrProfile.php
│   ├── Portfolio.php
│   ├── PortfolioAttachment.php
│   ├── Role.php
│   ├── Skill.php
│   ├── SkillSuggestion.php
│   ├── StudentProfile.php
│   └── User.php
|
└── Providers/
    └── AppServiceProvider.php

database/
├── factories/
|   |
│   └── UserFactory.php
|
├── migrations/                #setiap file diawali timestamp
│   ├── create_users_table
│   ├── create_cache_table
│   ├── create_jobs_table
│   ├── create_roles_table
│   ├── add_role_and_status_to_users_table
│   ├── create_skills_table
│   ├── create_experience_categories_table
│   ├── create_companies_table
│   ├── create_student_profiles_table
│   ├── create_hr_profiles_table
│   ├── create_portfolios_table
│   ├── create_portfolio_skill_table
│   ├── create_portfolio_attachments_table
│   ├── create_skill_suggestions_table
│   ├── create_shortlist_lists_table
│   ├── create_candidate_shortlists_table
│   ├── create_interview_invitations_table
│   └── create_interview_reschedules_table
└── seeders/
    ├── CompanySeeder.php
    ├── DemoAccountSeeder.php
    ├── ExperienceCategorySeeder.php
    ├── PortofolioSeeder.php
    ├── RoleSeeder.php
    ├── SkillSeeder.php
    └── UserSeeder.php

resources/
├── css/
│   └── app.css
├── js/
│   └── app.js
└── views/
    ├── admin/
    │   ├── companies/
    │   │   ├── create.blade.php
    │   │   ├── edit.blade.php
    │   │   ├── form.blade.php
    │   │   └── index.blade.php
    │   ├── dashboard/
    │   │   ├── partials/
    │   │   │   ├── _eror.blade.php
    │   │   │   └── _stat.blade.php
    │   │   └── index.blade.php
    │   ├── experience-categories/
    │   │   ├── _form.blade.php
    │   │   ├── create.blade.php
    │   │   ├── edit.blade.php
    │   │   └── index.blade.php
    │   ├── hr-approvals/
    │   │   ├── index.blade.php
    │   │   └── show.blade.php
    │   ├── skill-suggestions/
    │   │   └── index.blade.php
    │   └── skills/
    │       ├── create.blade.php
    │       ├── edit.blade.php
    │       └── index.blade.php
    ├── auth/
    │   ├── home.blade.php
    │   ├── login.blade.php
    │   └── register.blade.php
    ├── hr/
    │   ├── candidates/
    │   │   ├── index.blade.php
    │   │   └── show.blade.php
    │   ├── dashboard/
    │   │   └── index.blade.php
    │   ├── invitations/
    │   │   ├── create.blade.php
    │   │   └── index.blade.php
    │   ├── reschedules/
    │   │   └── index.blade.php
    │   ├── selections/
    │   │   └── index.blade.php
    │   └── shortlists/
    │       ├── index.blade.php
    │       └── show.blade.php
    ├── laporan/
    │   └── index.blade.php
    ├── layouts/
    │   ├── partials/
    │   │   ├── footer.blade.php
    │   │   ├── navbar.blade.php
    │   │   └── sidebar.blade.php
    │   ├── app.blade.php
    │   └── guest.blade.php
    ├── student/
    │   ├── dashboard/
    │   │   └── index.blade.php
    │   ├── invitations/
    │   │   └── index.blade.php
    │   ├── portfolios/
    │   │   ├── _form.blade.php
    │   │   ├── create.blade.php
    │   │   ├── edit.blade.php
    │   │   └── index.blade.php
    │   ├── selections/
    │   │   └── index.blade.php
    │   ├── skill-suggestions/
    │   │   └── index.blade.php
    │   └── skills/
    │       └── index.blade.php
    ├── dashboard.blade.php
    └── tes-layout.blade.php

routes/
├── console.php
└── web.php

tests/
├── Feature/
│   ├── AuthTest.php
│   ├── CandidateTest.php
│   ├── CompanyTest.php
│   ├── ExampleTest.php
│   ├── FiturTestCase.php
│   ├── InvitationTest.php
│   ├── RbacTest.php
│   └── ShortlistTest.php
├── Unit/
│   └── ExampleTest.php
└── TestCase.php

```

