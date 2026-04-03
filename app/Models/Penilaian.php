<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penilaian extends Model
{
    protected $table = 'penilaian';

    protected $fillable = [
        'periode_id',
        'guru_id',
        'penilai_id',
        'jenis_penilaian',
        'status',
        'catatan',
    ];

    public function periode(): BelongsTo
    {
        return $this->belongsTo(PeriodePenilaian::class, 'periode_id');
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function penilai(): BelongsTo
    {
        return $this->belongsTo(User::class, 'penilai_id');
    }

    public function detailPenilaian(): HasMany
    {
        return $this->hasMany(DetailPenilaian::class);
    }

    public function scopeDiri($query)
    {
        return $query->where('jenis_penilaian', 'diri');
    }

    public function scopeAtasan($query)
    {
        return $query->where('jenis_penilaian', 'atasan');
    }

    public function scopeSejawat($query)
    {
        return $query->where('jenis_penilaian', 'sejawat');
    }

    public function scopeSubmitted($query)
    {
        return $query->where('status', 'submitted');
    }
}
