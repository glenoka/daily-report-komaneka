<?php

namespace App\Console\Commands;

use App\Models\Hotel;
use App\Services\DatabaseBackupService;
use Illuminate\Console\Command;

class BackupDatabaseCommand extends Command
{
    protected $signature = 'app:backup-database {--force : Run backup even if auto-backup is disabled or not due yet}';

    protected $description = 'Run scheduled or manual database backup based on hotel settings';

    public function handle(DatabaseBackupService $backupService): int
    {
        $hotel = Hotel::first();
        $force = (bool) $this->option('force');

        if (!$force) {
            if (!$hotel || !$hotel->auto_backup_enabled) {
                $this->info('Auto-backup is disabled.');
                return self::SUCCESS;
            }

            if (!$this->isDue($hotel)) {
                $this->info('Auto-backup is not due yet.');
                return self::SUCCESS;
            }
        }

        $filename = $backupService->createBackup($hotel);
        $this->info("Database backup created: {$filename}");

        return self::SUCCESS;
    }

    protected function isDue(Hotel $hotel): bool
    {
        $now = now();
        $last = $hotel->last_backup_at;

        if ($hotel->auto_backup_frequency === 'hourly') {
            return !$last || $last->diffInMinutes($now) >= 55;
        }

        $targetTime = $hotel->auto_backup_time ?: '23:00';
        [$hour, $minute] = array_pad(explode(':', $targetTime), 2, '0');
        $scheduledToday = $now->copy()->setTime((int) $hour, (int) $minute, 0);

        if ($hotel->auto_backup_frequency === 'weekly') {
            if ($now->dayOfWeek !== 0) { // Sunday
                return false;
            }
        }

        if ($now->lt($scheduledToday)) {
            return false;
        }

        return !$last || $last->lt($scheduledToday);
    }
}
