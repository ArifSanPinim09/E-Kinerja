<?php

namespace App\Rules;

use App\Models\PeriodePenilaian;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class UniquePeriodeAktifRule implements ValidationRule
{
    protected int $sekolahId;
    protected ?int $excludePeriodeId;

    /**
     * Create a new rule instance.
     *
     * @param int $sekolahId
     * @param int|null $excludePeriodeId Periode ID to exclude from check (for updates)
     */
    public function __construct(int $sekolahId, ?int $excludePeriodeId = null)
    {
        $this->sekolahId = $sekolahId;
        $this->excludePeriodeId = $excludePeriodeId;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Only validate if status is 'aktif'
        if ($value !== 'aktif') {
            return;
        }

        // Check if another active periode exists
        $query = PeriodePenilaian::where('sekolah_id', $this->sekolahId)
            ->where('status', 'aktif');

        // Exclude current periode if updating
        if ($this->excludePeriodeId) {
            $query->where('id', '!=', $this->excludePeriodeId);
        }

        $existingActivePeriode = $query->first();

        if ($existingActivePeriode) {
            $fail("Sudah ada periode aktif: {$existingActivePeriode->nama_periode}. Hanya satu periode yang dapat aktif pada satu waktu.");
        }
    }
}
