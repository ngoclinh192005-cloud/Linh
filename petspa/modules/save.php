

<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/module_helpers.php';

require_login();

if (!is_post() || !verify_csrf()) {

    app_error(
        'Yêu cầu không hợp lệ. Hãy tải lại trang và thử lại.',
        400
    );

}

$key = preg_replace(
    '/[^a-z_]/',
    '',
    (string)($_POST['m'] ?? '')
);

$module = get_module_config($key);

if (
    in_array(
        user_role(),
        $module['readonly_roles'] ?? [],
        true
    )
) {

    app_error('Bạn chỉ được xem dữ liệu này.', 403);

}

if (
    user_role() === 'CUSTOMER'
    && in_array($key, ['payments', 'invoice_items'], true)
) {

    app_error(
        'Khách hàng chỉ được xem thông tin hóa đơn và thanh toán của mình.',
        403
    );

}

$id = (int)($_POST['id'] ?? 0);

if ($id && empty($module['edit'])) {
    app_error('Bạn không có quyền sửa dữ liệu này.', 403);
}

if (!$id && empty($module['create'])) {
    app_error('Bạn không có quyền thêm dữ liệu.', 403);
}

$existing = $id
    ? module_row($pdo, $key, $module, $id)
    : null;

if ($id && !$existing) {
    app_error('Không tìm thấy bản ghi hoặc bản ghi nằm ngoài phạm vi của bạn.', 404);
}

// Lay du lieu tu form
$data = [];

foreach ($module['fields'] as $name => $field) {

    if (!module_field_visible($field, user_role())) {
        continue;
    }

    if ($name === 'password') {
        continue;
    }

    $value = $_POST[$name] ?? null;

    if (is_string($value)) {
        $value = trim($value);
    }

    if (
        ($field['type'] ?? '') === 'datetime-local'
        && $value !== null
        && $value !== ''
    ) {

        $value = str_replace('T', ' ', $value)
            . (strlen($value) === 16 ? ':00' : '');

    }

    if ($value === '') {
        $value = null;
    }

    if (!empty($field['required']) && $value === null) {
        app_error('Vui lòng nhập trường: ' . $field['label']);
    }

    if (
        $value !== null
        && ($field['type'] ?? '') === 'number'
        && !is_numeric($value)
    ) {

        app_error(
            'Trường ' . $field['label'] . ' phải là số.'
        );

    }

    $data[$name] = $value;
}

// Xu ly du lieu cua khach hang
if (user_role() === 'CUSTOMER') {

    $customerId = current_customer_id($pdo);

    if (!$customerId) {
        app_error('Tài khoản khách hàng chưa có hồ sơ khách hàng. Hãy liên hệ quản trị viên.');
    }

    if (in_array($key, ['pets', 'appointments', 'orders'], true)) {
        $data['customer_id'] = $customerId;
    }

    if ($key === 'appointments') {

        $data['created_by'] = (int)current_user()['id'];

        $data['status'] = 'pending';

    }

    if ($key === 'orders') {
        $data['status'] = 'pending';
    }

}

// Nhan vien chi nhanh bi gioi han chi nhanh cua minh
if (!is_global_manager() && current_branch_id()) {

    if (array_key_exists('branch_id', $data)) {
        $data['branch_id'] = current_branch_id();
    }

}

if (
    $key === 'users'
    && !is_global_manager()
    && current_branch_id()
) {

    $data['branch_id'] = current_branch_id();

}

