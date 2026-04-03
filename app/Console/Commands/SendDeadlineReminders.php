<?php

namespace App\Console\Commands;

use App\Models\PeriodePenilaian;
use App\Models\User;
use App\Notifications\DeadlineReminder;
use App\Services\PenilaianService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendDeadlineReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:deadline';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send deadline reminder emails to users with incomplete penilaian (3 days before deadline)';

    public function __construct(
        private PenilaianService $penilaianService
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for upcoming deadlines...');

        // Get all active periods that will end in 3 days
        $threeDaysFromNow = now()->addDays(3)->startOfDay();

        $activePeriodes = PeriodePenilaian::where('status', 'aktif')
            ->whereDate('tanggal_selesai', '=', $threeDaysFromNow)
            ->with('sekolah')
            ->get();

        if ($activePeriodes->isEmpty()) {
            $this->info('No periods ending in 3 days.');
            return 0;
        }

        $totalSent = 0;

        foreach ($activePeriodes as $periode) {
            $this->info("Processing periode: {$periode->nama_periode} ({$periode->sekolah->nama})");

            // Get all guru and atasan in the sekolah
            $users = User::where('sekolah_id', $periode->sekolah_id)
                ->whereIn('role', ['guru', 'atasan'])
                ->get();

            foreach ($users as $user) {
                $incompleteTasks = $this->getIncompleteTasks($user, $periode);

                if (!empty($incompleteTasks)) {
                    try {
                        $user->notify(new DeadlineReminder($periode, $incompleteTasks));
                        $totalSent++;

                        Log::info("Deadline reminder sent to {$user->email} for periode {$periode->nama_periode}");
                        $this->line("  ✓ Sent to {$user->name} ({$user->email})");
                    } catch (\Exception $e) {
                        Log::error("Failed to send deadline reminder to {$user->email}: {$e->getMessage()}");
                        $this->error("  ✗ Failed to send to {$user->name}: {$e->getMessage()}");
                    }
                }
            }
        }

        $this->info("Total reminders sent: {$totalSent}");
        return 0;
    }

    /**
     * Get incomplete tasks for a user
     */
    private function getIncompleteTasks(User $user, PeriodePenilaian $periode): array
    {
        $incompleteTasks = [];

        if ($user->role === 'guru') {
            // Check penilaian diri
            $penilaianDiri = $this->penilaianService->getPenilaianByGuruAndJenis(
                $periode->id,
                $user->id,
                'diri'
            );

            if (!$penilaianDiri || $penilaianDiri->status !== 'submitted') {
                $incompleteTasks[] = 'Penilaian Diri';
            }

            // Check penilaian sejawat
            $penilaianSejawat = $this->penilaianService->getAllPenilaianByGuruAndJenis(
                $periode->id,
                $user->id,
                'sejawat'
            );

            $sejawatSubmittedCount = $penilaianSejawat->where('status', 'submitted')->count();
            $sejawatTotalCount = $penilaianSejawat->count();

            if ($sejawatSubmittedCount < 5) {
                $incompleteTasks[] = "Penilaian Sejawat ({$sejawatSubmittedCount}/{$sejawatTotalCount} selesai)";
            }
        } elseif ($user->role === 'atasan') {
            // Check penilaian atasan for all guru
            $guruList = User::where('sekolah_id', $user->sekolah_id)
                ->where('role', 'guru')
                ->get();

            $incompleteCount = 0;
            foreach ($guruList as $guru) {
                $penilaianAtasan = $this->penilaianService->getPenilaianByGuruAndJenis(
                    $periode->id,
                    $guru->id,
                    'atasan'
                );

                if (!$penilaianAtasan || $penilaianAtasan->status !== 'submitted') {
                    $incompleteCount++;
                }
            }

            if ($incompleteCount > 0) {
                $incompleteTasks[] = "Penilaian Atasan ({$incompleteCount} guru belum dinilai)";
            }
        }

        return $incompleteTasks;
    }
}
