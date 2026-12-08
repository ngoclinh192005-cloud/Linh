

<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (!is_post() || !verify_csrf()) {

    app_error(
        'Yêu cầu đăng xuất không hợp lệ.',
        400
    );
}

$user = current_user();

if ($user) {

    $stmt = $pdo->prepare("
        INSERT INTO activity_logs
        (user_id, action_name, detail, ip_address)
        VALUES (?, ?, ?, ?)
    ");

    $stmt->execute([
        (int)$user['id'],
        'LOGOUT',
        'Đăng xuất hệ thống',
        $_SERVER['REMOTE_ADDR'] ?? null
    ]);
}

// Xoa session
$_SESSION = [];

if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

redirect(url('/'));
