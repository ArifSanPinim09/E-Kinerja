<?php

namespace App\Http\Controllers\Atasan;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\HasilPenilaianService;
use App\Services\PenilaianService;
use App\Repositories\Contracts\UserRepositoryInterface;
use App\Repositories\Contracts\PeriodeRepositoryInterface;
use App\Repositories\Contracts\HasilPenilaianRepositoryInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApprovalController extends Controller
{
    public function __construct(
        private HasilPenilaianService $hasilPenilaianService,
        private PenilaianService $penilaianService,
        private UserRepositoryInterface $userRepository,
        private PeriodeRepositoryInterface $periodeRepository,
        private HasilPenilaianRepositoryInterface $hasilPenilaianRepository
    ) {
    }

    public function index(Request $request)
    {
        $sekolahId = auth()->user()->sekolah_id;
        $activePeriode = $this->periodeRepository->findActiveBySekolah($sekolahId);

        if (!$activePeriode) {
            return redirect()
                ->route('atasan.dashboard')
                ->with('error', 'Tidak ada periode penilaian aktif');
        }

        // Get all guru in the sekolah
        $allGuru = $this->userRepository->getGuruBySekolah($sekolahId);

        $guruWithCompletedPenilaian = [];

        foreach ($allGuru as $guru) {
            // Check if all 3 types are submitted
            $penilaianDiri = $this->penilaianService->getPenilaianByGuruAndJenis(
                $activePeriode->id,
                $guru->id,
                'diri'
            );

            $penilaianAtasan = $this->penilaianService->getPenilaianByGuruAndJenis(
                $activePeriode->id,
                $guru->id,
                'atasan'
            );

            $penilaianSejawat = $this->penilaianService->getAllPenilaianByGuruAndJenis(
                $activePeriode->id,
                $guru->id,
                'sejawat'
            );

            // Validate all 3 types are submitted
            $isDiriSubmitted = $penilaianDiri && $penilaianDiri->status === 'submitted';
            $isAtasanSubmitted = $penilaianAtasan && $penilaianAtasan->status === 'submitted';
            $sejawatSubmittedCount = $penilaianSejawat->where('status', 'submitted')->count();

            if ($isDiriSubmitted && $isAtasanSubmitted && $sejawatSubmittedCount >= 5) {
                // Calculate nilai_akhir preview
                $nilaiData = $this->hasilPenilaianService->calculateNilaiAkhir(
                    $activePeriode->id,
                    $guru->id
                );

                if ($nilaiData) {
                    // Calculate nilai_akhir
                    $nilaiAkhir = ($nilaiData['nilai_diri'] * 0.20) +
                                  ($nilaiData['nilai_atasan'] * 0.50) +
                                  ($nilaiData['nilai_sejawat'] * 0.30);

                    // Get existing hasil_penilaian if any
                    $hasilPenilaian = $this->hasilPenilaianRepository->findByGuruAndPeriode(
                        $guru->id,
                        $activePeriode->id
                    );

                    $guruWithCompletedPenilaian[] = [
                        'guru' => $guru,
                        'nilai_diri' => $nilaiData['nilai_diri'],
                        'nilai_atasan' => $nilaiData['nilai_atasan'],
                        'nilai_sejawat' => $nilaiData['nilai_sejawat'],
                        'nilai_akhir' => round($nilaiAkhir, 2),
                        'status' => $hasilPenilaian ? $hasilPenilaian->status : 'pending',
                        'hasil_id' => $hasilPenilaian ? $hasilPenilaian->id : null,
                    ];
                }
            }
        }

        return view('atasan.approval.index', [
            'title' => 'Approval Penilaian',
            'guruList' => $guruWithCompletedPenilaian,
            'activePeriode' => $activePeriode,
        ]);
    }

    public function approve(Request $request, $guruId)
    {
        $sekolahId = auth()->user()->sekolah_id;
        $activePeriode = $this->periodeRepository->findActiveBySekolah($sekolahId);

        if (!$activePeriode) {
            return redirect()
                ->route('atasan.dashboard')
                ->with('error', 'Tidak ada periode penilaian aktif');
        }

        $guru = $this->userRepository->find($guruId);

        // Ensure guru belongs to same sekolah
        if ($guru->sekolah_id !== $sekolahId) {
            abort(403, 'Anda tidak memiliki akses untuk approve penilaian guru ini');
        }

        try {
            DB::beginTransaction();

            // Generate or update hasil_penilaian
            $hasil = $this->hasilPenilaianService->generateHasilPenilaian(
                $activePeriode->id,
                $guruId
            );

            // Approve hasil_penilaian
            $this->hasilPenilaianService->approveHasilPenilaian($hasil->id);

            // Log activity
            ActivityLog::log(
                action: 'penilaian_approved',
                description: "Penilaian untuk {$guru->name} berhasil di-approve oleh " . auth()->user()->name,
                modelType: get_class($hasil),
                modelId: $hasil->id,
                properties: [
                    'periode_id' => $activePeriode->id,
                    'guru_id' => $guruId,
                    'nilai_akhir' => $hasil->nilai_akhir,
                ]
            );

            DB::commit();

            // Send notification to guru
            $guru->notify(new \App\Notifications\PenilaianApproved($hasil));

            return redirect()
                ->route('atasan.approval.index')
                ->with('success', 'Penilaian berhasil di-approve');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    public function reject(Request $request, $guruId)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:1000',
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi',
            'rejection_reason.max' => 'Alasan penolakan maksimal 1000 karakter',
        ]);

        $sekolahId = auth()->user()->sekolah_id;
        $activePeriode = $this->periodeRepository->findActiveBySekolah($sekolahId);

        if (!$activePeriode) {
            return redirect()
                ->route('atasan.dashboard')
                ->with('error', 'Tidak ada periode penilaian aktif');
        }

        $guru = $this->userRepository->find($guruId);

        // Ensure guru belongs to same sekolah
        if ($guru->sekolah_id !== $sekolahId) {
            abort(403, 'Anda tidak memiliki akses untuk reject penilaian guru ini');
        }

        try {
            $hasil = $this->hasilPenilaianRepository->findByGuruAndPeriode(
                $guruId,
                $activePeriode->id
            );

            if ($hasil) {
                $this->hasilPenilaianRepository->update($hasil->id, [
                    'status' => 'pending',
                ]);

                // Log activity
                ActivityLog::log(
                    action: 'penilaian_rejected',
                    description: "Penilaian untuk {$guru->name} di-reject oleh " . auth()->user()->name,
                    modelType: get_class($hasil),
                    modelId: $hasil->id,
                    properties: [
                        'periode_id' => $activePeriode->id,
                        'guru_id' => $guruId,
                        'rejection_reason' => $request->rejection_reason,
                    ]
                );
            }

            // TODO: Send notification to guru with rejection reason
            // Notification::send($guru, new PenilaianRejected($hasil, $request->rejection_reason));

            return redirect()
                ->route('atasan.approval.index')
                ->with('success', 'Penilaian berhasil di-reject. Guru dapat melakukan revisi.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', $e->getMessage());
        }
    }

    public function bulkApprove(Request $request)
    {
        $request->validate([
            'guru_ids' => 'required|array|min:1',
            'guru_ids.*' => 'required|integer|exists:users,id',
        ], [
            'guru_ids.required' => 'Pilih minimal 1 guru untuk di-approve',
            'guru_ids.min' => 'Pilih minimal 1 guru untuk di-approve',
        ]);

        $sekolahId = auth()->user()->sekolah_id;
        $activePeriode = $this->periodeRepository->findActiveBySekolah($sekolahId);

        if (!$activePeriode) {
            return redirect()
                ->route('atasan.dashboard')
                ->with('error', 'Tidak ada periode penilaian aktif');
        }

        $guruIds = $request->input('guru_ids');
        $successCount = 0;
        $failedGuru = [];

        DB::beginTransaction();

        try {
            foreach ($guruIds as $guruId) {
                $guru = $this->userRepository->find($guruId);

                // Ensure guru belongs to same sekolah
                if ($guru->sekolah_id !== $sekolahId) {
                    $failedGuru[] = $guru->name . ' (tidak dalam sekolah yang sama)';
                    continue;
                }

                try {
                    // Generate or update hasil_penilaian
                    $hasil = $this->hasilPenilaianService->generateHasilPenilaian(
                        $activePeriode->id,
                        $guruId
                    );

                    // Approve hasil_penilaian
                    $this->hasilPenilaianService->approveHasilPenilaian($hasil->id);

                    $successCount++;

                    // Send notification to guru
                    $guru->notify(new \App\Notifications\PenilaianApproved($hasil));
                } catch (\Exception $e) {
                    $failedGuru[] = $guru->name . ' (' . $e->getMessage() . ')';
                }
            }

            DB::commit();

            $message = "$successCount penilaian berhasil di-approve";
            if (count($failedGuru) > 0) {
                $message .= '. Gagal: ' . implode(', ', $failedGuru);
            }

            return redirect()
                ->route('atasan.approval.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()
                ->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}
