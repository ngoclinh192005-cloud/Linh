

<?php

require_once __DIR__ . '/../config/modules.php';

// Lay cau hinh module va kiem tra quyen
function get_module_config(string $key): array
{
    global $pdo;

    $modules = require __DIR__ . '/../config/modules.php';

    if (!isset($modules[$key])) {
        app_error('Chức năng không tồn tại.', 404);
    }

    $module = $modules[$key];

    if (!in_array(user_role(), $module['roles'], true)) {
        app_error('Bạn không có quyền sử dụng chức năng này.', 403);
    }

    return $module;
}

// Gioi han du lieu theo vai tro
function scope_for_module(string $key, string $alias = 't'): array
{
    global $pdo;

    $role = user_role();

    $user = current_user();

    $branchId = $user['branch_id'] ?? null;

    $userId = (int)($user['id'] ?? 0);

    $customerId = current_customer_id($pdo);

    // Quan tri vien va chu chuoi xem toan chuoi
    if (in_array($role, ['SYSTEM_ADMIN','CHAIN_OWNER'], true)) {
        return ['', []];
    }

    // Khach hang chi xem du lieu cua minh
    if ($role === 'CUSTOMER') {

        if (!$customerId) {
            return [' AND 1=0', []];
        }

        $map = [

            'pets' => [
                "{$alias}.customer_id = ?",
                [$customerId]
            ],

            'appointments' => [
                "{$alias}.customer_id = ?",
                [$customerId]
            ],

            'appointment_services' => [
                "{$alias}.appointment_id IN (
                    SELECT a.id FROM appointments a
                    WHERE a.customer_id = ?
                )",
                [$customerId]
            ],

            'service_records' => [
                "{$alias}.appointment_id IN (
                    SELECT a.id FROM appointments a
                    WHERE a.customer_id = ?
                )",
                [$customerId]
            ],

            'orders' => [
                "{$alias}.customer_id = ?",
                [$customerId]
            ],

            'order_items' => [
                "{$alias}.order_id IN (
                    SELECT o.id FROM orders o
                    WHERE o.customer_id = ?
                )",
                [$customerId]
            ],

            'invoices' => [
                "{$alias}.customer_id = ?",
                [$customerId]
            ],

            'invoice_items' => [
                "{$alias}.invoice_id IN (
                    SELECT i.id FROM invoices i
                    WHERE i.customer_id = ?
                )",
                [$customerId]
            ],

            'payments' => [
                "{$alias}.invoice_id IN (
                    SELECT i.id FROM invoices i
                    WHERE i.customer_id = ?
                )",
                [$customerId]
            ],

        ];

        return isset($map[$key])
            ? [' AND ' . $map[$key][0], $map[$key][1]]
            : [' AND 1=0', []];
    }

    // Nhan vien Spa chi xem lich duoc phan cong
    if ($role === 'SPA_STAFF') {

        $map = [

            'appointments' => [
                "{$alias}.assigned_staff_id = ?",
                [$userId]
            ],

            'service_records' => [
                "{$alias}.spa_staff_id = ?",
                [$userId]
            ],

            'pets' => [
                "{$alias}.id IN (
                    SELECT a.pet_id FROM appointments a
                    WHERE a.assigned_staff_id = ?
                )",
                [$userId]
            ],

            'appointment_services' => [
                "{$alias}.appointment_id IN (
                    SELECT a.id FROM appointments a
                    WHERE a.assigned_staff_id = ?
                )",
                [$userId]
            ],

        ];

        return isset($map[$key])
            ? [' AND ' . $map[$key][0], $map[$key][1]]
            : [' AND 1=0', []];
    }

    // Nhan vien chi xem du lieu chi nhanh minh
    if (!$branchId) {
        return [' AND 1=0', []];
    }

    $branchMap = [

        'users' => [
            "{$alias}.branch_id = ?",
            [$branchId]
        ],

        'appointments' => [
            "{$alias}.branch_id = ?",
            [$branchId]
        ],

        'appointment_services' => [
            "{$alias}.appointment_id IN (
                SELECT a.id FROM appointments a
                WHERE a.branch_id = ?
            )",
            [$branchId]
        ],

        'service_records' => [
            "{$alias}.appointment_id IN (
                SELECT a.id FROM appointments a
                WHERE a.branch_id = ?
            )",
            [$branchId]
        ],

        'inventories' => [
            "{$alias}.branch_id = ?",
            [$branchId]
        ],

        'inventory_transactions' => [
            "{$alias}.branch_id = ?",
            [$branchId]
        ],

        'orders' => [
            "{$alias}.branch_id = ?",
            [$branchId]
        ],

        'invoices' => [
            "{$alias}.branch_id = ?",
            [$branchId]
        ],

        'invoice_items' => [
            "{$alias}.invoice_id IN (
                SELECT i.id FROM invoices i
                WHERE i.branch_id = ?
            )",
            [$branchId]
        ],

        'payments' => [
            "{$alias}.invoice_id IN (
                SELECT i.id FROM invoices i
                WHERE i.branch_id = ?
            )",
            [$branchId]
        ],

        'financial_transactions' => [
            "{$alias}.branch_id = ?",
            [$branchId]
        ],

        'pets' => [
            "{$alias}.customer_id IN (
                SELECT a.customer_id FROM appointments a
                WHERE a.branch_id = ?
            )",
            [$branchId]
        ],

    ];

    if (isset($branchMap[$key])) {
        return [
            ' AND ' . $branchMap[$key][0],
            $branchMap[$key][1]
        ];
    }

    // Danh muc dung chung toan chuoi
    return ['', []];
}

