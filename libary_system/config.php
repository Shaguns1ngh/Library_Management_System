<?php
declare(strict_types=1);

session_start();

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307');
define('DB_NAME', 'library_management');
define('DB_USER', 'root');
define('DB_PASS', '');

function app_name(): string
{
    return 'Library Management System';
}
