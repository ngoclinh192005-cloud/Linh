
<?php
error_reporting(E_ALL);
ini_set('display_errors', '1');

echo "PHP DANG CHAY<br>";

try {
    $pdo = new PDO(
        "mysql:host=127.0.0.1;port=3307;dbname=yourdb_name;charset=utf8mb4",
        "root",
        "",
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    echo "KET NOI DATABASE THANH CONG";
} catch (Throwable $e) {
    echo "LOI DATABASE: " . htmlspecialchars($e->getMessage());
}