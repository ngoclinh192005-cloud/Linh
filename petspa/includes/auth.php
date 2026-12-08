
<?php

// 1. Lay tai khoan dang dang nhap
function current_user(): ?array
{
    $user = $_SESSION['user'] ?? null;

    return is_array($user) ? $user : null;
}

// 2. Kiem tra dang nhap
function is_logged_in(): bool
{
    return current_user() !== null;
}

// 3. Bat buoc dang nhap
function require_login(): void
{
    if (!is_logged_in()) {
        flash(
            'warning',
            'Bạn cần đăng nhập để sử dụng chức năng này.'
        );

        redirect(url('auth/login.php'));
    }
}

// 4. Lay ma vai tro
function user_role(): string
{
    return (string)(current_user()['role_code'] ?? '');
}

// 5. Kiem tra quan ly toan chuoi
function is_global_manager(): bool
{
    return in_array(
        user_role(),
        ['SYSTEM_ADMIN', 'CHAIN_OWNER'],
        true
    );
}

// 6. Kiem tra quyen truy cap
function require_roles(array $roles): void
{
    require_login();

    if (!in_array(user_role(), $roles, true)) {
        app_error(
            'Tài khoản của bạn không có quyền truy cập chức năng này.',
            403
        );
    }
}

// 7. Lay ma chi nhanh hien tai
function current_branch_id(): ?int
{
    $id = current_user()['branch_id'] ?? null;

    return $id !== null ? (int)$id : null;
}

// 8. Lay ma khach hang theo tai khoan
function current_customer_id(PDO $pdo): ?int
{
    static $cache = [];

    $user = current_user();

    if (!$user || user_role() !== 'CUSTOMER') {
        return null;
    }

    $userId = (int)($user['id'] ?? 0);

    if ($userId <= 0) {
        return null;
    }

    if (array_key_exists($userId, $cache)) {
        return $cache[$userId];
    }

    $stmt = $pdo->prepare(
        'SELECT id
         FROM customers
         WHERE user_id = ?
         LIMIT 1'
    );

    $stmt->execute([$userId]);

    $value = $stmt->fetchColumn();

    $cache[$userId] = $value !== false
        ? (int)$value
        : null;

    return $cache[$userId];
}
