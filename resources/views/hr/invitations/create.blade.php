<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kirim Undangan Wawancara</title>
</head>
<body>

    <p><a href="{{ route('hr.candidates.show', $student->id) }}">&larr; Kembali ke profil</a></p>

    <h1>Undang Wawancara: {{ $student->name }}</h1>

    @if (session('error')) <p style="color:red">{{ session('error') }}</p> @endif
    @foreach ($errors->all() as $e) <p style="color:red">{{ $e }}</p> @endforeach

    <form method="POST" action="{{ route('hr.invitations.store') }}">
        @csrf
        <input type="hidden" name="student_id" value="{{ $student->id }}">
        <input type="hidden" name="candidate_shortlist_id" value="{{ $candidateShortlistId }}">

        <p>
            <label>Posisi Magang *</label><br>
            <input type="text" name="posisi_magang" maxlength="100" value="{{ old('posisi_magang') }}">
        </p>

        <p>
            <label>Jadwal Wawancara *</label><br>
            <input type="datetime-local" name="jadwal_wawancara" value="{{ old('jadwal_wawancara') }}">
        </p>

        <p>
            <label>Metode *</label><br>
            <select name="metode_wawancara">
                <option value="">-- Pilih metode --</option>
                @foreach (['Online', 'Offline'] as $m)
                    <option value="{{ $m }}" {{ old('metode_wawancara') === $m ? 'selected' : '' }}>{{ $m }}</option>
                @endforeach
            </select>
        </p>

        <p>
            <label>Link Meeting (online) atau Lokasi (offline) *</label><br>
            <input type="text" name="lokasi_atau_link" maxlength="500" size="50" value="{{ old('lokasi_atau_link') }}">
        </p>

        <p>
            <label>Batas Respons *</label><br>
            <input type="datetime-local" name="batas_respons" value="{{ old('batas_respons') }}">
        </p>

        <p>
            <label>Pesan HR</label><br>
            <textarea name="pesan_hr" rows="4" cols="50">{{ old('pesan_hr') }}</textarea>
        </p>

        <button type="submit">Kirim Undangan</button>
        <a href="{{ route('hr.candidates.show', $student->id) }}">Batal</a>
    </form>

</body>
</html>