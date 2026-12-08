

<?php

require_once __DIR__ . '/config/bootstrap.php';
require_once __DIR__ . '/includes/layout.php';

require_login();

$user = current_user();

$role = user_role();

// Cac chuc nang hien thi theo vai tro
$cards = [

    'SYSTEM_ADMIN' => [
        'title' => 'Quản trị hệ thống',
        'description' => 'Quản lý tài khoản, vai trò và nhật ký hoạt động.',
        'links' => [
            ['Tài khoản và nhân viên', 'users'],
            ['Nhật ký hoạt động', 'activity_logs']
        ]
    ],

    'CHAIN_OWNER' => [
        'title' => 'Chủ chuỗi',
        'description' => 'Theo dõi và điều hành hoạt động toàn bộ chi nhánh.',
        'links' => [
            ['Chi nhánh', 'branches'],
            ['Tài khoản và nhân viên', 'users'],
            ['Dịch vụ Spa', 'services'],
            ['Sản phẩm', 'products'],
            ['Báo cáo', 'reports']
        ]
    ],

    'BRANCH_MANAGER' => [
        'title' => 'Quản lý chi nhánh',
        'description' => 'Điều hành nhân sự, lịch Spa, hàng hóa và hoạt động tại chi nhánh.',
        'links' => [
            ['Tài khoản và nhân viên', 'users'],
            ['Khách hàng', 'customers'],
            ['Lịch hẹn Spa', 'appointments'],
            ['Tồn kho', 'inventories'],
            ['Báo cáo', 'reports']
        ]
    ],

    'WAREHOUSE_ACCOUNTANT' => [
        'title' => 'Nhân viên kho / Kế toán',
        'description' => 'Quản lý nhà cung cấp, giao dịch kho và thu chi.',
        'links' => [
            ['Nhà cung cấp', 'suppliers'],
            ['Sản phẩm', 'products'],
            ['Tồn kho', 'inventories'],
            ['Nhập / xuất kho', 'inventory_transactions'],
            ['Thu chi', 'financial_transactions']
        ]
    ],

    'CASHIER' => [
        'title' => 'Nhân viên thu ngân',
        'description' => 'Tiếp nhận giao dịch bán hàng, hóa đơn và thanh toán.',
        'links' => [
            ['Khách hàng', 'customers'],
            ['Sản phẩm', 'products'],
            ['Đơn hàng online', 'orders'],
            ['Hóa đơn', 'invoices']
        ]
    ],

    'RECEPTIONIST' => [
        'title' => 'Nhân viên lễ tân',
        'description' => 'Tiếp nhận khách hàng, đặt lịch và điều phối lịch Spa.',
        'links' => [
            ['Khách hàng', 'customers'],
            ['Thú cưng', 'pets'],
            ['Lịch hẹn Spa', 'appointments'],
            ['Hồ sơ chăm sóc', 'service_records']
        ]
    ],

    'SPA_STAFF' => [
        'title' => 'Nhân viên Spa',
        'description' => 'Theo dõi lịch được phân công và ghi nhận kết quả chăm sóc.',
        'links' => [
            ['Lịch hẹn Spa', 'appointments'],
            ['Hồ sơ chăm sóc', 'service_records'],
            ['Thú cưng', 'pets']
        ]
    ],

    'CUSTOMER' => [
        'title' => 'Khu vực khách hàng',
        'description' => 'Quản lý hồ sơ thú cưng, đặt lịch Spa và theo dõi đơn hàng.',
        'links' => [
            ['Thú cưng', 'pets'],
            ['Lịch hẹn Spa', 'appointments'],
            ['Đơn hàng online', 'orders'],
            ['Hóa đơn', 'invoices']
        ]
    ]

];

$card = $cards[$role] ?? [
    'title' => 'PetSpa',
    'description' => 'Khu vực làm việc',
    'links' => []
];

// Thong ke
$stats = [];

