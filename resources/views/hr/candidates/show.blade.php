<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Kandidat</title>
</head>
<body>

    <p><a href="{{ route('hr.candidates.index') }}">&larr; Kembali ke pencarian</a></p>

    <h1>{{ $candidate->name }}</h1>
    <p>Angkatan: {{ $candidate->angkatan }}</p>
    <p>Open to Opportunities: {{ $candidate->is_available ? 'Ya' : 'Tidak' }}</p>
    <p>Bio: {{ $candidate->bio ?? '-' }}</p>

    @if (session('success')) <p style="color:green">{{ session('success') }}</p> @endif
@if (session('error')) <p style="color:red">{{ session('error') }}</p> @endif

    <h3>Tambah ke Shortlist</h3>
    @forelse ($lists as $l)
        <form method="POST" action="{{ route('hr.shortlists.candidates.add', $l->id) }}" style="display:inline">
            @csrf
            <input type="hidden" name="student_id" value="{{ $candidate->id }}">
            <button type="submit">+ {{ $l->nama_shortlist }}</button>
        </form>
    @empty
        <p>Belum ada daftar. <a href="{{ route('hr.shortlists.index') }}">Buat daftar dulu</a>.</p>
    @endforelse

    <p><a href="{{ route('hr.invitations.create', ['student_id' => $candidate->id]) }}">Undang Wawancara</a></p>

    <h2>Portofolio</h2>

    @forelse ($portfolios as $p)
        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <h3>{{ $p->judul }} ({{ $p->tahun ?? '-' }})</h3>
            <p>Kategori: {{ $p->nama_kategori }}</p>
            <p>{{ $p->deskripsi ?? '-' }}</p>

            @php
                $skills = $skillsByPortfolio->get($p->id);
                $attachments = $attachmentsByPortfolio->get($p->id);
            @endphp

            <p>Skill: {{ $skills ? $skills->pluck('nama_skill')->implode(', ') : '-' }}</p>

            <p>Lampiran:</p>
            @if ($attachments && $attachments->count())
                <ul>
                    @foreach ($attachments as $a)
                        <li>
                            @if ($a->path_file)
                                <a href="{{ asset('storage/' . $a->path_file) }}" target="_blank" rel="noopener">
                                    {{ $a->nama_file ?? 'File' }}
                                </a>
                            @elseif ($a->url)
                                <a href="{{ $a->url }}" target="_blank" rel="noopener">{{ $a->url }}</a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @else
                <p>-</p>
            @endif
        </div>
    @empty
        <p>Belum ada portofolio.</p>
    @endforelse

</body>
</html>