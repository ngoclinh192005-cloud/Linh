

<?php

require_once __DIR__ . '/../config/bootstrap.php';

// Chi cho phep chay tren may local
$remote = $_SERVER['REMOTE_ADDR'] ?? '';

if (!in_array($remote, ['127.0.0.1', '::1'], true)) {

    http_response_code(403);

    exit('Trang tao tai khoan mau chi duoc chay tren may local.');

}

// Danh sach vai tro
$roles = [

    ['SYSTEM_ADMIN', 'Quản trị viên hệ thống', null],

    ['CHAIN_OWNER', 'Chủ chuỗi', null],

    ['BRANCH_MANAGER', 'Quản lý chi nhánh', 1],

    ['WAREHOUSE_ACCOUNTANT', 'Nhân viên kho / Kế toán', 1],

    ['CASHIER', 'Nhân viên thu ngân', 1],

    ['RECEPTIONIST', 'Nhân viên lễ tân', 1],

    ['SPA_STAFF', 'Nhân viên Spa', 1],

    ['CUSTOMER', 'Khách hàng', null],

];

// Tim chi nhanh mau
$branchId = $pdo->query("
    SELECT id
    FROM branches
    WHERE branch_code = 'PETSPA-01'
    LIMIT 1
")->fetchColumn();

// Neu chua co thi tao chi nhanh mau
if (!$branchId) {

    $pdo->prepare("
        INSERT INTO branches
        (branch_code, branch_name, address, status)
        VALUES
        (
            'PETSPA-01',
            'PetSpa - Chi nhánh 1',
            'Chưa cập nhật địa chỉ',
            'active'
        )
    ")->execute();

    $branchId = (int)$pdo->lastInsertId();

}

// Tao vai tro neu chua co
$roleIds = [];

foreach ($roles as [$code, $name, $unused]) {

    $st = $pdo->prepare("
        SELECT id
        FROM roles
        WHERE role_code = ?
        LIMIT 1
    ");

    $st->execute([$code]);

    $rid = $st->fetchColumn();

    if (!$rid) {

        $pdo->prepare("
            INSERT INTO roles
            (role_code, role_name, description)
            VALUES (?, ?, ?)
        ")->execute([
            $code,
            $name,
            'Vai trò PetSpa'
        ]);

        $rid = $pdo->lastInsertId();

    }

    $roleIds[$code] = (int)$rid;

}

// Tai khoan mau
$accounts = [

    [
        'admin',
        'Quản trị viên hệ thống',
        'SYSTEM_ADMIN',
        null
    ],

    [
        'owner',
        'Chủ chuỗi PetSpa',
        'CHAIN_OWNER',
        null
    ],

    [
        'manager',
        'Quản lý chi nhánh',
        'BRANCH_MANAGER',
        $branchId
    ],

    [
        'warehouse',
        'Nhân viên kho / Kế toán',
        'WAREHOUSE_ACCOUNTANT',
        $branchId
    ],

    [
        'cashier',
        'Nhân viên thu ngân',
        'CASHIER',
        $branchId
    ],

    [
        'reception',
        'Nhân viên lễ tân',
        'RECEPTIONIST',
        $branchId
    ],

    [
        'spa',
        'Nhân viên Spa',
        'SPA_STAFF',
        $branchId
    ],

    [
        'customer',
        'Khách hàng mẫu',
        'CUSTOMER',
        null
    ],

];

$created = [];

$existing = [];

foreach ($accounts as [$username, $fullName, $roleCode, $userBranch]) {

    $st = $pdo->prepare("
        SELECT id
        FROM users
        WHERE username = ?
        LIMIT 1
    ");

    $st->execute([$username]);

    $userId = $st->fetchColumn();

    if (!$userId) {

        $email = $username . '@petspa.local';

        $hash = password_hash(
            'PetSpa@123',
            PASSWORD_DEFAULT
        );

        $ins = $pdo->prepare("
            INSERT INTO users
            (
                role_id,
                branch_id,
                full_name,
                username,
                email,
                password_hash,
                status
            )
            VALUES (?, ?, ?, ?, ?, ?, 'active')
        ");

        $ins->execute([
            $roleIds[$roleCode],
            $userBranch,
            $fullName,
            $username,
            $email,
            $hash
        ]);

        $userId = (int)$pdo->lastInsertId();

        $created[] = $username;

    } else {

        $userId = (int)$userId;

        $existing[] = $username;

    }

    // Tao ho so khach hang mau
    if ($roleCode === 'CUSTOMER') {

        $check = $pdo->prepare("
            SELECT id
            FROM customers
            WHERE user_id = ?
            LIMIT 1
        ");

        $check->execute([$userId]);

        if (!$check->fetchColumn()) {

            $pdo->prepare("
                INSERT INTO customers
                (user_id, full_name, phone, email)
                VALUES (?, ?, ?, ?)
            ")->execute([
                $userId,
                $fullName,
                '0900000000',
                'customer@petspa.local'
            ]);

        }

    }

}

?>

<!doctype html>

<html lang="vi">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Tạo tài khoản mẫu PetSpa</title>

    <link
        rel="stylesheet"
        href="<?= e(url('assets/css/style.css')) ?>"
    >

</head>

<body class="setup-body">

<main class="setup-card">

    <span class="eyebrow">PETSPA SETUP</span>

    <h1>Tạo tài khoản thử nghiệm</h1>

    <div class="alert alert-success">
        Đã hoàn tất thao tác tạo tài khoản mẫu.
    </div>

    <p>
        <strong>Tên đăng nhập:</strong>
        admin, owner, manager, warehouse,
        cashier, reception, spa, customer.
    </p>

    <p>
        <strong>Mật khẩu dùng thử:</strong>
        <code>PetSpa@123</code>
    </p>

    <p class="muted">
        Tài khoản đã tồn tại sẽ được giữ nguyên, không đổi mật khẩu.
    </p>

    <a
        class="btn btn-primary"
        href="<?= e(url('auth/login.php')) ?>"
    >
        Mở trang đăng nhập
    </a>

    <h3 class="setup-subtitle">Đã tạo mới</h3>

    <p>
        <?= e(
            $created
                ? implode(', ', $created)
                : 'Không có tài khoản mới'
        ) ?>
    </p>

    <h3 class="setup-subtitle">Đã có sẵn</h3>

    <p>
        <?= e(
            $existing
                ? implode(', ', $existing)
                : 'Không có'
        ) ?>
    </p>

    <div class="notice-box">

        Sau khi chạy thành công, hãy xóa file
        <code>setup/seed_demo.php</code> hoặc đổi tên thư mục setup
        để tránh người khác truy cập.

    </div>

</main>

</body>
</html>
