

<?php

function render_header(string $title): void
{
    $user = current_user();

    $role = user_role();

    $menus = [

        [
            'label' => 'Tổng quan',
            'url' => url('dashboard.php'),
            'roles' => [
                'SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER',
                'WAREHOUSE_ACCOUNTANT','CASHIER',
                'RECEPTIONIST','SPA_STAFF','CUSTOMER'
            ]
        ],

        [
            'label' => 'Chi nhánh',
            'url' => url('modules/index.php?m=branches'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER']
        ],

        [
            'label' => 'Tài khoản / Nhân viên',
            'url' => url('modules/index.php?m=users'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER']
        ],

        [
            'label' => 'Khách hàng',
            'url' => url('modules/index.php?m=customers'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','CASHIER','RECEPTIONIST']
        ],

        [
            'label' => 'Thú cưng',
            'url' => url('modules/index.php?m=pets'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','CASHIER','RECEPTIONIST','SPA_STAFF','CUSTOMER']
        ],

        [
            'label' => 'Nhóm dịch vụ',
            'url' => url('modules/index.php?m=service_categories'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER']
        ],

        [
            'label' => 'Dịch vụ Spa',
            'url' => url('modules/index.php?m=services'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER']
        ],

        [
            'label' => 'Dịch vụ trong lịch hẹn',
            'url' => url('modules/index.php?m=appointment_services'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','RECEPTIONIST']
        ],

        [
            'label' => 'Lịch hẹn Spa',
            'url' => url('modules/index.php?m=appointments'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','RECEPTIONIST','SPA_STAFF','CUSTOMER']
        ],

        [
            'label' => 'Hồ sơ chăm sóc',
            'url' => url('modules/index.php?m=service_records'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','RECEPTIONIST','SPA_STAFF']
        ],

        [
            'label' => 'Nhóm sản phẩm',
            'url' => url('modules/index.php?m=product_categories'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER']
        ],

        [
            'label' => 'Sản phẩm',
            'url' => url('modules/index.php?m=products'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','WAREHOUSE_ACCOUNTANT','CASHIER']
        ],

        [
            'label' => 'Nhà cung cấp',
            'url' => url('modules/index.php?m=suppliers'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','WAREHOUSE_ACCOUNTANT']
        ],

        [
            'label' => 'Tồn kho',
            'url' => url('modules/index.php?m=inventories'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','WAREHOUSE_ACCOUNTANT']
        ],

        [
            'label' => 'Nhập / xuất kho',
            'url' => url('modules/index.php?m=inventory_transactions'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','WAREHOUSE_ACCOUNTANT']
        ],

        [
            'label' => 'Đơn hàng online',
            'url' => url('modules/index.php?m=orders'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','CASHIER','RECEPTIONIST','CUSTOMER']
        ],

        [
            'label' => 'Chi tiết đơn hàng',
            'url' => url('modules/index.php?m=order_items'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','CASHIER','RECEPTIONIST','CUSTOMER']
        ],

        [
            'label' => 'Hóa đơn',
            'url' => url('modules/index.php?m=invoices'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','CASHIER','CUSTOMER']
        ],

        [
            'label' => 'Chi tiết hóa đơn',
            'url' => url('modules/index.php?m=invoice_items'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','CASHIER']
        ],

        [
            'label' => 'Thanh toán',
            'url' => url('modules/index.php?m=payments'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','CASHIER']
        ],

        [
            'label' => 'Thu chi',
            'url' => url('modules/index.php?m=financial_transactions'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','WAREHOUSE_ACCOUNTANT']
        ],

        [
            'label' => 'Báo cáo',
            'url' => url('modules/reports.php'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER','BRANCH_MANAGER','WAREHOUSE_ACCOUNTANT']
        ],

        [
            'label' => 'Nhật ký',
            'url' => url('modules/index.php?m=activity_logs'),
            'roles' => ['SYSTEM_ADMIN','CHAIN_OWNER']
        ],

    ];

    $flash = pull_flash();

    ?>

    <!doctype html>

    <html lang="vi">

    <head>

        <meta charset="utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title><?= e($title) ?> - <?= e(APP_NAME) ?></title>

        <link
            rel="stylesheet"
            href="<?= e(url('assets/css/style.css')) ?>"
        >

    </head>

    <body>

    <header class="topbar">

        <a class="brand" href="<?= e(url('dashboard.php')) ?>">
            Pet<span>Spa</span>
        </a>

        <div class="top-user">

            <span>
                <?= e($user['full_name'] ?? 'Khách') ?>
                ·
                <?= e($user['role_name'] ?? '') ?>
            </span>

            <form
                method="post"
                action="<?= e(url('auth/logout.php')) ?>"
                class="inline-form"
            >

                <?= csrf_field() ?>

                <button class="btn btn-light btn-sm" type="submit">
                    Đăng xuất
                </button>

            </form>

        </div>

    </header>

    <div class="app-shell">

        <aside class="sidebar">

            <div class="side-label">MENU CHỨC NĂNG</div>

            <?php foreach ($menus as $item): ?>

                <?php if (in_array($role, $item['roles'], true)): ?>

                    <a
                        class="side-link"
                        href="<?= e($item['url']) ?>"
                    >
                        <?= e($item['label']) ?>
                    </a>

                <?php endif; ?>

            <?php endforeach; ?>

            <a class="side-link" href="<?= e(url('/')) ?>">
                Trang chủ
            </a>

        </aside>

        <main class="main-content">

            <?php if ($flash): ?>

                <div class="alert alert-<?= e($flash['type']) ?>">
                    <?= e($flash['message']) ?>
                </div>

            <?php endif; ?>

    <?php
}

function render_footer(): void
{
    ?>

        </main>

    </div>

    <footer class="footer">
        © <?= date('Y') ?> PetSpa · Hệ thống quản lý chuỗi Spa thú cưng
    </footer>

    </body>

    </html>

    <?php
}
