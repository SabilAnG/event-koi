<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class DatabaseBackup extends Command
{
    protected $signature = 'db:backup
                            {--keep=7 : Jumlah backup terakhir yang disimpan}';

    protected $description = 'Backup database MySQL ke storage/backups (kompresi gzip)';

    public function handle(): int
    {
        $config = config('database.connections.mysql');
        $timestamp = now()->format('Y-m-d_His');
        $filename  = "backup_{$config['database']}_{$timestamp}.sql.gz";

        // Pastikan folder backup ada
        $backupDir = storage_path('app/backups');
        if (! is_dir($backupDir)) {
            @mkdir($backupDir, 0775, true);
        }
        $absPath = $backupDir.'/'.$filename;

        $this->info('🗄️  Backup database...');
        $this->line("  Database: {$config['database']}@{$config['host']}");
        $this->line("  Output:   storage/app/backups/{$filename}");

        $cmd = sprintf(
            'mysqldump --no-tablespaces --single-transaction --quick --lock-tables=false --skip-ssl -h%s -P%d -u%s -p%s %s | gzip > %s',
            escapeshellarg($config['host']),
            (int) $config['port'],
            escapeshellarg($config['username']),
            escapeshellarg($config['password']),
            escapeshellarg($config['database']),
            escapeshellarg($absPath)
        );

        $process = Process::fromShellCommandline($cmd, null, null, null, 600);
        $process->run();

        if (! $process->isSuccessful()) {
            $this->error('❌ Backup gagal: '.$process->getErrorOutput());
            return self::FAILURE;
        }

        if (! file_exists($absPath)) {
            $this->error('❌ File backup tidak terbuat.');
            return self::FAILURE;
        }

        $size = filesize($absPath);
        $this->info("✅ Backup berhasil: ".number_format($size / 1024, 1)." KB");

        // Retention: hapus backup yang lebih lama dari --keep
        $keep = (int) $this->option('keep');
        $files = collect(glob($backupDir.'/*.sql.gz'))
            ->sortDesc()
            ->values();

        if ($files->count() > $keep) {
            $toDelete = $files->slice($keep);
            foreach ($toDelete as $f) {
                @unlink($f);
            }
            $this->line("  🗑️  Dihapus ".$toDelete->count()." backup lama, simpan {$keep} terbaru.");
        }

        return self::SUCCESS;
    }
}
