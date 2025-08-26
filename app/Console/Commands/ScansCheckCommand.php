<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Services\ScanProcessor;

class ScansCheckCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:scans-check {--scan-dir= : Optional override for scan directory}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks the SCAN_IN folder for new files, moves PDFs, and uploads them to the ChurchTools Wiki.';
    
    public function handle(): int
    {
        $override = $this->option('scan-dir');
        $dir = $override ? rtrim($override, '/\\') : rtrim(config('scan.in_dir'), '/');

        $destDir = storage_path('app/private');

        $result = ScanProcessor::processDirectory(
            $dir,
            $destDir,
            function ($level, $message, $context = []) {
                Log::{$level}('scans:check | ' . $message, $context);
            },
            function ($line) {
                $this->line($line);
            }
        );

        foreach ($result['deleted'] as $d) {
            $this->line("Deleted (not a PDF): {$d}");
        }

        if (!empty($result['errors'])) {
            foreach ($result['errors'] as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
