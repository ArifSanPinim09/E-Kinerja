<?php

namespace App\Exceptions;

use Exception;

class PeriodeException extends Exception
{
    /**
     * Exception untuk multiple active periode
     */
    public static function multipleActivePeriode(string $existingPeriodeName): self
    {
        return new self(
            "Hanya boleh ada satu periode aktif. Periode '{$existingPeriodeName}' sedang aktif. Silakan nonaktifkan periode tersebut terlebih dahulu."
        );
    }

    /**
     * Exception untuk insufficient peer reviewers
     */
    public static function insufficientPeerReviewers(array $guruWithInsufficientPeers): self
    {
        $guruNames = implode(', ', array_column($guruWithInsufficientPeers, 'name'));
        $count = count($guruWithInsufficientPeers);

        return new self(
            "Periode tidak dapat diaktifkan. {$count} guru belum memiliki minimal 5 peer reviewer: {$guruNames}"
        );
    }

    /**
     * Exception untuk KPI bobot tidak 100%
     */
    public static function invalidKpiBobot(float $currentTotal): self
    {
        return new self(
            "Periode tidak dapat diaktifkan. Total bobot KPI harus 100%. Total saat ini: {$currentTotal}%"
        );
    }

    /**
     * Exception untuk periode dengan penilaian tidak dapat dihapus
     */
    public static function hasPenilaian(): self
    {
        return new self(
            "Periode tidak dapat dihapus karena sudah memiliki data penilaian."
        );
    }

    /**
     * Exception untuk tanggal tidak valid
     */
    public static function invalidDateRange(): self
    {
        return new self(
            "Tanggal selesai harus lebih besar dari tanggal mulai."
        );
    }
}
