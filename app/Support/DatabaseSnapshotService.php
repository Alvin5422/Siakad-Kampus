<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Symfony\Component\Process\Process;

class DatabaseSnapshotService
{
    public function supportsFullBackup(): bool
    {
        return in_array($this->connectionConfig()['driver'] ?? null, ['mysql', 'mariadb'], true);
    }

    public function createFullBackup(string $relativePath): int
    {
        $config = $this->connectionConfig();

        if (! $this->supportsFullBackup()) {
            throw new RuntimeException('Backup database penuh saat ini hanya mendukung MySQL atau MariaDB.');
        }

        $command = [
            env('MYSQLDUMP_BINARY', 'mysqldump'),
            '--host=' . ($config['host'] ?? '127.0.0.1'),
            '--port=' . ($config['port'] ?? 3306),
            '--user=' . ($config['username'] ?? 'root'),
            '--single-transaction',
            '--skip-lock-tables',
            '--routines',
            '--triggers',
            '--no-tablespaces',
            '--databases',
            $config['database'] ?? '',
        ];

        $process = new Process($command, base_path(), $this->processEnvironment($config));
        $process->setTimeout(300);
        $process->mustRun();

        $dump = $process->getOutput();

        if (trim($dump) === '') {
            throw new RuntimeException('File dump database kosong. Pastikan mysqldump tersedia dan konfigurasi database benar.');
        }

        Storage::disk('local')->put($relativePath, $dump);

        return strlen($dump);
    }

    public function restoreFullBackup(string $relativePath): void
    {
        $config = $this->connectionConfig();

        if (! $this->supportsFullBackup()) {
            throw new RuntimeException('Restore database penuh saat ini hanya mendukung MySQL atau MariaDB.');
        }

        if (! Storage::disk('local')->exists($relativePath)) {
            throw new RuntimeException('File backup tidak ditemukan di storage lokal.');
        }

        $process = new Process([
            env('MYSQL_BINARY', 'mysql'),
            '--host=' . ($config['host'] ?? '127.0.0.1'),
            '--port=' . ($config['port'] ?? 3306),
            '--user=' . ($config['username'] ?? 'root'),
            $config['database'] ?? '',
        ], base_path(), $this->processEnvironment($config));

        $process->setInput(Storage::disk('local')->get($relativePath));
        $process->setTimeout(300);
        $process->mustRun();
    }

    protected function connectionConfig(): array
    {
        $defaultConnection = config('database.default');

        return (array) config('database.connections.' . $defaultConnection, []);
    }

    protected function processEnvironment(array $config): array
    {
        $environment = [];

        if (! empty($config['password'])) {
            $environment['MYSQL_PWD'] = $config['password'];
        }

        return $environment;
    }
}
