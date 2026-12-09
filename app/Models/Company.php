<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    protected $table = 'companies';

    public const STATUS_OPTIONS = ['Active', 'Inactive'];

    protected $fillable = [
        'nama_perusahaan',
        'lokasi_kota',
        'deskripsi',
        'industri',
        'website',
        'alamat',
        'logo',
        'status_perusahaan',
    ];

    // Satu perusahaan bisa terhubung dengan banyak akun HR
    public function hrProfiles(): HasMany
    {
        return $this->hasMany(HrProfile::class, 'company_id');
    }
}