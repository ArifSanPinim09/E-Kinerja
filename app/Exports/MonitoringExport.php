<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithMapping;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MonitoringExport implements FromCollection, WithHeadings, WithStyles, WithTitle, WithColumnWidths, WithMapping
{
    protected $monitoringData;
    protected $periode;

    public function __construct($monitoringData, $periode)
    {
        $this->monitoringData = $monitoringData;
        $this->periode = $periode;
    }

    public function collection()
    {
        return collect($this->monitoringData);
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Guru',
            'NIP',
            'Penilaian Diri',
            'Penilaian Atasan',
            'Peer Review Selesai',
            'Peer Review Total',
            'Progress Peer Review',
            'Status Keseluruhan',
        ];
    }

    public function map($data): array
    {
        static $no = 0;
        $no++;

        $statusDiri = $data['penilaian_diri_status'] ?? 'Belum';
        $statusAtasan = $data['penilaian_atasan_status'] ?? 'Belum';
        $peerCompleted = $data['peer_review_completed'] ?? 0;
        $peerTotal = $data['peer_review_total'] ?? 0;
        $peerProgress = $peerTotal > 0 ? round(($peerCompleted / $peerTotal) * 100, 2) . '%' : '0%';

        $statusKeseluruhan = 'Belum Lengkap';
        if ($statusDiri === 'submitted' && $statusAtasan === 'submitted' && $peerCompleted === $peerTotal && $peerTotal > 0) {
            $statusKeseluruhan = 'Lengkap';
        }

        return [
            $no,
            $data['guru_name'],
            $data['guru_nip'],
            $statusDiri === 'submitted' ? 'Sudah' : 'Belum',
            $statusAtasan === 'submitted' ? 'Sudah' : 'Belum',
            $peerCompleted,
            $peerTotal,
            $peerProgress,
            $statusKeseluruhan,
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
            'D' => 15,
            'E' => 15,
            'F' => 18,
            'G' => 18,
            'H' => 18,
            'I' => 18,
        ];
    }

    public function title(): string
    {
        return 'Monitoring Penilaian';
    }
}
