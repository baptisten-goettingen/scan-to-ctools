<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use App\Services\ChurchToolsService;

class UploadToCTCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:upload-to-ct';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Uploads files to CT Wiki from the private storage directory.';
    
    private ChurchToolsService $churchToolsService;

    public function __construct()
    {
        parent::__construct();

        $this->churchToolsService = new ChurchToolsService(
            config('churchtools.api_url'),
            config('churchtools.username'),
            config('churchtools.password')
        );
    }

    public function handle(): int
    {
        $files = File::files(storage_path('app/private'));
        if (!empty($files)) {
            $csrfToken = $this->churchToolsService->getCsrfToken();
            if (!$csrfToken) {
                $this->error("Failed to retrieve CSRF token.");
                return self::FAILURE;
            }
            Log::info('ct-upload | found new files', [
                'count' => count($files)
            ]);

            foreach ($files as $file) {
          
                try {
                    $response = $this->churchToolsService->uploadFileToWiki(
                        $file->getPathname(),
                        $csrfToken,
                        config('churchtools.wiki_domain'),
                        config('churchtools.wiki_domain_identifier')
                    );
                    
                    Log::info('ct-upload | upload success', [
                        'file' => $file->getBasename(),
                        'response' => $response
                    ]);

                    // Delete file after successful upload
                    if (File::exists($file->getPathname())) {
                        File::delete($file->getPathname());
                        $this->info("File deleted: {$file->getFilename()}");
                        Log::info('scans:check | file deleted', ['file' => $file->getBasename()]);
                    }
                } catch (\Exception $e) {
                    $this->error("Upload failed for {$file->getBasename()}: " . $e->getMessage());
                    Log::error('ct-upload | upload failed', [
                        'file' => $file->getBasename(),
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString(),
                    ]);
                    $result['errors'][] = "Upload failed: {$file->getBasename()}";
                }
            }
        }
        return self::SUCCESS;
    }
}
