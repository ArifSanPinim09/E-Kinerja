<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilPenilaian extends Model
{
    protected $table = 'hasil_penilaian';

    protected $fillable = [
        'periode_id',
        'guru_id',
        'nilai_diri',
        'nilai_atasan',
        'nilai_sejawat',
        'status',
    ];

    protected $casts = [
        'nilai_diri' => 'decimal:2',
        'nilai_atasan' => 'decimal:2',
        'nilai_sejawat' => 'decimal:2',
        'nilai_akhir' => 'decimal:2',
    ];

    // nilai_akhir is computed column, no setter needed

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodePenilaian::class, 'periode_id');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }
}
