<?php

namespace App\Rules;

use App\Models\Kpi;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TotalBobotRule implements ValidationRule
{
    protected int $sekolahId;
    protected ?int $excludeKpiId;

    /**
     * Create a new rule instance.
     *
     * @param int $sekolahId
     * @param int|null $excludeKpiId KPI ID to exclude from calculation (for updates)
     */
    public function __construct(int $sekolahId, ?int $excludeKpiId = null)
    {
        $this->sekolahId = $sekolahId;
        $this->excludeKpiId = $excludeKpiId;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Get current total bobot for the sekolah
        $query = Kpi::where('sekolah_id', $this->sekolahId);

        // Exclude current KPI if updating
        if ($this->excludeKpiId) {
            $query->where('id', '!=', $this->excludeKpiId);
        }

        $currentTotal = $query->sum('bobot');

        // Calculate new total
        $newTotal = $currentTotal + (float)$value;

        // Check if total exceeds 100
        if ($newTotal > 100) {
            $remaining = 100 - $currentTotal;
            $fail("Total bobot KPI tidak boleh melebihi 100%. Sisa bobot yang tersedia: {$remaining}%.");
        }
    }
}
