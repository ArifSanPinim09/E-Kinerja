<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PeriodePenilaian extends Model
{
    protected $table = 'periode_penilaian';

    protected $fillable = [
        'sekolah_id',
        'nama_periode',
        'tanggal_mulai',
        'tanggal_selesai',
        'tahun_ajaran',
        'status',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class);
    }

    public function peerAssignments(): HasMany
    {
        return $this->hasMany(PeerAssignment::class, 'periode_id');
    }

    public function penilaian(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'periode_id');
    }

    public function hasilPenilaian(): HasMany
    {
        return $this->hasMany(HasilPenilaian::class, 'periode_id');
    }

    public function scopeAktif($query)
    {
        return $query->where('status', 'aktif');
    }
}
