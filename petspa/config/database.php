
<?php

// 1. Nap cau hinh database
require_once __DIR__ . '/settings.php';

// 2. Khoi tao ket noi
try {

    $dsn = 'mysql:host=' . DB_HOST
         . ';port=' . DB_PORT
         . ';dbname=' . DB_NAME
         . ';charset=utf8mb4';

    $pdo = new PDO(
        $dsn,
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,

            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,

            PDO::ATTR_EMULATE_PREPARES => false,

            PDO::ATTR_STRINGIFY_FETCHES => false,
        ]
    );

} catch (PDOException $e) {

    // Ghi loi vao log
    error_log('[PetSpa Database Error] ' . $e->getMessage());

    http_response_code(500);

    // Hien thi loi khi dang phat trien
    if (defined('APP_DEBUG') && APP_DEBUG === true) {

        exit(
            'Không thể kết nối MySQL: '
            . htmlspecialchars(
                $e->getMessage(),
                ENT_QUOTES | ENT_SUBSTITUTE,
                'UTF-8'
            )
            . '<br>Vui lòng kiểm tra file config/settings.php.'
        );
    }

    exit('Hệ thống đang gặp lỗi kết nối cơ sở dữ liệu.');
}
