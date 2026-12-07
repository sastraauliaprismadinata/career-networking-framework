<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tes Layout - UNAIR Talent IT</title>

    {{-- AdminLTE 4 + Bootstrap Icons (hapus kalau sudah di-load lewat Vite/layout kamu) --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc3/dist/css/adminlte.min.css">

    {{-- app.css dimuat SETELAH AdminLTE supaya warna sage menimpa warna bawaan --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="layout-fixed sidebar-expand-lg">
<div class="app-wrapper">

    {{-- ===== Navbar ===== --}}
    <nav class="app-header navbar navbar-expand">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="bi bi-list"></i>
                    </a>
                </li>
                <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Beranda</a></li>
                <li class="nav-item d-none d-md-block"><a href="#" class="nav-link">Bantuan</a></li>
            </ul>
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="#"><i class="bi bi-bell"></i></a></li>
                <li class="nav-item"><span class="navbar-text ms-2">Halo, Admin</span></li>
            </ul>
        </div>
    </nav>

    {{-- ===== Sidebar ===== --}}
    <aside class="app-sidebar shadow">
        <div class="sidebar-brand">
            <a href="#" class="brand-link">
                <span class="brand-text">UNAIR Talent IT</span>
            </a>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">
                    <li class="nav-item">
                        <a href="#" class="nav-link active">
                            <i class="nav-icon bi bi-speedometer2"></i><p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-people"></i><p>Talenta</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-briefcase"></i><p>Lowongan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="#" class="nav-link">
                            <i class="nav-icon bi bi-gear"></i><p>Pengaturan</p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    {{-- ===== Konten ===== --}}
    <main class="app-main">
        <div class="app-content-header">
            <div class="container-fluid">
                <h3 class="mb-0">Tes Layout</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">
                <div class="row g-3">

                    {{-- Tombol --}}
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header"><h3 class="card-title">Tombol</h3></div>
                            <div class="card-body d-flex flex-wrap gap-2">
                                <button class="btn btn-primary">Simpan</button>
                                <button class="btn btn-secondary">Batal</button>
                                <button class="btn btn-outline-primary">Lihat detail</button>
                                <button class="btn btn-primary" disabled>Nonaktif</button>
                            </div>
                        </div>
                    </div>

                    {{-- Form --}}
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-header"><h3 class="card-title">Form</h3></div>
                            <div class="card-body">
                                <div class="mb-3">
                                    <label class="form-label" for="nama">Nama</label>
                                    <input id="nama" type="text" class="form-control" placeholder="Klik untuk tes fokus">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="prodi">Program studi</label>
                                    <select id="prodi" class="form-select">
                                        <option>Sistem Informasi</option>
                                        <option>Teknik Informatika</option>
                                    </select>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="setuju" checked>
                                    <label class="form-check-label" for="setuju">Saya setuju</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Tabel + pagination --}}
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header"><h3 class="card-title">Daftar talenta</h3></div>
                            <div class="card-body table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr><th>Nama</th><th>Prodi</th><th>Status</th><th></th></tr>
                                    </thead>
                                    <tbody>
                                        <tr><td>Rina Putri</td><td>Sistem Informasi</td><td>Aktif</td><td><a href="#">Detail</a></td></tr>
                                        <tr><td>Bagus Pratama</td><td>Teknik Informatika</td><td>Aktif</td><td><a href="#">Detail</a></td></tr>
                                        <tr><td>Dewi Lestari</td><td>Sistem Informasi</td><td>Menunggu</td><td><a href="#">Detail</a></td></tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="card-footer">
                                <ul class="pagination pagination-sm mb-0 justify-content-end">
                                    <li class="page-item"><a class="page-link" href="#">&laquo;</a></li>
                                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item"><a class="page-link" href="#">&raquo;</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    {{-- Contoh header card halaman guest --}}
                    <div class="col-md-6 col-lg-4">
                        <div class="card">
                            <div class="card-header guest-card-header">Masuk</div>
                            <div class="card-body">
                                <p class="mb-0">Pratinjau header card untuk halaman login dan register.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <footer class="app-footer">
        <strong>UNAIR Talent IT</strong>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc3/dist/js/adminlte.min.js"></script>
</body>
</html>
