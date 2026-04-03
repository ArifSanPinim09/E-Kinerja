<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class LaporanGlobalExport implements WithMultipleSheets
{
    protected $hasilPerSekolah;
    protected $topPerformers;
    protected $needsImprovement;
    protected $statistics;

    public function __construct($hasilPerSekolah, $topPerformers, $needsImprovement, $statistics)
    {
        $this->hasilPerSekolah = $hasilPerSekolah;
        $this->topPerformers = $topPerformers;
        $this->needsImprovement = $needsImprovement;
        $this->statistics = $statistics;
    }

    public function sheets(): array
    {
        return [
            new LaporanGlobalSummarySheet($this->hasilPerSekolah, $this->statistics),
            new LaporanGlobalTopPerformersSheet($this->topPerformers),
            new LaporanGlobalNeedsImprovementSheet($this->needsImprovement),
        ];
    }
}
