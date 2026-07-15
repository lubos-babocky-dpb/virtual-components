<?php
return [
    'connections' => [
        'wtf' => [
            'host'     => env('WTF_DB_HOST', '127.0.0.1'),
            'port'     => env('WTF_DB_PORT', '3306'),
            'database' => env('WTF_DB_DATABASE', 'wtf_db'),
            'username' => env('WTF_DB_USERNAME', 'root'),
            'password' => env('WTF_DB_PASSWORD', ''),
        ],
    ],
];