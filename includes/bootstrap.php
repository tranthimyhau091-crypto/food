<?php
declare(strict_types=1);

mb_internal_encoding('UTF-8');

if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

$GLOBALS['config'] = require __DIR__ . '/../config/config.php';

require __DIR__ . '/../config/database.php';
require __DIR__ . '/functions.php';
require __DIR__ . '/Recommender.php';
