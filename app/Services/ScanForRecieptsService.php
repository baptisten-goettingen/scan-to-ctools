<?php

namespace App\Services;

use App\Services\ScanProcessor;
use Illuminate\Support\Facades\Log;

class ScanForRecieptsService 
{
    public function scanForReciepts(): array
    {
        $dir = rtrim(config('scan.in_dir') . config('scan.in_dir_reciepts'), '/');
        Log::debug("scans:check | Scanning for reciepts in {$dir}");

        $destDir = storage_path('app/private/reciepts');
        return ScanProcessor::processDirectory(
            $dir,
            $destDir,
            function ($level, $message, $context = []) {
                Log::{$level}('scans:check | ' . $message, $context);
            },
            function ($line) {
                // Optional: print to console if needed
                echo $line . PHP_EOL;
            }
        );
    }
}   