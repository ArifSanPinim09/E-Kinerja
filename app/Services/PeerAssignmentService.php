<?php

namespace App\Services;

use App\Repositories\Contracts\PeerAssignmentRepositoryInterface;
use App\Repositories\Contracts\UserRepositoryInterface;
use Illuminate\Support\Facades\DB;

class PeerAssignmentService
{
    public function __construct(
        private PeerAssignmentRepositoryInterface $peerAssignmentRepository,
        private UserRepositoryInterface $userRepository
    ) {
    }

    public function assignPeers(int $periodeId, int $guruId, array $peerIds): void
    {
        DB::beginTransaction();
        try {
            // Validate that guru is not in peer list (prevent self-review)
            if (in_array($guruId, $peerIds)) {
                throw new \Exception('Guru tidak dapat menilai diri sendiri sebagai peer reviewer');
            }

            // Delete existing assignments for this guru in this periode
            $this->peerAssignmentRepository->deleteByPeriodeAndGuru($periodeId, $guruId);

            // Create new assignments
            foreach ($peerIds as $peerId) {
                $this->peerAssignmentRepository->create([
                    'periode_id' => $periodeId,
                    'guru_id' => $guruId,
                    'peer_id' => $peerId,
                ]);
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function autoAssignPeers(int $periodeId, int $sekolahId): void
    {
        DB::beginTransaction();
        try {
            // Get all guru in the sekolah
            $allGuru = $this->userRepository->getGuruBySekolah($sekolahId, 1000)->items();

            if (count($allGuru) < 6) {
                throw new \Exception('Minimal harus ada 6 guru untuk melakukan auto-assign peer reviewer');
            }

            // Delete all existing assignments for this periode
            $this->peerAssignmentRepository->deleteByPeriode($periodeId);

            // For each guru, randomly assign 5 peers (excluding self)
            foreach ($allGuru as $guru) {
                // Get other guru (exclude self)
                $otherGuru = collect($allGuru)->filter(function($g) use ($guru) {
                    return $g->id !== $guru->id;
                });

                // Randomly select 5 peers
                $selectedPeers = $otherGuru->random(min(5, $otherGuru->count()));

                // Create assignments
                foreach ($selectedPeers as $peer) {
                    $this->peerAssignmentRepository->create([
                        'periode_id' => $periodeId,
                        'guru_id' => $guru->id,
                        'peer_id' => $peer->id,
                    ]);
                }
            }

            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function validateMinimumPeers($periode): bool
    {
        // Get all guru in the sekolah
        $sekolahId = $periode->sekolah_id;
        $allGuru = $this->userRepository->getGuruBySekolah($sekolahId, 1000)->items();

        // Check each guru has at least 5 peer reviewers
        foreach ($allGuru as $guru) {
            $peerCount = $this->peerAssignmentRepository->countPeersByGuruAndPeriode($guru->id, $periode->id);

            if ($peerCount < 5) {
                return false;
            }
        }

        return true;
    }

    public function getPeerAssignmentMatrix(int $periodeId, int $sekolahId)
    {
        return $this->peerAssignmentRepository->getAssignmentMatrix($periodeId, $sekolahId);
    }

    public function getPeersByGuru(int $guruId, int $periodeId)
    {
        return $this->peerAssignmentRepository->findPeersByGuruAndPeriode($guruId, $periodeId);
    }

    public function getAssignedGuruForPeer(int $peerId, int $periodeId)
    {
        return $this->peerAssignmentRepository->findGuruByPeerAndPeriode($peerId, $periodeId);
    }
}
