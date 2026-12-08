

<?php

// 1. Nap cau hinh he thong
require_once __DIR__ . '/settings.php';

// 2. Khoi tao session
if (session_status() !== PHP_SESSION_ACTIVE) {

    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (
            !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off'
        ),
        'path' => '/',
    ]);

    session_start();
}

// 3. Nap ket noi database
require_once __DIR__ . '/database.php';

// 4. Nap cac ham dung chung
require_once __DIR__ . '/../includes/functions.php';

// 5. Nap cac ham dang nhap va phan quyen
require_once __DIR__ . '/../includes/auth.php';
