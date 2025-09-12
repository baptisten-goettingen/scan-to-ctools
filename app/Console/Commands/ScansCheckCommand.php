<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Services\ScanForRecieptsService;


class ScansCheckCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:scans-check';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Checks the SCAN_IN sub folders for new files, moves PDFs to the reciepts folder and deletes non-PDF files.';
    
    public function handle(): int
    { 
        Log::debug("scans:check | Started scan check.");
        $scanForRecieptsService = new ScanForRecieptsService();
        $result = array_merge($scanForRecieptsService->scanForReciepts());

        foreach ($result['deleted'] as $d) {
            $this->line("Deleted (not a PDF): {$d}");
        }

        if (!empty($result['errors'])) {
            foreach ($result['errors'] as $error) {
                $this->error($error);
            }
            return self::FAILURE;
        }

        Log::debug("scans:check | Finished.", [
            'moved' => $result['moved'],
            'deleted' => $result['deleted'],
            'errors' => $result['errors'],
        ]);
        
        return self::SUCCESS;
    }

    
}
