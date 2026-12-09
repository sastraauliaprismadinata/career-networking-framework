<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'nim',
    'angkatan',
    'program_studi',
    'nomor_hp',
    'bio',
    // Sesuaikan kolom lain sesuai struktur tabel `student_profiles`
])]
class StudentProfile extends Model
{
    /**
     * Akun user pemilik profil mahasiswa. FK user_id menunjuk ke tabel users.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Daftar usulan skill yang diajukan mahasiswa ini.
     */
    public function skillSuggestions(): HasMany
    {
        return $this->hasMany(SkillSuggestion::class, 'student_id');
    }

    protected function casts(): array
    {
        return [
            // Tambahkan cast jika ada kolom tanggal, boolean, atau array/json
        ];
    }
}