// Xu ly lich hen Spa
if ($key === 'appointments') {

    if (
        user_role() === 'CUSTOMER'
        && !empty($data['pet_id'])
    ) {

        $checkPet = $pdo->prepare(
            'SELECT COUNT(*) FROM pets WHERE id = ? AND customer_id = ?'
        );

        $checkPet->execute([
            (int)$data['pet_id'],
            current_customer_id($pdo) ?? 0
        ]);

        if ((int)$checkPet->fetchColumn() !== 1) {

            app_error(
                'Thú cưng được chọn không thuộc tài khoản của bạn.',
                403
            );

        }

    }

    if (empty($data['appointment_code']) && !$id) {

        $data['appointment_code'] =
            'SPA-' . date('YmdHis') . random_int(10, 99);

    }

    if (
        !empty($data['start_at'])
        && !empty($data['end_at'])
        && strtotime($data['end_at']) <= strtotime($data['start_at'])
    ) {

        app_error('Thời gian kết thúc phải sau thời gian bắt đầu.');

    }

    if (
        !empty($data['assigned_staff_id'])
        && !empty($data['start_at'])
        && !empty($data['end_at'])
    ) {

        $check = $pdo->prepare("
            SELECT COUNT(*)
            FROM appointments
            WHERE assigned_staff_id = ?
            AND status NOT IN ('cancelled','rejected','completed')
            AND start_at < ?
            AND end_at > ?
            AND id <> ?
        ");

        $check->execute([
            (int)$data['assigned_staff_id'],
            $data['end_at'],
            $data['start_at'],
            $id
        ]);

        if ((int)$check->fetchColumn() > 0) {

            app_error(
                'Nhân viên Spa đã có lịch trùng trong khoảng thời gian này.'
            );

        }

    }

}

// Tao ma don hang neu chua co
if ($key === 'orders' && !$id && empty($data['order_code'])) {

    $data['order_code'] =
        'ORD-' . date('YmdHis') . random_int(10, 99);

}

// Xu ly chi tiet don hang
if ($key === 'order_items' && !$id) {

    $orderId = (int)($data['order_id'] ?? 0);

    if (user_role() === 'CUSTOMER') {

        $checkOrder = $pdo->prepare(
            'SELECT COUNT(*) FROM orders WHERE id = ? AND customer_id = ?'
        );

        $checkOrder->execute([
            $orderId,
            current_customer_id($pdo) ?? 0
        ]);

        if ((int)$checkOrder->fetchColumn() !== 1) {

            app_error(
                'Đơn hàng không thuộc tài khoản của bạn.',
                403
            );

        }

    }

    $pstmt = $pdo->prepare("
        SELECT product_name, sale_price
        FROM products
        WHERE id = ?
        AND status = 'active'
    ");

    $pstmt->execute([
        (int)($data['product_id'] ?? 0)
    ]);

    $product = $pstmt->fetch();

    if (!$product) {
        app_error('Không tìm thấy sản phẩm đang kinh doanh.');
    }

    $data['product_name_snapshot'] = $product['product_name'];

    $data['unit_price'] = (float)$product['sale_price'];

    if (isset($data['quantity'])) {

        $data['line_total'] =
            (float)$data['quantity']
            * (float)$data['unit_price'];

    }

}

// Tinh thanh tien hoa don
if (
    $key === 'invoice_items'
    && isset($data['quantity'], $data['unit_price'])
) {

    $data['line_total'] =
        (float)$data['quantity']
        * (float)$data['unit_price'];

}

// Bam mat khau khi tao tai khoan nhan vien
if ($key === 'users') {

    $password = (string)($_POST['password'] ?? '');

    if (!$id && $password === '') {
        app_error('Vui lòng nhập mật khẩu cho tài khoản mới.');
    }

    if ($password !== '') {

        if (strlen($password) < 8) {
            app_error('Mật khẩu cần ít nhất 8 ký tự.');
        }

        $data['password_hash'] =
            password_hash($password, PASSWORD_DEFAULT);

    }

    if (!$id && empty($data['status'])) {
        $data['status'] = 'active';
    }

}

// Xu ly nhap xuat kho
if ($key === 'inventory_transactions') {

    $branchId = (int)($data['branch_id'] ?? 0);

    $productId = (int)($data['product_id'] ?? 0);

    $type = (string)($data['transaction_type'] ?? '');

    $qty = (float)($data['quantity'] ?? 0);

    if ($qty <= 0) {
        app_error('Số lượng giao dịch phải lớn hơn 0.');
    }

    if (!in_array($type, ['IN', 'OUT', 'ADJUST'], true)) {
        app_error('Loại giao dịch không hợp lệ.');
    }

    $pdo->beginTransaction();

    try {

        $lock = $pdo->prepare("
            SELECT id, quantity
            FROM inventories
            WHERE branch_id = ?
            AND product_id = ?
            FOR UPDATE
        ");

        $lock->execute([
            $branchId,
            $productId
        ]);

        $inv = $lock->fetch();

        $currentQty = $inv
            ? (float)$inv['quantity']
            : 0.0;

        if ($type === 'OUT' && $qty > $currentQty) {

            throw new RuntimeException(
                'Số lượng xuất vượt quá tồn kho hiện tại.'
            );

        }

        if ($type === 'ADJUST') {

            $newQty = $qty;

            $qty = abs($newQty - $currentQty);

        } else {

            $newQty = $type === 'IN'
                ? $currentQty + $qty
                : $currentQty - $qty;

        }

        if ($inv) {

            $up = $pdo->prepare(
                'UPDATE inventories SET quantity = ? WHERE id = ?'
            );

            $up->execute([
                $newQty,
                $inv['id']
            ]);

        } else {

            $ins = $pdo->prepare("
                INSERT INTO inventories
                (branch_id, product_id, quantity)
                VALUES (?, ?, ?)
            ");

            $ins->execute([
                $branchId,
                $productId,
                $newQty
            ]);

        }

        $insTxn = $pdo->prepare("
            INSERT INTO inventory_transactions
            (
                branch_id,
                product_id,
                transaction_type,
                quantity,
                reference_code,
                note,
                created_by
            )
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $insTxn->execute([
            $branchId,
            $productId,
            $type,
            $qty,
            $data['reference_code'] ?? null,
            $data['note'] ?? null,
            (int)current_user()['id']
        ]);

        $pdo->commit();

    } catch (Throwable $e) {

        $pdo->rollBack();

        app_error($e->getMessage());

    }

    audit_log(
        $pdo,
        'INVENTORY_' . $type,
        'Thay đổi tồn kho sản phẩm #'
        . $productId
        . ', số lượng '
        . $qty
    );

    flash(
        'success',
        'Đã ghi nhận giao dịch kho và cập nhật tồn kho.'
    );

    redirect(url('modules/index.php?m=inventory_transactions'));

}

// Tu dong gan nguoi tao giao dich
if ($key === 'financial_transactions' && !$id) {

    $data['created_by'] = (int)current_user()['id'];

}

if ($key === 'invoices' && !$id) {

    $data['cashier_id'] = (int)current_user()['id'];

    $data['issued_at'] = date('Y-m-d H:i:s');

}

// Them hoac cap nhat du lieu
try {

    if ($id) {

        if (!$data) {
            app_error('Không có trường dữ liệu hợp lệ để cập nhật.');
        }

        $sets = [];

        foreach (array_keys($data) as $column) {

            $sets[] = $column . ' = :' . $column;

        }

        $data['__id'] = $id;

        $sql = 'UPDATE '
            . $module['table']
            . ' SET '
            . implode(', ', $sets)
            . ' WHERE id = :__id';

        $stmt = $pdo->prepare($sql);

        $stmt->execute($data);

        // Cap nhat tong tien hoa don
        if ($key === 'invoice_items') {

            $invoiceId = (int)$data['invoice_id'];

            $sum = $pdo->prepare(
                'SELECT COALESCE(SUM(line_total),0)
                 FROM invoice_items
                 WHERE invoice_id = ?'
            );

            $sum->execute([$invoiceId]);

            $total = (float)$sum->fetchColumn();

            $pdo->prepare("
                UPDATE invoices
                SET subtotal = ?, total_amount = ?
                WHERE id = ?
            ")->execute([
                $total,
                $total,
                $invoiceId
            ]);

        }

        audit_log(
            $pdo,
            'UPDATE_' . strtoupper($key),
            'Cập nhật bản ghi #' . $id . ' trong ' . $key
        );

        flash(
            'success',
            'Đã cập nhật dữ liệu thành công.'
        );

    } else {

        if (!$data) {
            app_error('Không có dữ liệu để lưu.');
        }

        $columns = array_keys($data);

        $placeholders = array_map(
            fn($c) => ':' . $c,
            $columns
        );

        $sql = 'INSERT INTO '
            . $module['table']
            . ' ('
            . implode(', ', $columns)
            . ') VALUES ('
            . implode(', ', $placeholders)
            . ')';

        $stmt = $pdo->prepare($sql);

        $stmt->execute($data);

        // Cap nhat tong tien don hang
        if ($key === 'order_items') {

            $orderId = (int)$data['order_id'];

            $sum = $pdo->prepare("
                SELECT COALESCE(SUM(line_total),0)
                FROM order_items
                WHERE order_id = ?
            ");

            $sum->execute([$orderId]);

            $total = (float)$sum->fetchColumn();

            $upd = $pdo->prepare("
                UPDATE orders
                SET subtotal = ?, total_amount = ?
                WHERE id = ?
            ");

            $upd->execute([
                $total,
                $total,
                $orderId
            ]);

        }

        // Cap nhat tong tien hoa don
        if ($key === 'invoice_items') {

            $invoiceId = (int)$data['invoice_id'];

            $sum = $pdo->prepare("
                SELECT COALESCE(SUM(line_total),0)
                FROM invoice_items
                WHERE invoice_id = ?
            ");

            $sum->execute([$invoiceId]);

            $total = (float)$sum->fetchColumn();

            $upd = $pdo->prepare("
                UPDATE invoices
                SET subtotal = ?, total_amount = ?
                WHERE id = ?
            ");

            $upd->execute([
                $total,
                $total,
                $invoiceId
            ]);

        }

        // Cap nhat trang thai thanh toan
        if ($key === 'payments') {

            $invoiceId = (int)$data['invoice_id'];

            $sum = $pdo->prepare("
                SELECT COALESCE(SUM(amount),0)
                FROM payments
                WHERE invoice_id = ?
                AND payment_status = 'paid'
            ");

            $sum->execute([$invoiceId]);

            $paid = (float)$sum->fetchColumn();

            $inv = $pdo->prepare(
                'SELECT total_amount FROM invoices WHERE id = ?'
            );

            $inv->execute([$invoiceId]);

            $invoiceTotal = (float)$inv->fetchColumn();

            $payStatus = $paid <= 0
                ? 'unpaid'
                : ($paid >= $invoiceTotal ? 'paid' : 'partial');

            $pdo->prepare("
                UPDATE invoices
                SET payment_status = ?
                WHERE id = ?
            ")->execute([
                $payStatus,
                $invoiceId
            ]);

        }

        audit_log(
            $pdo,
            'CREATE_' . strtoupper($key),
            'Tạo bản ghi mới trong ' . $key
        );

        flash(
            'success',
            'Đã thêm dữ liệu thành công.'
        );

    }

} catch (PDOException $e) {

    error_log('[PetSpa save] ' . $e->getMessage());

    $message = 'Không lưu được dữ liệu. Có thể mã đã tồn tại hoặc dữ liệu liên quan không hợp lệ.';

    if (APP_DEBUG) {
        $message .= ' Chi tiết: ' . $e->getMessage();
    }

    app_error($message);

}

redirect(url('modules/index.php?m=' . $key));
