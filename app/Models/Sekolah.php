<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Sekolah extends Model
{
    protected $table = 'sekolah';

    protected $fillable = [
        'yayasan_id',
        'nama',
        'npsn',
        'alamat',
        'telepon',
    ];

    public function yayasan(): BelongsTo
    {
        return $this->belongsTo(Yayasan::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function kpi(): HasMany
    {
        return $this->hasMany(Kpi::class);
    }

    public function periodePenilaian(): HasMany
    {
        return $this->hasMany(PeriodePenilaian::class);
    }

    public function activePeriode(): HasOne
    {
        return $this->hasOne(PeriodePenilaian::class)
            ->where('status', 'aktif');
    }
}
