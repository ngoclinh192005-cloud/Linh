
<?php
require_once __DIR__ . '/config/bootstrap.php';

if (is_logged_in()) {
    redirect(url('dashboard.php'));
}

$services = [];
$products = [];

try {
    $services = $pdo->query("
        SELECT service_name, base_price, duration_minutes
        FROM services
        WHERE status = 'active'
        ORDER BY id DESC
        LIMIT 3
    ")->fetchAll();

    $products = $pdo->query("
        SELECT product_name, sale_price
        FROM products
        WHERE status = 'active'
        ORDER BY id DESC
        LIMIT 3
    ")->fetchAll();

} catch (Throwable $e) {
    error_log($e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>PetSpa - Chăm sóc thú cưng</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet"
          href="<?= e(url('assets/css/style.css')) ?>">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            background: #fffdf7;
            color: #173f32;
            font-family: Arial, sans-serif;
            overflow-x: hidden;
        }

        .pet-header {
            width: 100%;
            background: #ffffff;
            padding: 18px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            box-shadow: 0 2px 12px rgba(0,0,0,.05);
        }

        .pet-logo {
            font-size: 30px;
            font-weight: 800;
            color: #174c38;
            text-decoration: none;
        }

        .pet-logo span {
            color: #49ad55;
        }

        .pet-nav {
            display: flex;
            align-items: center;
            gap: 28px;
            flex-wrap: wrap;
        }

        .pet-nav a {
            color: #244b3c;
            text-decoration: none;
            font-weight: 600;
        }

        .pet-nav a:hover {
            color: #49ad55;
        }

        .pet-login {
            background: #43a94d;
            color: white !important;
            padding: 12px 25px;
            border-radius: 30px;
        }

        .pet-banner {
            width: 100%;
            max-width: 1600px;
            margin: 0 auto;
            display: block;
        }

        .pet-banner img {
            width: 100%;
            height: auto;
            display: block;
        }

        .pet-section {
            max-width: 1250px;
            margin: auto;
            padding: 65px 25px;
        }

        .section-heading {
            text-align: center;
            margin-bottom: 35px;
        }

        .section-heading span {
            display: inline-block;
            background: #e4f4d5;
            color: #398b3f;
            border-radius: 30px;
            padding: 9px 22px;
            font-weight: bold;
            margin-bottom: 12px;
        }

        .section-heading h2 {
            font-size: 32px;
            font-weight: 800;
        }

        .section-heading p {
            color: #718078;
        }

        .feature-card,
        .sample-box {
            height: 100%;
            padding: 28px 22px;
            background: white;
            border-radius: 18px;
            box-shadow: 0 5px 22px rgba(30,70,45,.08);
            border: 1px solid #edf2e9;
        }

        .feature-icon {
            font-size: 38px;
            margin-bottom: 14px;
        }

        .feature-card h3 {
            font-size: 19px;
            font-weight: 700;
        }

        .feature-card p {
            color: #718078;
            margin-bottom: 0;
        }

        .sample-box h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .sample-line {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 14px 0;
            border-bottom: 1px solid #edf0e9;
        }

        .sample-line strong {
            color: #43a94d;
            white-space: nowrap;
        }

        .pet-footer {
            background: #174c38;
            color: white;
            text-align: center;
            padding: 25px;
        }

        @media(max-width: 768px) {
            .pet-header {
                flex-direction: column;
            }

            .pet-nav {
                justify-content: center;
                gap: 15px;
            }

            .section-heading h2 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>

<header class="pet-header">
    <a class="pet-logo" href="<?= e(url('/')) ?>">
        🐾 Pet<span>Spa</span>
    </a>

    <nav class="pet-nav">
        <a href="<?= e(url('/')) ?>">Trang chủ</a>
        <a href="#gioi-thieu">Giới thiệu</a>
        <a href="#nghiep-vu">Nghiệp vụ</a>
        <a href="<?= e(url('auth/register.php')) ?>">Đăng ký</a>
        <a class="pet-login" href="<?= e(url('auth/login.php')) ?>">
            Đăng nhập
        </a>
    </nav>
</header>

<main>

    <!-- ẢNH GIAO DIỆN PETSPA -->
    <section class="pet-banner" id="gioi-thieu">
        <img
            src="<?= e(url('assets/images/petspa-banner.png')) ?>"
            alt="Giao diện giới thiệu hệ thống PetSpa"
        >
    </section>

    <!-- CÁC PHÂN HỆ -->
    <section class="pet-section" id="nghiep-vu">

        <div class="section-heading">
            <span>CÁC PHÂN HỆ CHÍNH</span>
            <h2>Một nền tảng, nhiều nghiệp vụ</h2>
            <p>Quản lý tập trung hoạt động của chuỗi cửa hàng PetSpa.</p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">📅</div>
                    <h3>Đặt lịch Spa</h3>
                    <p>Tiếp nhận yêu cầu, xác nhận lịch và phân công nhân viên.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🐕</div>
                    <h3>Hồ sơ thú cưng</h3>
                    <p>Lưu thông tin thú cưng và lịch sử chăm sóc.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🛍️</div>
                    <h3>Bán sản phẩm</h3>
                    <p>Quản lý bán hàng tại quầy và đơn hàng trực tuyến.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">📦</div>
                    <h3>Quản lý kho</h3>
                    <p>Theo dõi nhập, xuất và tồn kho theo từng chi nhánh.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">🧾</div>
                    <h3>Hóa đơn và thanh toán</h3>
                    <p>Ghi nhận giao dịch sản phẩm và dịch vụ.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3>Báo cáo</h3>
                    <p>Tổng hợp hoạt động và doanh thu theo chi nhánh.</p>
                </div>
            </div>

        </div>
    </section>

    <!-- DỊCH VỤ VÀ SẢN PHẨM -->
    <section class="pet-section">

        <div class="section-heading">
            <span>KHÁM PHÁ PETSPA</span>
            <h2>Dịch vụ và sản phẩm nổi bật</h2>
        </div>

        <div class="row g-4">

            <div class="col-md-6">
                <div class="sample-box">
                    <h3>🐶 Dịch vụ Spa</h3>

                    <?php if (!$services): ?>
                        <p>Chưa có dịch vụ. Vui lòng quay lại sau.</p>
                    <?php else: ?>
                        <?php foreach ($services as $s): ?>
                            <div class="sample-line">
                                <span>
                                    <?= e($s['service_name']) ?>
                                    <small class="text-muted">
                                        (<?= (int)$s['duration_minutes'] ?> phút)
                                    </small>
                                </span>
                                <strong><?= money($s['base_price']) ?></strong>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-6">
                <div class="sample-box">
                    <h3>🛍️ Sản phẩm thú cưng</h3>

                    <?php if (!$products): ?>
                        <p>Chưa có sản phẩm. Vui lòng quay lại sau.</p>
                    <?php else: ?>
                        <?php foreach ($products as $p): ?>
                            <div class="sample-line">
                                <span><?= e($p['product_name']) ?></span>
                                <strong><?= money($p['sale_price']) ?></strong>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </section>

</main>

<footer class="pet-footer">
    © <?= date('Y') ?> PetSpa - Hệ thống quản lý Spa và cửa hàng thú cưng
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
