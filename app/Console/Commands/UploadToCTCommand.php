<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use App\Services\ChurchToolsService;
use SplFileInfo;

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
        try {
            $this->uploadReciepts();    
        } catch (\Exception $e) {
            Log::error('ct-upload | upload to CT failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return self::FAILURE;
            }
                  
        return self::SUCCESS;
    }

    private function uploadReciepts() 
    {
        $reciepts = File::files(storage_path('app/private/reciepts'));
        
        if (!empty($reciepts)) {
            Log::info('ct-upload | reciepts | found new files', ['count' => count($reciepts)]);

            foreach ($reciepts as $file) {      
                $this->uploadToChurchToolsAndDelete(
                    $file,
                    config('churchtools.wiki_domain'),
                    config('churchtools.wiki_domain_identifier')
                );
            }
        } else {
              Log::debug('ct-upload | reciepts | found NO new files');
        }
    }

    private function uploadToChurchToolsAndDelete(SplFileInfo $file, string $destinationWikiId, string $destinationWikiPageUuid): void
    {
        $this->uploadToChurchTools($file, $destinationWikiId, $destinationWikiPageUuid);
        $this->deleteFile($file);
    }

    private function uploadToChurchTools(SplFileInfo $file, string $destinationWikiId, string $destinationWikiPageUuid): void
    {
        $response = $this->churchToolsService->uploadFileToWiki(
            $file->getPathname(),
            $destinationWikiId,
            $destinationWikiPageUuid
        );

        Log::info('ct-upload | upload to ct success', ['file' => $file->getBasename(), 'response' => $response]);
    }


    private function deleteFile(SplFileInfo $file): void
    {
        if (File::exists($file->getPathname())) {
            File::delete($file->getPathname());
            Log::debug('ct-upload | file deleted', ['file' => $file->getBasename()]);
        }
    }

    private function getCsrfToken(): ?string
    {
           $csrfToken = $this->churchToolsService->getCsrfToken();
           if (!$csrfToken) {
               return self::FAILURE;
           }

           return $csrfToken;
    }
}
