{{-- Kartu statistik. Variabel: $label, $value, $icon, $href (opsional).
     Kartu hanya bisa diklik jika $href diisi (halaman tujuan sudah ada). --}}
@php $href = $href ?? null; @endphp

<div class="col-sm-6 col-lg-4 mb-3">
    @if ($href)
        <a href="{{ $href }}" class="text-decoration-none">
    @endif
    <div class="card h-100 mb-0 {{ $href ? 'border-secondary' : '' }}">
        <div class="card-body d-flex align-items-center">
            <i class="bi {{ $icon }} fs-1 me-3" style="color: var(--sage-500)"></i>
            <div>
                <div class="fs-3 fw-bold" style="color: var(--sage-900)">{{ number_format($value, 0, ',', '.') }}</div>
                <div class="text-muted">{{ $label }}</div>
            </div>
        </div>
    </div>
    @if ($href)
        </a>
    @endif
</div>
