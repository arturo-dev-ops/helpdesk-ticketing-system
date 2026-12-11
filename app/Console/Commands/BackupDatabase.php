<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class BackupDatabase extends Command
{
    protected $signature = 'backup:database
                            {--compress : Comprimir el backup con gzip}
                            {--path= : Ruta personalizada para guardar el backup}
                            {--tables= : Tablas específicas separadas por comas}';

    protected $description = 'Crear backup de la base de datos y archivos importantes';

    public function handle(): int
    {
        $this->info('Iniciando backup de HelpdeskPro.dev...');

        $timestamp = now()->format('Y-m-d_H-i-s');
        $dbName = config('database.connections.mysql.database') ?? config('database.connections.sqlite.database');
        $driver = config('database.default');

        // Determinar directorio de backup
        $backupDir = $this->option('path') ?? storage_path('app/backups');
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        $filename = "helpdeskpro_{$driver}_{$timestamp}.sql";
        $filePath = $backupDir . DIRECTORY_SEPARATOR . $filename;

        // Ejecutar backup según driver
        $success = match ($driver) {
            'mysql' => $this->backupMySQL($filePath),
            'sqlite' => $this->backupSQLite($filePath),
            'pgsql' => $this->backupPostgreSQL($filePath),
            default => $this->backupGeneric($filePath),
        };

        if (!$success) {
            $this->error('Falló el backup de la base de datos');
            return self::FAILURE;
        }

        // Comprimir si se solicita
        if ($this->option('compress')) {
            $this->compress($filePath);
            $filePath .= '.gz';
            $filename .= '.gz';
        }

        $size = $this->formatBytes(filesize($filePath));
        $this->info("Backup completado: {$filename} ({$size})");

        // Backup de archivos importantes (storage, .env)
        $this->backupFiles($backupDir, $timestamp);

        // Limpiar backups antiguos (mantener últimos 30 días)
        $this->cleanOldBackups($backupDir);

        return self::SUCCESS;
    }

    protected function backupMySQL(string $filePath): bool
    {
        $host = config('database.connections.mysql.host');
        $port = config('database.connections.mysql.port', 3306);
        $database = config('database.connections.mysql.database');
        $username = config('database.connections.mysql.username');
        $password = config('database.connections.mysql.password');

        $tables = $this->option('tables')
            ? explode(',', $this->option('tables'))
            : null;

        $command = sprintf(
            'mysqldump --host=%s --port=%d --user=%s --password=%s --single-transaction --routines --triggers %s %s > %s 2>&1',
            $host,
            $port,
            $username,
            $password,
            $database,
            $tables ? implode(' ', $tables) : '',
            $filePath
        );

        $process = Process::fromShellCommandline($command);
        $process->setTimeout(300);
        $process->run();

        if (!$process->isSuccessful()) {
            $this->error('Error mysqldump: ' . $process->getErrorOutput());
            return false;
        }

        return true;
    }

    protected function backupSQLite(string $filePath): bool
    {
        $source = config('database.connections.sqlite.database');

        if (!file_exists($source)) {
            $this->error("Archivo SQLite no encontrado: {$source}");
            return false;
        }

        // Usar .backup para backup consistente
        $command = sprintf('sqlite3 %s ".backup %s"', $source, $filePath);
        $process = Process::fromShellCommandline($command);
        $process->setTimeout(60);
        $process->run();

        if (!$process->isSuccessful()) {
            // Fallback: copiar archivo
            copy($source, $filePath);
        }

        return true;
    }

    protected function backupPostgreSQL(string $filePath): bool
    {
        $host = config('database.connections.pgsql.host');
        $port = config('database.connections.pgsql.port', 5432);
        $database = config('database.connections.pgsql.database');
        $username = config('database.connections.pgsql.username');
        $password = config('database.connections.pgsql.password');

        putenv("PGPASSWORD={$password}");

        $command = sprintf(
            'pg_dump --host=%s --port=%d --username=%s --dbname=%s --no-password --verbose > %s 2>&1',
            $host, $port, $username, $database, $filePath
        );

        $process = Process::fromShellCommandline($command);
        $process->setTimeout(300);
        $process->run();

        if (!$process->isSuccessful()) {
            $this->error('Error pg_dump: ' . $process->getErrorOutput());
            return false;
        }

        return true;
    }

    protected function backupGeneric(string $filePath): bool
    {
        // Intentar volcado genérico via DB facade
        try {
            $tables = DB::select('SHOW TABLES');
            $output = "-- Backup generado el " . now()->format('Y-m-d H:i:s') . "\n\n";

            foreach ($tables as $table) {
                $tableName = array_values((array)$table)[0];
                $columns = DB::select("SHOW COLUMNS FROM `{$tableName}`");
                $rows = DB::table($tableName)->get();

                $output .= "DROP TABLE IF EXISTS `{$tableName}`;\n";
                $createTable = DB::select("SHOW CREATE TABLE `{$tableName}`");
                $output .= $createTable[0]->{'Create Table'} . ";\n\n";

                if ($rows->isNotEmpty()) {
                    $cols = array_keys((array)$rows[0]);
                    $output .= "INSERT INTO `{$tableName}` (`" . implode('`, `', $cols) . "`) VALUES\n";

                    $values = [];
                    foreach ($rows as $row) {
                        $vals = [];
                        foreach ($cols as $col) {
                            $val = $row->$col;
                            if ($val === null) {
                                $vals[] = 'NULL';
                            } elseif (is_numeric($val)) {
                                $vals[] = $val;
                            } else {
                                $vals[] = "'" . addslashes($val) . "'";
                            }
                        }
                        $values[] = '(' . implode(', ', $vals) . ')';
                    }

                    $output .= implode(",\n", $values) . ";\n\n";
                }
            }

            file_put_contents($filePath, $output);
            return true;
        } catch (\Exception $e) {
            $this->error('Error backup genérico: ' . $e->getMessage());
            return false;
        }
    }

    protected function compress(string $filePath): void
    {
        $this->info('Comprimiendo backup...');
        $process = Process::fromShellCommandline("gzip -9 {$filePath}");
        $process->setTimeout(120);
        $process->run();

        if (!$process->isSuccessful()) {
            $this->warn('No se pudo comprimir: ' . $process->getErrorOutput());
        }
    }

    protected function backupFiles(string $backupDir, string $timestamp): void
    {
        $this->info('Respaldando archivos importantes...');

        $filesBackup = $backupDir . DIRECTORY_SEPARATOR . "helpdeskpro_files_{$timestamp}.tar.gz";
        $paths = [
            base_path('.env'),
            storage_path('app'),
            storage_path('logs'),
            base_path('public/favicon.svg'),
            base_path('public/manifest.json'),
        ];

        $existingPaths = array_filter($paths, 'file_exists');
        if (empty($existingPaths)) {
            $this->warn('No hay archivos para respaldar');
            return;
        }

        $command = 'tar -czf ' . escapeshellarg($filesBackup) . ' -C ' . escapeshellarg(base_path()) . ' ' . implode(' ', array_map(fn($p) => str_replace(base_path() . '/', '', $p), $existingPaths));
        $process = Process::fromShellCommandline($command);
        $process->setTimeout(120);
        $process->run();

        if ($process->isSuccessful()) {
            $size = $this->formatBytes(filesize($filesBackup));
            $this->info("Archivos respaldados: " . basename($filesBackup) . " ({$size})");
        } else {
            $this->warn('Error respaldando archivos: ' . $process->getErrorOutput());
        }
    }

    protected function cleanOldBackups(string $backupDir): void
    {
        $this->info('Limpiando backups antiguos (>30 días)...');

        $files = glob($backupDir . '/helpdeskpro_*');
        $deleted = 0;

        foreach ($files as $file) {
            if (filemtime($file) < strtotime('-30 days')) {
                unlink($file);
                $deleted++;
            }
        }

        $this->info("Eliminados {$deleted} backups antiguos");
    }

    protected function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);
        $bytes /= (1 << (10 * $pow));
        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}