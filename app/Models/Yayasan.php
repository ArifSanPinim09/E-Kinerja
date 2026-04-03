<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Yayasan extends Model
{
    protected $table = 'yayasan';

    protected $fillable = [
        'nama',
    ];

    public function sekolah(): HasMany
    {
        return $this->hasMany(Sekolah::class);
    }
}
