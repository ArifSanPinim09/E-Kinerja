<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class LaporanSekolahExport implements FromCollection, WithHeadings, WithStyles, WithTitle, WithColumnWidths, WithMapping
{
    protected $hasilPenilaian;
    protected $periode;
    protected $sekolah;

    public function __construct($hasilPenilaian, $periode, $sekolah)
    {
        $this->hasilPenilaian = $hasilPenilaian;
        $this->periode = $periode;
        $this->sekolah = $sekolah;
    }

    public function collection()
    {
        return $this->hasilPenilaian;
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Guru',
            'NIP',
            'Mata Pelajaran',
            'Nilai Diri',
            'Nilai Atasan',
            'Nilai Sejawat',
            'Nilai Akhir',
            'Kategori',
            'Status'
        ];
    }

    public function map($hasil): array
    {
        static $no = 0;
        $no++;

        $kategori = '';
        if ($hasil->nilai_akhir >= 90) {
            $kategori = 'Sangat Baik';
        } elseif ($hasil->nilai_akhir >= 75) {
            $kategori = 'Baik';
        } elseif ($hasil->nilai_akhir >= 60) {
            $kategori = 'Cukup';
        } else {
            $kategori = 'Kurang';
        }

        return [
            $no,
            $hasil->guru->name,
            $hasil->guru->nip,
            $hasil->guru->mata_pelajaran ?? '-',
            number_format($hasil->nilai_diri, 2),
            number_format($hasil->nilai_atasan, 2),
            number_format($hasil->nilai_sejawat, 2),
            number_format($hasil->nilai_akhir, 2),
            $kategori,
            $hasil->status === 'approved' ? 'Disetujui' : 'Pending'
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
            'B' => 30,
            'C' => 20,
            'D' => 20,
            'E' => 12,
            'F' => 12,
            'G' => 12,
            'H' => 12,
            'I' => 15,
            'J' => 12,
        ];
    }

    public function title(): string
    {
        return 'Laporan Kinerja Guru';
    }
}