try {

    if (in_array($role, ['SYSTEM_ADMIN', 'CHAIN_OWNER'], true)) {

        $stats['Chi nhánh'] = (int)$pdo
            ->query('SELECT COUNT(*) FROM branches')
            ->fetchColumn();

        $stats['Nhân viên'] = (int)$pdo
            ->query("
                SELECT COUNT(*)
                FROM users u
                JOIN roles r ON r.id = u.role_id
                WHERE r.role_code <> 'CUSTOMER'
            ")
            ->fetchColumn();

        $stats['Khách hàng'] = (int)$pdo
            ->query('SELECT COUNT(*) FROM customers')
            ->fetchColumn();

        $stats['Lịch hẹn'] = (int)$pdo
            ->query('SELECT COUNT(*) FROM appointments')
            ->fetchColumn();

    } elseif ($role === 'CUSTOMER') {

        $cid = current_customer_id($pdo) ?? 0;

        $st = $pdo->prepare(
            'SELECT COUNT(*) FROM pets WHERE customer_id = ?'
        );

        $st->execute([$cid]);

        $stats['Thú cưng của bạn'] = (int)$st->fetchColumn();

        $st = $pdo->prepare(
            'SELECT COUNT(*) FROM appointments WHERE customer_id = ?'
        );

        $st->execute([$cid]);

        $stats['Lịch hẹn của bạn'] = (int)$st->fetchColumn();

        $st = $pdo->prepare(
            'SELECT COUNT(*) FROM orders WHERE customer_id = ?'
        );

        $st->execute([$cid]);

        $stats['Đơn hàng của bạn'] = (int)$st->fetchColumn();

    } else {

        $branch = current_branch_id() ?? 0;

        foreach (
            [
                ['Lịch hẹn', 'appointments'],
                ['Tồn kho', 'inventories'],
                ['Đơn hàng', 'orders']
            ] as [$label, $table]
        ) {

            if ($table === 'inventories') {

                $st = $pdo->prepare(
                    'SELECT COUNT(*) FROM inventories WHERE branch_id = ?'
                );

            } else {

                $st = $pdo->prepare(
                    "SELECT COUNT(*) FROM {$table} WHERE branch_id = ?"
                );

            }

            $st->execute([$branch]);

            $stats[$label] = (int)$st->fetchColumn();
        }
    }

} catch (Throwable $e) {

    // Khong chan dashboard neu chua co du lieu thong ke

}

render_header('Tổng quan');

?>

<div class="welcome-banner">

    <div>

        <span class="eyebrow">PETSPA MANAGEMENT</span>

        <h1>
            Xin chào, <?= e($user['full_name']) ?>!
        </h1>

        <p>
            <?= e($card['description']) ?>
        </p>

    </div>

    <div class="welcome-paw">🐾</div>

</div>

<div class="stat-grid">

    <?php foreach ($stats as $label => $value): ?>

        <div class="stat-card">

            <span><?= e($label) ?></span>

            <strong><?= number_format($value) ?></strong>

        </div>

    <?php endforeach; ?>

</div>

<div class="section-heading left-heading">

    <div>

        <span class="eyebrow">WORKSPACE</span>

        <h2><?= e($card['title']) ?></h2>

    </div>

</div>

<div class="quick-grid">

    <?php foreach ($card['links'] as [$label, $target]): ?>

        <?php

        $href = $target === 'reports'
            ? url('modules/reports.php')
            : url('modules/index.php?m=' . $target);

        ?>

        <a class="quick-card" href="<?= e($href) ?>">

            <span class="quick-icon">↗</span>

            <strong><?= e($label) ?></strong>

            <small>Mở chức năng</small>

        </a>

    <?php endforeach; ?>

</div>

<div class="notice-box">

    <strong>Lưu ý về phạm vi dữ liệu</strong>

    <p>
        Hệ thống giới hạn chức năng theo vai trò.
        Nhân viên chi nhánh chỉ thao tác dữ liệu chi nhánh được gán;
        nhân viên Spa chỉ xem lịch được phân công;
        khách hàng chỉ xem dữ liệu gắn với tài khoản của mình.
    </p>

</div>

<?php render_footer(); ?>
