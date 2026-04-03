<?php

namespace App\Repositories\Eloquent;

use App\Models\PeerAssignment;
use App\Repositories\Contracts\PeerAssignmentRepositoryInterface;

class PeerAssignmentRepository implements PeerAssignmentRepositoryInterface
{
    public function __construct(private PeerAssignment $model)
    {
    }

    public function all()
    {
        return $this->model->with(['periode', 'guru', 'peer'])->get();
    }

    public function find(int $id)
    {
        return $this->model->with(['periode', 'guru', 'peer'])->findOrFail($id);
    }

    public function create(array $data)
    {
        return $this->model->create($data);
    }

    public function delete(int $id)
    {
        $assignment = $this->model->findOrFail($id);
        return $assignment->delete();
    }

    public function getAssignmentMatrix(int $periodeId, int $sekolahId = null)
    {
        return $this->model
            ->where('periode_id', $periodeId)
            ->with(['guru', 'peer'])
            ->get()
            ->groupBy('guru_id');
    }

    public function getAssignedPeers(int $periodeId, int $guruId)
    {
        return $this->model
            ->where('periode_id', $periodeId)
            ->where('guru_id', $guruId)
            ->with('peer')
            ->get();
    }

    public function deleteByPeriode(int $periodeId)
    {
        return $this->model
            ->where('periode_id', $periodeId)
            ->delete();
    }

    public function deleteByPeriodeAndGuru(int $periodeId, int $guruId)
    {
        return $this->model
            ->where('periode_id', $periodeId)
            ->where('guru_id', $guruId)
            ->delete();
    }

    public function countPeersByGuruAndPeriode(int $guruId, int $periodeId): int
    {
        return $this->model
            ->where('guru_id', $guruId)
            ->where('periode_id', $periodeId)
            ->count();
    }

    public function findPeersByGuruAndPeriode(int $guruId, int $periodeId)
    {
        return $this->model
            ->where('guru_id', $guruId)
            ->where('periode_id', $periodeId)
            ->with('peer')
            ->get();
    }

    public function findGuruByPeerAndPeriode(int $peerId, int $periodeId)
    {
        return $this->model
            ->where('peer_id', $peerId)
            ->where('periode_id', $periodeId)
            ->with('guru')
            ->get();
    }
}
