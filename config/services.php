<?php

return [

    'gateway' => [
        'api_key' => env('GATEWAY_API_KEY')
    ],

    'authors' => [
        'base_uri' => env( 'AUTHORS_SERVICE_BASE_URL')
    ],
    'books' => [
        'base_uri' => env('BOOKS_SERVICE_BASE_URL')
    ]

];