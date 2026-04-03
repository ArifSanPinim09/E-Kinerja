<?php

namespace App\Exceptions;

use Exception;

class KpiException extends Exception
{
    /**
     * Exception untuk bobot KPI melebihi 100%
     */
    public static function bobotExceeds100(float $currentTotal, float $attemptedBobot): self
    {
        $total = $currentTotal + $attemptedBobot;
        return new self(
            "Total bobot KPI tidak boleh melebihi 100%. Total saat ini: {$currentTotal}%, bobot yang akan ditambahkan: {$attemptedBobot}%, total akan menjadi: {$total}%"
        );
    }

    /**
     * Exception untuk bobot KPI tidak sama dengan 100%
     */
    public static function bobotNotEquals100(float $currentTotal): self
    {
        return new self(
            "Total bobot KPI harus 100%. Total saat ini: {$currentTotal}%. Silakan sesuaikan bobot KPI."
        );
    }

    /**
     * Exception untuk KPI sedang digunakan dalam periode aktif
     */
    public static function usedInActivePeriode(): self
    {
        return new self(
            "KPI tidak dapat dihapus karena sedang digunakan dalam periode penilaian aktif."
        );
    }
}
