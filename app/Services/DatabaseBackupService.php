<?php

namespace App\Services;

use App\Models\Hotel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;

class DatabaseBackupService
{
    public function backupDirectory(): string
    {
        return storage_path('app/backups');
    }

    /**
     * Create a database backup file and return its filename.
     */
    public function createBackup(?Hotel $hotel = null): string
    {
        $dir = $this->backupDirectory();
        File::ensureDirectoryExists($dir);

        $connection = config('database.default');
        $driver = config("database.connections.{$connection}.driver");
        $timestamp = now()->format('Y-m-d_H-i-s');

        if ($driver === 'sqlite') {
            $dbPath = config("database.connections.{$connection}.database");
            if ($dbPath === ':memory:' || !is_string($dbPath) || !File::exists($dbPath)) {
                throw new RuntimeException('SQLite database file not found for backup.');
            }

            $filename = "backup_{$timestamp}.sqlite";
            $targetPath = $dir . DIRECTORY_SEPARATOR . $filename;

            // Use SQLite VACUUM INTO for a consistent snapshot; fallback to copy if unsupported.
            try {
                $escaped = str_replace("'", "''", $targetPath);
                DB::connection($connection)->statement("VACUUM INTO '{$escaped}'");
            } catch (\Throwable) {
                if (!File::copy($dbPath, $targetPath)) {
                    throw new RuntimeException('Failed to copy SQLite database file.');
                }
            }
        } else {
            throw new RuntimeException("Automated backup currently supports SQLite connections (detected: {$driver}).");
        }

        if ($hotel) {
            $hotel->forceFill([
                'last_backup_at' => now(),
                'last_backup_file' => $filename,
            ])->save();

            $this->pruneOldBackups((int) ($hotel->auto_backup_retention ?: 7));
        }

        return $filename;
    }

    /**
     * List available backup files sorted newest first.
     *
     * @return array<int, array{name: string, size: int, modified_at: int}>
     */
    public function listBackups(): array
    {
        $dir = $this->backupDirectory();
        if (!File::isDirectory($dir)) {
            return [];
        }

        $files = File::files($dir);
        $list = [];

        foreach ($files as $file) {
            $list[] = [
                'name' => $file->getFilename(),
                'size' => $file->getSize(),
                'modified_at' => $file->getMTime(),
            ];
        }

        usort($list, fn (array $a, array $b) => $b['modified_at'] <=> $a['modified_at']);

        return $list;
    }

    /**
     * Keep only the newest $retention backup files.
     */
    public function pruneOldBackups(int $retention = 7): void
    {
        if ($retention < 1) {
            return;
        }

        $backups = $this->listBackups();
        if (count($backups) <= $retention) {
            return;
        }

        $dir = $this->backupDirectory();
        foreach (array_slice($backups, $retention) as $old) {
            File::delete($dir . DIRECTORY_SEPARATOR . $old['name']);
        }
    }

    public function getBackupPath(string $filename): ?string
    {
        $safe = basename($filename);
        $path = $this->backupDirectory() . DIRECTORY_SEPARATOR . $safe;

        return File::exists($path) ? $path : null;
    }
}
