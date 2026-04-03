<?php

namespace App\Services;

use App\Models\Kpi;
use App\Models\User;
use App\Models\PeerAssignment;
use App\Repositories\Contracts\KpiRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\PeerAssignmentRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class BulkImportService
{
    public function __construct(
        private KpiRepositoryInterface $kpiRepository,
        private UserRepositoryInterface $userRepository,
        private PeerAssignmentRepositoryInterface $peerAssignmentRepository
    ) {
    }

    /**
     * Bulk import KPI from Excel
     *
     * @param string $filePath
     * @param int $sekolahId
     * @return array ['success' => int, 'errors' => array]
     */
    public function importKpi(string $filePath, int $sekolahId): array
    {
        $data = Excel::toArray([], $filePath)[0];
        $headers = array_shift($data); // Remove header row

        $successCount = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($data as $index => $row) {
                $rowNumber = $index + 2; // +2 because of header and 0-index

                // Validate row data
                $validator = Validator::make([
                    'nama_kpi' => $row[0] ?? null,
                    'deskripsi' => $row[1] ?? null,
                    'bobot' => $row[2] ?? null,
                ], [
                    'nama_kpi' => 'required|string|max:255',
                    'deskripsi' => 'required|string|max:1000',
                    'bobot' => 'required|numeric|min:1|max:100',
                ]);

                if ($validator->fails()) {
                    $errors[] = [
                        'row' => $rowNumber,
                        'errors' => $validator->errors()->all(),
                    ];
                    continue;
                }

                // Create KPI
                $this->kpiRepository->create([
                    'sekolah_id' => $sekolahId,
                    'nama_kpi' => $row[0],
                    'deskripsi' => $row[1],
                    'bobot' => $row[2],
                ]);

                $successCount++;
            }

            // Validate total bobot
            $totalBobot = $this->kpiRepository->calculateTotalBobot($sekolahId);
            if ($totalBobot > 100) {
                DB::rollBack();
                return [
                    'success' => 0,
                    'errors' => [['row' => 'Total', 'errors' => ["Total bobot melebihi 100% (saat ini: {$totalBobot}%)"]]],
                ];
            }

            DB::commit();
            return [
                'success' => $successCount,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => 0,
                'errors' => [['row' => 'System', 'errors' => [$e->getMessage()]]],
            ];
        }
    }

    /**
     * Bulk import Guru from Excel
     *
     * @param string $filePath
     * @param int $sekolahId
     * @return array ['success' => int, 'errors' => array]
     */
    public function importGuru(string $filePath, int $sekolahId): array
    {
        $data = Excel::toArray([], $filePath)[0];
        $headers = array_shift($data); // Remove header row

        $successCount = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($data as $index => $row) {
                $rowNumber = $index + 2;

                // Validate row data
                $validator = Validator::make([
                    'name' => $row[0] ?? null,
                    'email' => $row[1] ?? null,
                    'nip' => $row[2] ?? null,
                    'mata_pelajaran' => $row[3] ?? null,
                    'password' => $row[4] ?? null,
                ], [
                    'name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users,email',
                    'nip' => 'required|string|size:14|unique:users,nip',
                    'mata_pelajaran' => 'nullable|string|max:100',
                    'password' => 'required|string|min:8',
                ]);

                if ($validator->fails()) {
                    $errors[] = [
                        'row' => $rowNumber,
                        'errors' => $validator->errors()->all(),
                    ];
                    continue;
                }

                // Create Guru
                $this->userRepository->create([
                    'sekolah_id' => $sekolahId,
                    'name' => $row[0],
                    'email' => $row[1],
                    'nip' => $row[2],
                    'mata_pelajaran' => $row[3] ?? null,
                    'password' => Hash::make($row[4]),
                    'role' => 'guru',
                ]);

                $successCount++;
            }

            DB::commit();
            return [
                'success' => $successCount,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => 0,
                'errors' => [['row' => 'System', 'errors' => [$e->getMessage()]]],
            ];
        }
    }

    /**
     * Bulk assign peers for all guru in a periode
     *
     * @param int $periodeId
     * @param int $sekolahId
     * @param int $peersPerGuru
     * @return array ['success' => int, 'errors' => array]
     */
    public function bulkAssignPeers(int $periodeId, int $sekolahId, int $peersPerGuru = 5): array
    {
        $guru = $this->userRepository->getGuruBySekolah($sekolahId);

        if ($guru->count() < $peersPerGuru + 1) {
            return [
                'success' => 0,
                'errors' => [['row' => 'System', 'errors' => ["Jumlah guru tidak mencukupi untuk assignment (minimal " . ($peersPerGuru + 1) . " guru)"]]],
            ];
        }

        $successCount = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            foreach ($guru as $g) {
                // Get random peers (exclude self)
                $peers = $guru->where('id', '!=', $g->id)
                    ->random(min($peersPerGuru, $guru->count() - 1));

                foreach ($peers as $peer) {
                    $this->peerAssignmentRepository->create([
                        'periode_id' => $periodeId,
                        'guru_id' => $g->id,
                        'peer_id' => $peer->id,
                    ]);
                }

                $successCount++;
            }

            DB::commit();
            return [
                'success' => $successCount,
                'errors' => $errors,
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            return [
                'success' => 0,
                'errors' => [['row' => 'System', 'errors' => [$e->getMessage()]]],
            ];
        }
    }

    /**
     * Generate Excel template for KPI import
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function generateKpiTemplate()
    {
        $headers = ['Nama KPI', 'Deskripsi', 'Bobot'];
        $sampleData = [
            ['Kedisiplinan', 'Kehadiran dan ketepatan waktu', 15],
            ['Penguasaan Materi', 'Kemampuan menguasai materi pembelajaran', 20],
            ['Metode Pengajaran', 'Kemampuan menggunakan metode yang efektif', 15],
        ];

        return Excel::download(new \App\Exports\TemplateExport($headers, $sampleData), 'template_kpi.xlsx');
    }

    /**
     * Generate Excel template for Guru import
     *
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function generateGuruTemplate()
    {
        $headers = ['Nama', 'Email', 'NIP', 'Mata Pelajaran', 'Password'];
        $sampleData = [
            ['Ahmad Fauzi', 'ahmad.fauzi@example.com', '19850101000001', 'Matematika', 'Password123'],
            ['Siti Nurhaliza', 'siti.nurhaliza@example.com', '19900202000002', 'Bahasa Indonesia', 'Password123'],
        ];

        return Excel::download(new \App\Exports\TemplateExport($headers, $sampleData), 'template_guru.xlsx');
    }
}
