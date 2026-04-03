<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanGlobalNeedsImprovementSheet implements FromCollection, WithHeadings, WithStyles, WithTitle, WithColumnWidths, WithMapping
{
    protected $needsImprovement;

    public function __construct($needsImprovement)
    {
        $this->needsImprovement = $needsImprovement;
    }

    public function collection()
    {
        return $this->needsImprovement;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Guru',
            'NIP',
            'Sekolah',
            'Mata Pelajaran',
            'Nilai Diri',
            'Nilai Atasan',
            'Nilai Sejawat',
            'Nilai Akhir',
            'Catatan',
        ];
    }

    public function map($hasil): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $hasil->guru->name,
            $hasil->guru->nip,
            $hasil->guru->sekolah->nama,
            $hasil->guru->mata_pelajaran ?? '-',
            number_format($hasil->nilai_diri, 2),
            number_format($hasil->nilai_atasan, 2),
            number_format($hasil->nilai_sejawat, 2),
            number_format($hasil->nilai_akhir, 2),
            'Memerlukan pembinaan khusus',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 12],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'ef4444']
                ],
                'font' => ['color' => ['rgb' => 'FFFFFF'], 'bold' => true]
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 30,
            'C' => 20,
            'D' => 30,
            'E' => 20,
            'F' => 12,
            'G' => 12,
            'H' => 12,
            'I' => 12,
            'J' => 30,
        ];
    }

    public function title(): string
    {
        return 'Perlu Pembinaan';
    }
}