// Kiem tra truong co duoc hien thi hay khong
function module_field_visible(array $field, string $role): bool
{
    if (
        !empty($field['hide_for_customer'])
        && $role === 'CUSTOMER'
    ) {
        return false;
    }

    if (
        !empty($field['only'])
        && !in_array($role, $field['only'], true)
    ) {
        return false;
    }

    return true;
}

// Lay danh sach lua chon cho cac truong lien ket
function relation_options(
    PDO $pdo,
    array $field,
    string $moduleKey
): array {

    $relationKey = $field['relation'] ?? '';

    $modules = require __DIR__ . '/../config/modules.php';

    $module = $modules[$moduleKey] ?? [];

    $rel = $module['relations'][$relationKey] ?? null;

    if (!$rel) {
        return [];
    }

    $table = $rel['table'];

    $value = $rel['value'];

    $label = $rel['label'];

    $where = [];

    $params = [];

    if (
        !empty($rel['where'])
        && $rel['where'] !== 'SPA_ONLY'
    ) {
        $where[] = $rel['where'];
    }

    $role = user_role();

    $user = current_user();

    if ($table === 'branches') {
        $where[] = "status = 'active'";
    }

    if ($table === 'roles' && $role === 'BRANCH_MANAGER') {
        $where[] = "role_code IN (
            'WAREHOUSE_ACCOUNTANT',
            'CASHIER',
            'RECEPTIONIST',
            'SPA_STAFF'
        )";
    }

    if ($table === 'customers' && $role === 'CUSTOMER') {
        $where[] = 'user_id = ?';
        $params[] = (int)$user['id'];
    }

    if ($table === 'pets' && $role === 'CUSTOMER') {
        $cid = current_customer_id($pdo);
        $where[] = 'customer_id = ?';
        $params[] = $cid ?? 0;
    }

    if ($table === 'orders' && $role === 'CUSTOMER') {
        $cid = current_customer_id($pdo);
        $where[] = 'customer_id = ?';
        $params[] = $cid ?? 0;
    }

    if ($table === 'invoices' && $role === 'CUSTOMER') {
        $cid = current_customer_id($pdo);
        $where[] = 'customer_id = ?';
        $params[] = $cid ?? 0;
    }

    if (
        $table === 'users'
        && isset($rel['where'])
        && $rel['where'] === 'SPA_ONLY'
    ) {
        $where[] = "role_id = (
            SELECT id FROM roles
            WHERE role_code='SPA_STAFF'
            LIMIT 1
        )";
    }

    if (
        $table === 'branches'
        && !is_global_manager()
        && current_branch_id()
    ) {
        if (user_role() !== 'CUSTOMER') {
            $where[] = 'id = ?';
            $params[] = current_branch_id();
        }
    }

    $sql = "SELECT {$value} AS v, {$label} AS l FROM {$table}";

    if ($where) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }

    $sql .= " ORDER BY {$label}";

    $stmt = $pdo->prepare($sql);

    $stmt->execute($params);

    return $stmt->fetchAll();
}

// Kiem tra module co chuc nang them/sua
function can_edit_module(array $module): bool
{
    return !empty($module['create'])
        || !empty($module['edit']);
}

// Lay mot ban ghi theo pham vi duoc phep
function module_row(
    PDO $pdo,
    string $key,
    array $module,
    int $id
): ?array {

    $scope = scope_for_module($key, 't');

    $sql = 'SELECT t.* FROM '
        . $module['table']
        . ' t WHERE t.id = ?'
        . $scope[0]
        . ' LIMIT 1';

    $stmt = $pdo->prepare($sql);

    $stmt->execute(
        array_merge([$id], $scope[1])
    );

    $row = $stmt->fetch();

    return $row ?: null;
}

// Ghi nhat ky hoat dong
function audit_log(
    PDO $pdo,
    string $action,
    string $detail
): void {

    if (!is_logged_in()) {
        return;
    }

    try {

        $stmt = $pdo->prepare(
            'INSERT INTO activity_logs
            (user_id, action_name, detail, ip_address)
            VALUES (?, ?, ?, ?)'
        );

        $stmt->execute([
            (int)current_user()['id'],
            $action,
            $detail,
            $_SERVER['REMOTE_ADDR'] ?? null
        ]);

    } catch (Throwable $e) {

        error_log('[PetSpa audit] ' . $e->getMessage());

    }
}
