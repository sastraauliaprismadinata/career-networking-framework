<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExperienceCategory extends Model
{
    protected $table = 'experience_categories';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    public function portfolios(): HasMany
    {
        // Change 'experience_category_id' to the FK name in your ERD
        return $this->hasMany(Portfolio::class, 'experience_category_id');
    }
}
