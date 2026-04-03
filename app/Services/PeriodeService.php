<?php

namespace App\Services;

use App\Repositories\Contracts\PeriodeRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PeriodeService
{
    public function __construct(
        private PeriodeRepositoryInterface $periodeRepository,
        private KpiService $kpiService,
        private PeerAssignmentService $peerAssignmentService
    ) {
    }

    public function getAllPeriode()
    {
        return $this->periodeRepository->all();
    }

    public function getPeriodeById(int $id)
    {
        return $this->periodeRepository->find($id);
    }

    public function findPeriode(int $id)
    {
        return $this->periodeRepository->find($id);
    }

    public function getPeriodeBySekolah(int $sekolahId)
    {
        return $this->periodeRepository->findBySekolah($sekolahId);
    }

    public function getActivePeriode(int $sekolahId)
    {
        return $this->periodeRepository->findActiveBySekolah($sekolahId);
    }

    public function getActivePeriodeBySekolah(int $sekolahId)
    {
        return $this->periodeRepository->findActiveBySekolah($sekolahId);
    }

    public function createPeriode(array $data)
    {
        return $this->periodeRepository->create($data);
    }

    public function updatePeriode(int $id, array $data)
    {
        return $this->periodeRepository->update($id, $data);
    }

    public function deletePeriode(int $id): bool
    {
        $periode = $this->periodeRepository->find($id);

        // Check if periode has existing penilaian data
        if ($periode->penilaian()->exists()) {
            throw new \Exception('Tidak dapat menghapus periode yang memiliki data penilaian terkait');
        }

        return $this->periodeRepository->delete($id);
    }

    public function activatePeriode(int $periodeId, int $sekolahId): bool
    {
        DB::beginTransaction();
        try {
            // Validate KPI bobot = 100%
            if (!$this->validateKpiBobot($sekolahId)) {
                throw new \Exception("Total bobot KPI harus 100% sebelum mengaktifkan periode. Saat ini: " . $this->kpiService->calculateTotalBobot($sekolahId) . "%");
            }

            // Validate minimum peer reviewers
            $periode = $this->periodeRepository->find($periodeId);
            if (!$this->validatePeerAssignment($periode)) {
                throw new \Exception("Semua guru harus memiliki minimal 5 peer reviewer sebelum mengaktifkan periode");
            }

            // Deactivate all other periode in the same sekolah
            $this->periodeRepository->deactivateAllBySekolah($sekolahId);

            // Activate the selected periode
            $this->periodeRepository->update($periodeId, ['status' => 'aktif']);

            // Send notifications to all guru and atasan in the sekolah
            $users = \App\Models\User::where('sekolah_id', $sekolahId)
                ->whereIn('role', ['guru', 'atasan'])
                ->get();

            foreach ($users as $user) {
                $user->notify(new \App\Notifications\PeriodeActivated($periode));
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function deactivatePeriode(int $periodeId): bool
    {
        return $this->periodeRepository->update($periodeId, ['status' => 'nonaktif']) !== null;
    }

    public function validateKpiBobot(int $sekolahId): bool
    {
        return $this->kpiService->isBobotComplete($sekolahId);
    }

    public function validatePeerAssignment($periode): bool
    {
        return $this->peerAssignmentService->validateMinimumPeers($periode);
    }
}
