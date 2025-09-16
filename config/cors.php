<?php

return [
    'paths' => ['*'],                // временно за тест; после върни на ['api/*','sanctum/csrf-cookie']
    'allowed_methods' => ['*'],
    'allowed_origins' => ['*'],      // временно; после върни на конкретните origins
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false, // ако почнеш да ползваш cookies, тогава true + без '*'
];