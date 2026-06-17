<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['https://frontend-two-rose-42.vercel.app/'],

    'allowed_headers' => ['*'],

    'supports_credentials' => true,
];
