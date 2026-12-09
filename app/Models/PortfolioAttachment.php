<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PortfolioAttachment extends Model
{
    protected $fillable = [
        'portfolio_id',
        'tipe_lampiran',
        'nama_file',
        'path_file',
        'url',
    ];

    public function portfolio(): BelongsTo
    {
        return $this->belongsTo(Portfolio::class);
    }
}
