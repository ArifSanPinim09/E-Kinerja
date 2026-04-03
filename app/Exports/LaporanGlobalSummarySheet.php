<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Collection;

class LaporanGlobalSummarySheet implements FromCollection, WithHeadings, WithStyles, WithTitle, WithColumnWidths
{
    protected $hasilPerSekolah;
    protected $statistics;

    public function __construct($hasilPerSekolah, $statistics)
    {
        $this->hasilPerSekolah = $hasilPerSekolah;
        $this->statistics = $statistics;
    }

    public function collection()
    {
        $data = new Collection();

        foreach ($this->hasilPerSekolah as $index => $sekolah) {
            $data->push([
                'no' => $index + 1,
                'sekolah' => $sekolah['sekolah_nama'],
                'total_guru' => $sekolah['total_guru'],
                'rata_rata' => number_format($sekolah['average_nilai'], 2),
                'sangat_baik' => $sekolah['sangat_baik'],
                'baik' => $sekolah['baik'],
                'cukup' => $sekolah['cukup'],
                'kurang' => $sekolah['perlu_pembinaan'],
            ]);
        }

        return $data;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Sekolah',
            'Total Guru',
            'Rata-rata Nilai',
            'Sangat Baik (≥90)',
            'Baik (75-89)',
            'Cukup (60-74)',
            'Kurang (<60)',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '1e40af']
                ],
                'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true]
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 35,
            'C' => 12,
            'D' => 15,
            'E' => 15,
            'F' => 15,
            'G' => 15,
            'H' => 15,
        ];
    }

    public function title(): string
    {
        return 'Ringkasan per Sekolah';
    }
}
