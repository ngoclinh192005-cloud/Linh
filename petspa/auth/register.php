

<?php

require_once __DIR__ . '/../config/bootstrap.php';

if (is_logged_in()) {
    redirect(url('dashboard.php'));
}

$error = '';

if (is_post()) {

    if (!verify_csrf()) {

        $error = 'Phiên làm việc không hợp lệ. Hãy tải lại trang.';

    } else {

        $fullName = trim((string)($_POST['full_name'] ?? ''));

        $phone = trim((string)($_POST['phone'] ?? ''));

        $email = trim((string)($_POST['email'] ?? ''));

        $username = trim((string)($_POST['username'] ?? ''));

        $password = (string)($_POST['password'] ?? '');

        $confirm = (string)($_POST['confirm_password'] ?? '');

        if (
            $fullName === ''
            || $phone === ''
            || $username === ''
            || $password === ''
        ) {

            $error = 'Vui lòng nhập đầy đủ họ tên, điện thoại, tên đăng nhập và mật khẩu.';

        } elseif (strlen($password) < 8) {

            $error = 'Mật khẩu cần ít nhất 8 ký tự.';

        } elseif ($password !== $confirm) {

            $error = 'Mật khẩu xác nhận không khớp.';

        } else {

            $check = $pdo->prepare("
                SELECT COUNT(*)
                FROM users
                WHERE username = ?
                OR (
                    email IS NOT NULL
                    AND email <> ''
                    AND email = ?
                )
            ");

            $check->execute([
                $username,
                $email
            ]);

            if ((int)$check->fetchColumn() > 0) {

                $error = 'Tên đăng nhập hoặc email đã được sử dụng.';

            } else {

                $roleId = $pdo->query("
                    SELECT id
                    FROM roles
                    WHERE role_code = 'CUSTOMER'
                    LIMIT 1
                ")->fetchColumn();

                if (!$roleId) {

                    $error = 'Chưa có vai trò CUSTOMER trong database.';

                } else {

                    try {

                        $pdo->beginTransaction();

                        $hash = password_hash(
                            $password,
                            PASSWORD_DEFAULT
                        );

                        $stmt = $pdo->prepare("
                            INSERT INTO users
                            (
                                role_id,
                                full_name,
                                username,
                                email,
                                phone,
                                password_hash,
                                status
                            )
                            VALUES (?, ?, ?, ?, ?, ?, 'active')
                        ");

                        $stmt->execute([
                            (int)$roleId,
                            $fullName,
                            $username,
                            $email !== '' ? $email : null,
                            $phone,
                            $hash
                        ]);

                        $userId = (int)$pdo->lastInsertId();

                        $customer = $pdo->prepare("
                            INSERT INTO customers
                            (user_id, full_name, phone, email)
                            VALUES (?, ?, ?, ?)
                        ");

                        $customer->execute([
                            $userId,
                            $fullName,
                            $phone,
                            $email !== '' ? $email : null
                        ]);

                        $pdo->commit();

                        flash(
                            'success',
                            'Đăng ký thành công. Bạn có thể đăng nhập PetSpa.'
                        );

                        redirect(url('auth/login.php'));

                    } catch (Throwable $e) {

                        if ($pdo->inTransaction()) {
                            $pdo->rollBack();
                        }

                        error_log('[PetSpa register] ' . $e->getMessage());

                        $error = 'Không thể tạo tài khoản. Hãy kiểm tra dữ liệu và thử lại.';
                    }
                }
            }
        }
    }
}

?>

<!doctype html>

<html lang="vi">

<head>

    <meta charset="utf-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Đăng ký khách hàng - PetSpa</title>

    <link
        rel="stylesheet"
        href="<?= e(url('assets/css/style.css')) ?>"
    >

</head>

<body class="login-body">

<div class="login-wrap">

    <section class="login-brand">

        <a class="brand brand-white" href="<?= e(url('/')) ?>">
            Pet<span>Spa</span>
        </a>

        <div>

            <span class="eyebrow light">
                PETSPA CUSTOMER
            </span>

            <h1>
                Tạo tài khoản<br>
                khách hàng
            </h1>

            <p>
                Quản lý hồ sơ thú cưng, đặt lịch Spa
                và theo dõi đơn mua hàng.
            </p>

        </div>

        <div class="big-paw">🐾</div>

    </section>

    <section class="login-card">

        <div class="eyebrow">
            THÀNH VIÊN PETSPA
        </div>

        <h2>Đăng ký</h2>

        <p class="muted">
            Điền thông tin để tạo tài khoản mới.
        </p>

        <?php if ($error): ?>

            <div class="alert alert-danger">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <form method="post" class="stack-form">

            <?= csrf_field() ?>

            <label>
                Họ và tên

                <input
                    name="full_name"
                    required
                    value="<?= e($_POST['full_name'] ?? '') ?>"
                >
            </label>

            <label>
                Số điện thoại

                <input
                    name="phone"
                    required
                    value="<?= e($_POST['phone'] ?? '') ?>"
                >
            </label>

            <label>
                Email (không bắt buộc)

                <input
                    type="email"
                    name="email"
                    value="<?= e($_POST['email'] ?? '') ?>"
                >
            </label>

            <label>
                Tên đăng nhập

                <input
                    name="username"
                    required
                    value="<?= e($_POST['username'] ?? '') ?>"
                >
            </label>

            <label>
                Mật khẩu

                <input
                    type="password"
                    name="password"
                    required
                    minlength="8"
                >
            </label>

            <label>
                Nhập lại mật khẩu

                <input
                    type="password"
                    name="confirm_password"
                    required
                    minlength="8"
                >
            </label>

            <button class="btn btn-primary btn-block" type="submit">
                Tạo tài khoản
            </button>

        </form>

        <a class="back-link" href="<?= e(url('auth/login.php')) ?>">
            Đã có tài khoản? Đăng nhập
        </a>

    </section>

</div>

</body>
</html>
