<?php

return [

    'base_url' => env('FANSAPI_BASE_URL', 'https://app.fansapi.com/api'),

    'key' => env('FANSAPI_KEY'),

    'timeout' => 30,

    'connect_timeout' => 10,

    'retry' => [
        'attempts' => 3,
        'base_delay_ms' => 500,
    ],

    'page_size' => 100,

];
