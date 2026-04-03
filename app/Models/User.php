<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'sekolah_id',
        'name',
        'email',
        'password',
        'role',
        'nip',
        'mata_pelajaran',
        'photo',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function sekolah(): BelongsTo
    {
        return $this->belongsTo(Sekolah::class);
    }

    public function penilaianAsGuru(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'guru_id');
    }

    public function penilaianAsPenilai(): HasMany
    {
        return $this->hasMany(Penilaian::class, 'penilai_id');
    }

    public function peerAssignmentsAsGuru(): HasMany
    {
        return $this->hasMany(PeerAssignment::class, 'guru_id');
    }

    public function peerAssignmentsAsPeer(): HasMany
    {
        return $this->hasMany(PeerAssignment::class, 'peer_id');
    }

    public function hasilPenilaian(): HasMany
    {
        return $this->hasMany(HasilPenilaian::class, 'guru_id');
    }

    // Scopes
    public function scopeGuru($query)
    {
        return $query->where('role', 'guru');
    }

    public function scopeAtasan($query)
    {
        return $query->where('role', 'atasan');
    }

    public function scopeBySekolah($query, $sekolahId)
    {
        return $query->where('sekolah_id', $sekolahId);
    }
}
