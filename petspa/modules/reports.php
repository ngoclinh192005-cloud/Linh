

<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/layout.php';

require_roles([
    'SYSTEM_ADMIN',
    'CHAIN_OWNER',
    'BRANCH_MANAGER',
    'WAREHOUSE_ACCOUNTANT'
]);

$role = user_role();

$branchId = current_branch_id();

$where = '';

$params = [];

if (!is_global_manager()) {

    $where = ' WHERE branch_id = ?';

    $params[] = $branchId;

}

// Thong ke hoa don va doanh thu
$invoiceStmt = $pdo->prepare("
    SELECT
        COUNT(*) AS total_invoices,
        COALESCE(SUM(total_amount), 0) AS revenue
    FROM invoices
    " . $where
);

$invoiceStmt->execute($params);

$invoiceStats = $invoiceStmt->fetch()
    ?: [
        'total_invoices' => 0,
        'revenue' => 0
    ];

// Thong ke lich hen
$apptSql = "
    SELECT
        status,
        COUNT(*) AS total
    FROM appointments
    " . $where . "
    GROUP BY status
";

$apptStmt = $pdo->prepare($apptSql);

$apptStmt->execute($params);

$appointmentStats = $apptStmt->fetchAll();

// Thong ke ton kho
$stockSql = "
    SELECT COALESCE(SUM(quantity), 0)
    FROM inventories
    " . $where;

$stockStmt = $pdo->prepare($stockSql);

$stockStmt->execute($params);

$stockQuantity = (float)$stockStmt->fetchColumn();

// San pham ban chay
if (is_global_manager()) {

    $topProducts = $pdo->query("
        SELECT
            p.product_name,
            COALESCE(SUM(oi.quantity), 0) AS sold
        FROM products p
        LEFT JOIN order_items oi ON oi.product_id = p.id
        GROUP BY p.id, p.product_name
        ORDER BY sold DESC
        LIMIT 5
    ")->fetchAll();

} else {

    $stTop = $pdo->prepare("
        SELECT
            p.product_name,
            COALESCE(SUM(oi.quantity), 0) AS sold
        FROM products p
        LEFT JOIN order_items oi ON oi.product_id = p.id
        LEFT JOIN orders o
            ON o.id = oi.order_id
            AND o.branch_id = ?
        GROUP BY p.id, p.product_name
        ORDER BY sold DESC
        LIMIT 5
    ");

    $stTop->execute([$branchId ?? 0]);

    $topProducts = $stTop->fetchAll();

}

render_header('Báo cáo');

?>

<div class="page-heading">

    <div>

        <div class="eyebrow">
            THỐNG KÊ VÀ BÁO CÁO
        </div>

        <h1>Báo cáo hoạt động</h1>

        <p class="muted">
            Số liệu tổng hợp từ hóa đơn, lịch hẹn và tồn kho.
        </p>

    </div>

</div>

<div class="stat-grid">

    <div class="stat-card">

        <span>Tổng hóa đơn</span>

        <strong>
            <?= number_format((int)$invoiceStats['total_invoices']) ?>
        </strong>

    </div>

    <div class="stat-card">

        <span>Doanh thu hóa đơn</span>

        <strong>
            <?= money($invoiceStats['revenue']) ?>
        </strong>

    </div>

    <div class="stat-card">

        <span>Tổng số lượng tồn kho</span>

        <strong>
            <?= number_format($stockQuantity, 2, ',', '.') ?>
        </strong>

    </div>

</div>

<div class="panel report-panel">

    <h2>Thống kê lịch hẹn theo trạng thái</h2>

    <div class="table-wrap">

        <table>

            <thead>

                <tr>
                    <th>Trạng thái</th>
                    <th>Số lịch</th>
                </tr>

            </thead>

            <tbody>

                <?php if (!$appointmentStats): ?>

                    <tr>
                        <td colspan="2" class="empty">
                            Chưa có dữ liệu lịch hẹn.
                        </td>
                    </tr>

                <?php endif; ?>

                <?php foreach ($appointmentStats as $r): ?>

                    <tr>

                        <td>
                            <?= e(status_label($r['status'])) ?>
                        </td>

                        <td>
                            <?= number_format((int)$r['total']) ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<div class="panel report-panel">

    <h2>Sản phẩm có số lượng bán cao</h2>

    <div class="table-wrap">

        <table>

            <thead>

                <tr>
                    <th>Sản phẩm</th>
                    <th>Số lượng trên đơn</th>
                </tr>

            </thead>

            <tbody>

                <?php if (!$topProducts): ?>

                    <tr>
                        <td colspan="2" class="empty">
                            Chưa có dữ liệu sản phẩm.
                        </td>
                    </tr>

                <?php endif; ?>

                <?php foreach ($topProducts as $r): ?>

                    <tr>

                        <td><?= e($r['product_name']) ?></td>

                        <td>
                            <?= number_format((float)$r['sold'], 2, ',', '.') ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<?php render_footer(); ?>
