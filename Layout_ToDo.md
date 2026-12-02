# UNAIR Talent IT: Daftar yang Harus Disesuaikan pada Layout

Semua placeholder di kode ditandai `TODO` atau `SEMENTARA`. Cari dengan Ctrl+Shift+F di VS Code.

## 1. Role (tunggu Authentication & RBAC dari Person 3)

Tanya Person 3:
- Role disimpan di mana? (kolom `role_id` di `users`, relasi ke tabel `roles`, atau session)
- Nilainya apa? (teks seperti `admin`, `hr`, `student`, atau angka ID)

- [ ] `layouts/partials/navbar.blade.php`: ganti baris `$role = 'admin';`
- [ ] `layouts/partials/sidebar.blade.php`: ganti baris `$role = 'admin';`

## 2. Nilai role harus sama di semua tempat

Hanya perlu diubah jika nilai role dari Person 3 berbeda dari `admin`, `hr`, `student`.

- [ ] `navbar.blade.php`: kunci array `$roleLabels`
- [ ] `sidebar.blade.php`: kunci array `$dashboardUrl`
- [ ] `sidebar.blade.php`: tiga kondisi `@if ($role === 'admin')`, `@elseif ($role === 'hr')`, `@elseif ($role === 'student')`

Jika nilainya angka, tulis misalnya `$role === 1`. Periksa juga huruf besar dan kecilnya.

## 3. Data user dan route di navbar

- [ ] Kolom nama user: `Auth::user()->name` (ganti jika kolomnya `nama` atau lainnya)
- [ ] Hapus fallback `?? 'Pengguna'` setelah login berjalan
- [ ] Route logout: `route('logout')` (cocokkan dengan nama route Person 3, harus POST)
- [ ] URL profil: `/profil` (ganti dengan URL profil yang sebenarnya)

## 4. URL menu sidebar

Setiap menu punya dua tempat yang harus diubah bersama: `href="..."` dan pola `request()->is('...*')`. Jika keduanya berbeda, menu tidak terlihat aktif.

**Admin**
- [ ] `admin/dashboard`
- [ ] `admin/master-keahlian`
- [ ] `admin/kategori-pengalaman`
- [ ] `admin/master-perusahaan`
- [ ] `admin/akun-user`

**HR**
- [ ] `hr/dashboard`
- [ ] `hr/profil-perusahaan`
- [ ] `hr/referensi-keahlian`
- [ ] `hr/kandidat`
- [ ] `hr/undangan`

**Mahasiswa**
- [ ] `mahasiswa/dashboard`
- [ ] `mahasiswa/portofolio`
- [ ] `mahasiswa/referensi-keahlian`
- [ ] `mahasiswa/undangan`
- [ ] `mahasiswa/hasil-seleksi`

Jangan lupa tiga URL dashboard di array `$dashboardUrl` (sidebar). Sepakati nama route dashboard dengan Person 4.

## 5. Ketergantungan pada pekerjaan orang lain

Tidak ada file layout yang terblokir total. Semua bisa dipasang dan dites sekarang dengan role sementara dan halaman tes. Yang menunggu hanya bagian yang diisi dengan data asli.

### `navbar.blade.php`

| Yang ditunggu | Dari siapa | Dipakai untuk |
|---|---|---|
| Model `User` dan migration `users` | Person 3 | `Auth::user()->name`, cek nama kolomnya |
| Tabel dan relasi role (migration `roles`, relasi di model `User`) | Person 3 | mengisi `$role` |
| Login yang berfungsi | Person 3 | `Auth::user()` baru terisi setelah login |
| Route `logout` (POST) di `routes/web.php` | Person 3 | tombol Logout |
| Route halaman profil | belum jelas | link Profil |

### `sidebar.blade.php`

| Yang ditunggu | Dari siapa | Dipakai untuk |
|---|---|---|
| Tabel dan relasi role | Person 3 | mengisi `$role` |
| Route dashboard tiga role | Person 4 | link Dashboard dan logo |
| Route Master Keahlian dan Kategori Pengalaman | Caca | menu Admin |
| Route Master Perusahaan dan Profil Perusahaan | Naura | menu Admin dan HR |
| Route Manajemen Akun User | Person 3 (T1) | menu Admin |
| Route Cari Kandidat dan Undangan Wawancara | Person 4 (T3) | menu HR |
| Route Portofolio | Caca (T2) | menu Mahasiswa |
| Route Undangan Masuk | Naura (T4) | menu Mahasiswa |
| Route Hasil Seleksi | Person 4 (T5) | menu Mahasiswa |
| Route Referensi Keahlian (HR dan Mahasiswa) | belum ada PIC | menu Referensi |

### `app.blade.php`, `guest.blade.php`, `footer.blade.php`

Tidak menunggu siapa pun. Hanya butuh `public/css/unair.css` dan koneksi internet untuk CDN.

### Yang menunggu layout

- Halaman login dan register (Person 3) menunggu `guest.blade.php`.
- Semua halaman setelah login menunggu `app.blade.php`.

### Perlu ditanyakan ke kelompok

Halaman Profil dan Referensi Keahlian (HR dan Mahasiswa) tidak punya PIC di pembagian tugas. Tentukan siapa yang mengerjakan, atau sepakati apakah menu itu dipertahankan. Kalau tidak, linknya mengarah ke halaman yang tidak ada.

- [ ] Tanyakan PIC halaman Profil
- [ ] Tanyakan PIC halaman Referensi Keahlian (HR dan Mahasiswa)

## 6. Hal di luar file layout

- [ ] Semua route dilindungi middleware RBAC (Person 3). Menyembunyikan menu saja tidak aman.
- [ ] Halaman login dan register memakai `@extends('layouts.guest')`
- [ ] Halaman setelah login memakai `@extends('layouts.app')` dengan `@section('title', '...')` dan `@section('content')`

## 7. Setelah semua jadi

- [ ] Hapus komentar `SEMENTARA` dan `TODO`
- [ ] Tes tiga role dengan akun seeder: menu, nama, dan badge role benar
- [ ] Tes toggle sidebar, buka/tutup grup, mode mini, dan tampilan di layar kecil
- [ ] Tes scroll: sidebar ikut bergerak bersama halaman
- [ ] Opsional: tulis `$role` sekali saja di satu tempat (misalnya `app.blade.php`) agar tidak ada dua salinan, setelah cara baca role pasti
