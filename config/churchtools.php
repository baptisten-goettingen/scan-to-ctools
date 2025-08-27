<?php

return [
    'api_url' => env('CHURCHTOOLS_API_URL', ''),
    'username' => env('CHURCHTOOLS_USERNAME', ''),
    'password' => env('CHURCHTOOLS_PASSWORD', ''),
    'file_destinations' => [
        'reciepts' => [
            'wiki_id' => env('CHURCHTOOLS_RECIEPTS_WIKI_ID', ''),
            'wiki_category_id' => env('CHURCHTOOLS_RECIEPTS_WIKI_CATEGORY_ID', 0),
            'wiki_page_id' => env('CHURCHTOOLS_RECIEPTS_WIKI_PAGE_UUID', '')    
        ]
    ]
];