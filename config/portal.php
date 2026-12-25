<?php

return [
    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrator Poliban'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'editor' => [
        'name' => env('EDITOR_NAME', 'Editor Konten Poliban'),
        'email' => env('EDITOR_EMAIL', 'editor@poliban.ac.id'),
        'password' => env('EDITOR_PASSWORD', env('ADMIN_PASSWORD')),
    ],
];
