<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\PeriodePenilaian;
use App\Notifications\GuruAccountCreated;
use App\Notifications\PeriodeActivated;
use App\Notifications\PenilaianApproved;
use App\Notifications\DeadlineReminder;
use Illuminate\Console\Command;

class TestEmailNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:email-notifications {type?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test email notifications (types: guru-created, periode-activated, penilaian-approved, deadline-reminder, all)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->argument('type') ?? 'all';

        $this->info("Testing email notifications: {$type}");

        // Get a test user (first guru)
        $guru = User::where('role', 'guru')->first();

        if (!$guru) {
            $this->error('No guru found in database. Please create a guru first.');
            return 1;
        }

        $this->info("Using test user: {$guru->name} ({$guru->email})");

        switch ($type) {
            case 'guru-created':
                $this->testGuruAccountCreated($guru);
                break;
            case 'periode-activated':
                $this->testPeriodeActivated($guru);
                break;
            case 'penilaian-approved':
                $this->testPenilaianApproved($guru);
                break;
            case 'deadline-reminder':
                $this->testDeadlineReminder($guru);
                break;
            case 'all':
                $this->testGuruAccountCreated($guru);
                $this->testPeriodeActivated($guru);
                $this->testPenilaianApproved($guru);
                $this->testDeadlineReminder($guru);
                break;
            default:
                $this->error("Invalid type. Use: guru-created, periode-activated, penilaian-approved, deadline-reminder, or all");
                return 1;
        }

        $this->info("\n✓ Test notifications queued successfully!");
        $this->info("Run 'php artisan queue:work' to process the queue.");
        $this->info("Check email logs with: php artisan tinker -> App\\Models\\EmailLog::latest()->get()");

        return 0;
    }

    private function testGuruAccountCreated($guru)
    {
        $this->line("\n→ Testing GuruAccountCreated notification...");
        $guru->notify(new GuruAccountCreated('TestPassword123'));
        $this->info("  ✓ GuruAccountCreated notification queued");
    }

    private function testPeriodeActivated($guru)
    {
        $this->line("\n→ Testing PeriodeActivated notification...");

        $periode = PeriodePenilaian::where('sekolah_id', $guru->sekolah_id)->first();

        if (!$periode) {
            $this->warn("  ⚠ No periode found for this guru's sekolah. Skipping.");
            return;
        }

        $guru->notify(new PeriodeActivated($periode));
        $this->info("  ✓ PeriodeActivated notification queued");
    }

    private function testPenilaianApproved($guru)
    {
        $this->line("\n→ Testing PenilaianApproved notification...");

        $hasilPenilaian = $guru->hasilPenilaian()->first();

        if (!$hasilPenilaian) {
            $this->warn("  ⚠ No hasil penilaian found for this guru. Skipping.");
            return;
        }

        $guru->notify(new PenilaianApproved($hasilPenilaian));
        $this->info("  ✓ PenilaianApproved notification queued");
    }

    private function testDeadlineReminder($guru)
    {
        $this->line("\n→ Testing DeadlineReminder notification...");

        $periode = PeriodePenilaian::where('sekolah_id', $guru->sekolah_id)->first();

        if (!$periode) {
            $this->warn("  ⚠ No periode found for this guru's sekolah. Skipping.");
            return;
        }

        $incompleteTasks = [
            'Penilaian Diri',
            'Penilaian Sejawat (2/5 selesai)',
        ];

        $guru->notify(new DeadlineReminder($periode, $incompleteTasks));
        $this->info("  ✓ DeadlineReminder notification queued");
    }
}
