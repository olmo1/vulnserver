<?php
// Fuera de public/: Nginx no lo sirve. Permisos 640. NO se sube a GitHub.
return [
    'db' => [
        // host=localhost: PDO entra por el socket de MySQL (vulnapp@'localhost')
        'dsn'  => 'mysql:host=localhost;dbname=vulnserver;charset=utf8mb4',
        'user' => 'vulnapp',
        'pass' => '',
    ],
    'nvd' => [
        'url'         => 'https://services.nvd.nist.gov/rest/json/cves/2.0',
        'api_key'     => '',
        'timeout'     => 8,
        'cache_horas' => 24,
    ],
    'dam' => [
        'url'     => 'http://127.0.0.1:8080',
        'token'   => '',
        'timeout' => 4,
    ],
    'login_log' => '/var/log/vulnserver/login.log',
];
