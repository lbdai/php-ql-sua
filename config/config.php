<?php

declare(strict_types=1);

// Cap nhat BASE_URL neu ban doi ten thu muc project trong htdocs.
define('BASE_URL', '/quan-li-ban-hang');
define('DB_HOST', 'localhost');
define('DB_PORT', '3306');
define('DB_NAME', 'ql_ban_sua');
define('DB_USER', 'root');
define('DB_PASS', '123456');
define('DB_CHARSET', 'utf8mb4');

function url(string $path = ''): string
{
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}
