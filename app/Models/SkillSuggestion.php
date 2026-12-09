<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'student_id',
    'nama_skill',
    'kategori_teknis',
    'alasan',
    'status',
    'reviewed_by',
    'reviewed_at',
    'catatan_admin',
])]
class SkillSuggestion extends Model
{
    /** Nilai default dari migration (satu-satunya status yang sudah terverifikasi). */
    public const STATUS_PENDING = 'Pending';

    /**
     * Mahasiswa pengaju. FK student_id menunjuk ke tabel student_profiles.
     * Membutuhkan model StudentProfile.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(StudentProfile::class, 'student_id');
    }

    /**
     * Admin yang meninjau. FK reviewed_by menunjuk ke tabel users.
     */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    /** Pengajuan yang masih menunggu: SkillSuggestion::pending()->get() */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /** Filter status bebas: SkillSuggestion::withStatus('Approved')->count() */
    public function scopeWithStatus(Builder $query, string $status): Builder
    {
        return $query->where('status', $status);
    }

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }
}
