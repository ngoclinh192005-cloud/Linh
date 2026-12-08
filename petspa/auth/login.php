
<?php
require_once __DIR__ . '/../config/bootstrap.php';

if (is_logged_in()) {
    redirect(url('dashboard.php'));
}

$error = pull_flash('error');
$success = pull_flash('success');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        flash('error', 'Vui lòng nhập đầy đủ tài khoản và mật khẩu.');
        redirect(url('auth/login.php'));
    }

    try {
        $stmt = $pdo->prepare("
            SELECT u.id, u.role_id, u.branch_id, u.full_name,
                   u.username, u.password_hash, u.status,
                   r.role_code, r.role_name
            FROM users u
            INNER JOIN roles r ON r.id = u.role_id
            WHERE u.username = :username
            LIMIT 1
        ");

        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        if (
            !$user ||
            !password_verify($password, $user['password_hash']) ||
            $user['status'] !== 'active'
        ) {
            flash('error', 'Tài khoản hoặc mật khẩu không chính xác.');
            redirect(url('auth/login.php'));
        }

        session_regenerate_id(true);

        $_SESSION['user'] = [
            'id' => $user['id'],
            'role_id' => $user['role_id'],
            'branch_id' => $user['branch_id'],
            'full_name' => $user['full_name'],
            'username' => $user['username'],
            'role_code' => $user['role_code'],
            'role_name' => $user['role_name']
        ];

        $update = $pdo->prepare("
            UPDATE users
            SET last_login_at = NOW()
            WHERE id = ?
        ");
        $update->execute([$user['id']]);

        redirect(url('dashboard.php'));

    } catch (Throwable $e) {
        error_log('[PetSpa Login] ' . $e->getMessage());
        $error = 'Có lỗi khi đăng nhập. Vui lòng thử lại.';
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đăng nhập - PetSpa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: #f3f8ed;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            font-family: Arial, sans-serif;
        }

        .login-wrapper {
            width: 100%;
            max-width: 950px;
            min-height: 550px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(30,70,45,.12);
        }

        .login-intro {
            background: linear-gradient(145deg, #1c6847, #55b75a);
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-intro h1 {
            font-size: 36px;
            font-weight: 800;
            margin: 25px 0 15px;
        }

        .login-intro p {
            line-height: 1.8;
            color: #efffed;
        }

        .paw {
            font-size: 65px;
        }

        .login-form {
            padding: 60px 45px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h2 {
            color: #174c38;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .login-form .form-control {
            padding: 13px 15px;
            border-radius: 10px;
        }

        .login-button {
            width: 100%;
            padding: 13px;
            border: 0;
            border-radius: 10px;
            background: #43a94d;
            color: white;
            font-weight: bold;
        }

        .login-button:hover {
            background: #328d3e;
        }

        .back-home {
            color: #398b45;
            text-decoration: none;
            text-align: center;
            margin-top: 22px;
        }

        @media(max-width: 700px) {
            .login-wrapper {
                grid-template-columns: 1fr;
            }

            .login-intro {
                padding: 30px;
            }

            .login-intro h1 {
                font-size: 28px;
            }

            .login-form {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-wrapper">

    <section class="login-intro">
        <div class="paw">🐾</div>
        <h1>Chào mừng đến với PetSpa</h1>
        <p>
            Hệ thống quản lý chuỗi Spa thú cưng,
            dịch vụ chăm sóc, khách hàng và cửa hàng sản phẩm.
        </p>
        <strong>Chăm sóc yêu thương mỗi ngày ❤️</strong>
    </section>

    <section class="login-form">
        <h2>Đăng nhập</h2>
        <p class="text-muted mb-4">Đăng nhập để tiếp tục sử dụng hệ thống.</p>

        <?php if ($error): ?>
            <div class="alert alert-danger">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success">
                <?= e($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Tên đăng nhập</label>
                <input
                    type="text"
                    name="username"
                    class="form-control"
                    placeholder="Nhập tên đăng nhập"
                    required
                >
            </div>

            <div class="mb-4">
                <label class="form-label">Mật khẩu</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Nhập mật khẩu"
                    required
                >
            </div>

            <button type="submit" class="login-button">
                Đăng nhập
            </button>
        </form>

        <a class="back-home" href="<?= e(url('/')) ?>">
            ← Quay lại trang chủ
        </a>
    </section>

</div>

</body>
</html>
