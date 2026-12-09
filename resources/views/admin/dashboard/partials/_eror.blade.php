{{-- Tampilan saat satu bagian gagal dimuat. Berbeda dari "data kosong". --}}
<div class="col-12">
    <div class="alert alert-warning d-flex justify-content-between align-items-center mb-3" role="alert">
        <span><i class="bi bi-exclamation-triangle me-2"></i>Data gagal dimuat.</span>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-primary">Coba Lagi</a>
    </div>
</div>
