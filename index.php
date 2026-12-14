<?php

if (getenv('APP_ENV') === 'development') {
    ini_set('display_errors', '1');
    ini_set('display_startup_errors', '1');
    error_reporting(E_ALL);
}

require_once __DIR__ . '/src/config/database.php';
require_once __DIR__ . '/src/config/helpers.php';
require_once __DIR__ . '/routes.php';
