<?php
declare(strict_types=1);

define('ROOT', dirname(__DIR__));
define('APP', __DIR__);

$GLOBALS['cfg'] = require ROOT . '/config.php';
date_default_timezone_set($GLOBALS['cfg']['timezone'] ?? 'Asia/Ho_Chi_Minh');

require APP . '/db.php';
require APP . '/helpers.php';
require APP . '/view_helpers.php';

if (session_status() === PHP_SESSION_NONE) {
    session_name('gl_sess');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');

foreach (glob(APP . '/controllers/*.php') as $f) {
    require $f;
}
