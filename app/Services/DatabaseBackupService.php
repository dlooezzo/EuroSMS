<?php

namespace App\Services;

use App\Models\Backup;
use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DatabaseBackupService
{
    public function create(): Backup
    {
        $disk = Storage::build(['driver' => 'local', 'root' => storage_path('app/private/backups')]);
        $disk->makeDirectory('.');
        $name = 'database-'.now()->format('Y-m-d-His').'-'.bin2hex(random_bytes(4)).'.sql';
        $path = 'database/'.$name;

        $connection = config('database.default');
        $config = config("database.connections.{$connection}");
        $sql = $this->exportSql($config);
        $disk->put($path, $sql);

        $size = $disk->size($path);

        return Backup::create([
            'name' => $name,
            'path' => $path,
            'size' => $size,
            'status' => 'completed',
        ]);
    }

    public function contents(Backup $backup): string
    {
        $disk = Storage::build(['driver' => 'local', 'root' => storage_path('app/private/backups')]);

        if (! $disk->exists($backup->path) || ! str_ends_with($backup->name, '.sql')) {
            throw new RuntimeException('Backup file is missing or invalid.');
        }

        return $disk->get($backup->path);
    }

    public function validate(string $sql): bool
    {
        $trimmed = ltrim($sql);

        return str_starts_with($trimmed, 'SET ') || str_starts_with($trimmed, 'PRAGMA ') || str_starts_with($trimmed, '--');
    }

    public function restore(Backup $backup): void
    {
        $sql = $this->contents($backup);
        if (! $this->validate($sql)) {
            throw new RuntimeException('Backup failed validation.');
        }

        $preRestore = $this->create();
        if (! $this->validate($this->contents($preRestore))) {
            throw new RuntimeException('Pre-restore backup failed validation.');
        }

        $connection = config('database.default');
        $config = config("database.connections.{$connection}");

        if (($config['driver'] ?? null) === 'sqlite') {
            $database = (string) $config['database'];
            $temporary = $database.'.restore-'.bin2hex(random_bytes(6));
            $tempDatabase = new \PDO('sqlite:'.$temporary);
            $tempDatabase->exec($sql);

            $expectedTables = ['migrations', 'users', 'countries', 'phone_numbers', 'sms_messages'];
            foreach ($expectedTables as $table) {
                $exists = $tempDatabase->query("SELECT 1 FROM sqlite_master WHERE type='table' AND name=".var_export($table, true))->fetchColumn();
                if (! $exists) {
                    unlink($temporary);
                    throw new RuntimeException("Backup is missing required table: {$table}");
                }
            }

            $tempDatabase = null;
            if (! rename($temporary, $database)) {
                @unlink($temporary);
                throw new RuntimeException('Could not replace the active SQLite database.');
            }

            return;
        }

        $result = Process::input($sql)->run([
            'mysql',
            '--user='.$config['username'],
            '--password='.$config['password'],
            '--host='.$config['host'],
            (string) $config['database'],
        ]);

        if (! $result->successful()) {
            throw new RuntimeException('Database restore failed: '.$result->errorOutput());
        }
    }

    private function exportSql(array $config): string
    {
        if (($config['driver'] ?? null) === 'sqlite') {
            $database = (string) $config['database'];
            $pdo = new \PDO('sqlite:'.$database);
            $output = "-- GearSMS database backup\n";

            foreach ($pdo->query("SELECT name, sql FROM sqlite_master WHERE type IN ('table','index') AND sql IS NOT NULL") as $row) {
                $output .= $row['sql'].";\n";
            }
            foreach ($pdo->query("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'") as $row) {
                $table = str_replace('"', '""', $row['name']);
                $columns = $pdo->query('PRAGMA table_info("'.$table.'")')->fetchAll(\PDO::FETCH_ASSOC);
                if ($columns === []) {
                    continue;
                }
                $rows = $pdo->query('SELECT * FROM "'.$table.'"')->fetchAll(\PDO::FETCH_ASSOC);
                foreach ($rows as $record) {
                    $values = array_map(fn ($value): string => $value === null ? 'NULL' : $pdo->quote((string) $value), $record);
                    $output .= 'INSERT INTO "'.$table.'" VALUES ('.implode(',', $values).");\n";
                }
            }

            return $output;
        }

        $database = (string) $config['database'];
        $result = Process::run([
            'mysqldump',
            '--single-transaction',
            '--skip-comments',
            '--user='.$config['username'],
            '--password='.$config['password'],
            '--host='.$config['host'],
            $database,
        ]);

        if (! $result->successful()) {
            throw new RuntimeException('Database backup failed: '.$result->errorOutput());
        }

        return $result->output();
    }
}
