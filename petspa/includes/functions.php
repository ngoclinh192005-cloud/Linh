
<?php

// 1. Ma hoa du lieu khi hien thi HTML
function e($value): string
{
    return htmlspecialchars(
        (string)($value ?? ''),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}

// 2. Tao duong dan website
function url(string $path = ''): string
{
    return rtrim(BASE_URL, '/')
        . ($path === '' ? '/' : '/' . ltrim($path, '/'));
}

// 3. Chuyen trang
function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

// 4. Tao ma CSRF
function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

// 5. Tao input CSRF cho form
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="'
        . e(csrf_token()) . '">';
}

// 6. Kiem tra ma CSRF
function verify_csrf(): bool
{
    $token = $_POST['_csrf'] ?? '';

    return is_string($token)
        && isset($_SESSION['_csrf'])
        && hash_equals($_SESSION['_csrf'], $token);
}

// 7. Luu thong bao
function flash(string $type, string $message): void
{
    $_SESSION['_flash'] = [
        'type' => $type,
        'message' => $message
    ];
}

// 8. Lay va xoa thong bao
function pull_flash(): ?array
{
    $value = $_SESSION['_flash'] ?? null;

    unset($_SESSION['_flash']);

    return is_array($value) ? $value : null;
}

// 9. Dinh dang tien VND
function money($value): string
{
    return number_format(
        (float)($value ?? 0),
        0,
        ',',
        '.'
    ) . ' đ';
}

// 10. Chuyen datetime sang dinh dang input datetime-local
function date_value(?string $value): string
{
    if (empty($value)) {
        return '';
    }

    $timestamp = strtotime($value);

    return $timestamp !== false
        ? date('Y-m-d\TH:i', $timestamp)
        : '';
}

// 11. Chuyen ma trang thai sang tieng Viet
function status_label(?string $status): string
{
    $labels = [
        // Tai khoan
        'active' => 'Hoạt động',
        'inactive' => 'Ngừng hoạt động',
        'locked' => 'Đã khóa',

        // Lich hen
        'pending' => 'Chờ xác nhận',
        'confirmed' => 'Đã xác nhận',
        'rejected' => 'Từ chối',

        // Quy trinh Spa
        'checked_in' => 'Đã tiếp nhận',
        'in_progress' => 'Đang thực hiện',
        'completed' => 'Hoàn thành',
        'cancelled' => 'Đã hủy',
        'no_show' => 'Không đến',

        // Don hang
        'preparing' => 'Đang chuẩn bị',
        'ready_for_pickup' => 'Chờ nhận tại cửa hàng',
        'shipping' => 'Đang giao',
        'delivered' => 'Đã giao hàng',

        // Hoa don
        'draft' => 'Nháp',
        'issued' => 'Đã phát hành',
        'unpaid' => 'Chưa thanh toán',
        'partial' => 'Thanh toán một phần',
        'paid' => 'Đã thanh toán',
        'refunded' => 'Đã hoàn tiền',

        // Thu chi
        'income' => 'Thu',
        'expense' => 'Chi',

        // Kho hang
        'IN' => 'Nhập kho',
        'OUT' => 'Xuất kho',
        'ADJUST' => 'Điều chỉnh',
        'TRANSFER_IN' => 'Nhận điều chuyển',
        'TRANSFER_OUT' => 'Xuất điều chuyển',

        // Giao nhan
        'delivery' => 'Giao hàng',
        'pickup' => 'Nhận tại cửa hàng',

        // Thu cung
        'dog' => 'Chó',
        'cat' => 'Mèo',
        'other' => 'Khác',
        'male' => 'Đực',
        'female' => 'Cái',
        'unknown' => 'Chưa rõ',

        // Loai mat hang
        'service' => 'Dịch vụ',
        'product' => 'Sản phẩm',

        // Thanh toan
        'cash' => 'Tiền mặt',
        'bank_transfer' => 'Chuyển khoản',
    ];

    return $labels[$status ?? ''] ?? (string)($status ?? '');
}

// 12. Kiem tra phuong thuc POST
function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

// 13. Hien thi trang loi
function app_error(string $message, int $code = 400): never
{
    http_response_code($code);

    echo '<!DOCTYPE html>';
    echo '<html lang="vi">';
    echo '<head>';
    echo '<meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1">';
    echo '<title>PetSpa - Thông báo</title>';
    echo '</head>';

    echo '<body style="font-family:Arial,sans-serif;padding:32px;background:#f7faf8">';

    echo '<div style="max-width:720px;margin:auto;background:white;padding:28px;border-radius:14px">';

    echo '<h2>Không thể thực hiện yêu cầu</h2>';
    echo '<p>' . e($message) . '</p>';

    echo '<p><a href="' . e(url('')) . '">Quay lại trang chủ</a></p>';

    echo '</div>';
    echo '</body>';
    echo '</html>';

    exit;
}
