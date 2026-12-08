

<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/module_helpers.php';

require_login();

if (!is_post() || !verify_csrf()) {
    app_error('Yêu cầu không hợp lệ.', 400);
}

$key = preg_replace(
    '/[^a-z_]/',
    '',
    (string)($_POST['m'] ?? '')
);

$module = get_module_config($key);

if (empty($module['delete'])) {
    app_error('Chức năng này không cho phép xóa.', 403);
}

$id = (int)($_POST['id'] ?? 0);

$row = module_row($pdo, $key, $module, $id);

if (!$row) {
    app_error('Không tìm thấy bản ghi hoặc ngoài phạm vi truy cập.', 404);
}

try {

    $stmt = $pdo->prepare(
        'DELETE FROM ' . $module['table'] . ' WHERE id = ?'
    );

    $stmt->execute([$id]);

    audit_log(
        $pdo,
        'DELETE_' . strtoupper($key),
        'Xóa bản ghi #' . $id . ' trong ' . $key
    );

    flash('success', 'Đã xóa dữ liệu.');

} catch (PDOException $e) {

    error_log('[PetSpa delete] ' . $e->getMessage());

    flash(
        'danger',
        'Không thể xóa vì dữ liệu đang được sử dụng ở nghiệp vụ khác. Hãy chuyển trạng thái sang ngừng hoạt động nếu phù hợp.'
    );

}

redirect(url('modules/index.php?m=' . $key));
