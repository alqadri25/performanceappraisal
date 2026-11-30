<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Google Sheets & Drive Settings
    |--------------------------------------------------------------------------
    |
    | Configuration for Google Sheets API v4 and Google Drive API v3.
    | Superadmin can also change these dynamically from the web interface.
    |
    */

    'spreadsheet_id' => env('GOOGLE_SPREADSHEET_ID', '10n2QkukoSHqnb033HZeq4BZ3xBeojHxYRY5fIZ3CUfg'),

    'drive_folder_id' => env('GOOGLE_DRIVE_FOLDER_ID', '1RPbFQf5DtKr9FNFkycWyjBJOZt2u8icd'),

    'appscript_url' => env('GOOGLE_APPSCRIPT_URL', 'https://script.google.com/macros/s/AKfycbx51oSB7_8EareY0ClKVB7THvWRwyKG-bER5dqvFi9_1mlwKWJqUPNrsgaul7s3MTn2/exec'),

    'service_account_path' => env('GOOGLE_SERVICE_ACCOUNT_JSON', storage_path('app/google-service-account.json')),

    'service_account_json' => env('GOOGLE_SERVICE_ACCOUNT_RAW', null),

    'cache_ttl' => env('GOOGLE_CACHE_TTL', 60), // seconds
];

