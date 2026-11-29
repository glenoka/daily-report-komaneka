<?php

namespace App\Services;

use App\Models\Hotel;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use RuntimeException;
use Symfony\Component\Process\Process;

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
        $config = config("database.connections.{$connection}", []);
        $driver = $config['driver'] ?? '';
        $timestamp = now()->format('Y-m-d_H-i-s');

        if ($driver === 'sqlite') {
            $dbPath = $config['database'] ?? null;
            if ($dbPath === ':memory:' || !is_string($dbPath) || !File::exists($dbPath)) {
                throw new RuntimeException('SQLite database file not found for backup.');
            }

            $filename = "backup_{$timestamp}.sqlite";
            $targetPath = $dir . DIRECTORY_SEPARATOR . $filename;

            try {
                $escaped = str_replace("'", "''", $targetPath);
                DB::connection($connection)->statement("VACUUM INTO '{$escaped}'");
            } catch (\Throwable) {
                if (!File::copy($dbPath, $targetPath)) {
                    throw new RuntimeException('Failed to copy SQLite database file.');
                }
            }
        } elseif (in_array($driver, ['mysql', 'mariadb'], true)) {
            $filename = "backup_{$timestamp}.sql";
            $targetPath = $dir . DIRECTORY_SEPARATOR . $filename;
            $this->dumpMysql($config, $targetPath);
        } else {
            throw new RuntimeException("Automated backup does not support database driver: {$driver}.");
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
     * Dump a MySQL/MariaDB database using mysqldump.
     *
     * @param array<string, mixed> $config
     */
    protected function dumpMysql(array $config, string $targetPath): void
    {
        $binary = $this->resolveMysqlDumpBinary();

        $host = (string) ($config['host'] ?? '127.0.0.1');
        $port = (string) ($config['port'] ?? '3306');
        $database = (string) ($config['database'] ?? '');
        $username = (string) ($config['username'] ?? 'root');
        $password = (string) ($config['password'] ?? '');

        if ($database === '') {
            throw new RuntimeException('MySQL database name is not configured.');
        }

        $command = [
            $binary,
            '--host=' . $host,
            '--port=' . $port,
            '--user=' . $username,
            '--single-transaction',
            '--routines',
            '--triggers',
            '--result-file=' . $targetPath,
            $database,
        ];

        $env = $password !== '' ? ['MYSQL_PWD' => $password] : [];
        $process = new Process($command, null, $env, null, 120);
        $process->run();

        if (!$process->isSuccessful() || !File::exists($targetPath) || File::size($targetPath) === 0) {
            throw new RuntimeException('mysqldump failed: ' . trim($process->getErrorOutput() ?: $process->getOutput()));
        }
    }

    protected function resolveMysqlDumpBinary(): string
    {
        $candidates = array_merge(
            ['mysqldump'],
            glob('C:\\laragon\\bin\\mysql\\*\\bin\\mysqldump.exe') ?: [],
            ['C:\\xampp\\mysql\\bin\\mysqldump.exe']
        );

        foreach ($candidates as $candidate) {
            if ($candidate === 'mysqldump') {
                $probe = new Process(PHP_OS_FAMILY === 'Windows' ? ['where.exe', 'mysqldump'] : ['which', 'mysqldump']);
                $probe->run();
                if ($probe->isSuccessful()) {
                    return 'mysqldump';
                }
                continue;
            }

            if (File::exists($candidate)) {
                return $candidate;
            }
        }

        throw new RuntimeException('mysqldump binary not found. Ensure MySQL client tools are installed.');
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
