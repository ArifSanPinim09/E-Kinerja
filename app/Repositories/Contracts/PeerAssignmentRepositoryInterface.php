<?php

namespace App\Repositories\Contracts;

interface PeerAssignmentRepositoryInterface
{
    public function all();
    public function find(int $id);
    public function create(array $data);
    public function delete(int $id);
    public function getAssignmentMatrix(int $periodeId);
    public function getAssignedPeers(int $periodeId, int $guruId);
    public function deleteByPeriode(int $periodeId);
    public function deleteByPeriodeAndGuru(int $periodeId, int $guruId);
    public function countPeersByGuruAndPeriode(int $guruId, int $periodeId): int;
    public function findPeersByGuruAndPeriode(int $guruId, int $periodeId);
    public function findGuruByPeerAndPeriode(int $peerId, int $periodeId);
}
