<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\ChurchToolsService;

class GetUuidForWikiPage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:get-uuid-for-wiki-page';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Returns the UUID for a given wiki page ID from ChurchTools.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $churchToolsService = new ChurchToolsService(
            config('churchtools.api_url'),
            config('churchtools.username'),
            config('churchtools.password')
        );

        $pages = $churchToolsService->getPagesForCategory(
            config('churchtools.wiki_category_id')
        );

        $firstPage = $pages[0] ?? null;

        dump($firstPage);
    }
}
