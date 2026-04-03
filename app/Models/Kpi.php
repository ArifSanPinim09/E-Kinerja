<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kpi extends Model
{
    protected $table = 'kpi';

    protected $fillable = [
        'sekolah_id',
        'nama_kpi',
        'deskripsi',
        'bobot',
    ];

    protected $casts = [
        'bobot' => 'decimal:2',
    ];

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class);
    }

    public function detailPenilaian(): HasMany
    {
        return $this->hasMany(DetailPenilaian::class);
    }
}
