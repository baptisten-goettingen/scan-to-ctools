<?php

namespace App\Services;

use CTApi\CTClient;
use CTApi\CTConfig;

use CTApi\Models\Wiki\WikiCategory\WikiCategoryRequest;
use Illuminate\Support\Facades\Log;

class ChurchToolsService
{
    private string $apiUrl;
    private string $username;
    private string $password;

    public function __construct(string $apiUrl, string $username, string $password)
    {
         Log::info('ChurchToolsService instantiated', debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS));
        $this->apiUrl = $apiUrl;
        $this->username = $username;
        $this->password = $password;

        $this->configureClient();
    }

    private function configureClient(): void
    {
        CTConfig::setApiUrl($this->apiUrl);
        CTConfig::authWithCredentials($this->username, $this->password);
    }

    public function getCsrfToken(): ?string
    {
        try {
            $response = CTClient::getClient()->get("/api/csrftoken");
            $csrfToken = json_decode($response->getBody()->getContents())->data;
            return $csrfToken;
        } catch (\Exception $e) {
            return null;
        }
    }

    public function getPagesForCategory(int $categoryId): array
    {
        $category = WikiCategoryRequest::find($categoryId);
        $pages = $category?->requestPages()->get() ?? [];
        return $pages;
    }

    public function uploadFileToWiki(string $filepath, string $wikiDomain, string $wikiDomainIdentifier): string
    {
        $csrfToken = $this->getCsrfToken();
        $apiUrl = sprintf(
            "%s/api/files/%s/%s",
            $this->apiUrl,
            $wikiDomain,
            $wikiDomainIdentifier
        );

        $ch = curl_init($apiUrl);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ["content-type:multipart/form-data", "csrf-token:" . $csrfToken]);

        $cookie = CTConfig::getSessionCookie();
        if ($cookie != null) {
            curl_setopt($ch, CURLOPT_COOKIE, $cookie["Name"] . '=' . $cookie["Value"]);
        }

        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, ["files[]" => curl_file_create($filepath)]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $resultString = (string)curl_exec($ch);
        curl_close($ch);

        return $resultString;
    }


}