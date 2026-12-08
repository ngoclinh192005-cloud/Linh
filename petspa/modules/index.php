

<?php

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../includes/module_helpers.php';
require_once __DIR__ . '/../includes/layout.php';

require_login();

$key = preg_replace(
    '/[^a-z_]/',
    '',
    (string)($_GET['m'] ?? '')
);

$module = get_module_config($key);

$scope = scope_for_module($key, 't');

$sql = 'SELECT t.* FROM '
    . $module['table']
    . ' t WHERE 1=1'
    . $scope[0]
    . ' ORDER BY t.id DESC LIMIT 200';

$stmt = $pdo->prepare($sql);

$stmt->execute($scope[1]);

$rows = $stmt->fetchAll();

// Chuyen ID lien ket thanh ten de hien thi
$relationMaps = [];

foreach (($module['relations'] ?? []) as $fieldName => $rel) {

    $q = $pdo->query("
        SELECT
            {$rel['value']} AS v,
            {$rel['label']} AS l
        FROM {$rel['table']}
    ");

    foreach ($q->fetchAll() as $option) {

        $relationMaps[$fieldName][(string)$option['v']]
            = $option['l'];

    }
}

render_header($module['title']);

?>

<div class="page-heading">

    <div>

        <div class="eyebrow">
            QUẢN LÝ PETSPA
        </div>

        <h1><?= e($module['title']) ?></h1>

        <p class="muted">
            Danh sách dữ liệu trong phạm vi tài khoản của bạn.
        </p>

    </div>

    <?php if (!empty($module['create'])): ?>

        <a
            class="btn btn-primary"
            href="<?= e(url('modules/form.php?m=' . $key)) ?>"
        >
            + Thêm mới
        </a>

    <?php endif; ?>

</div>

<div class="panel table-panel">

    <div class="table-toolbar">

        <strong><?= count($rows) ?> bản ghi</strong>

        <span class="muted">
            Tối đa 200 bản ghi mới nhất
        </span>

    </div>

    <div class="table-wrap">

        <table>

            <thead>

                <tr>

                    <th>#</th>

                    <?php foreach ($module['columns'] as $field => $label): ?>

                        <th><?= e($label) ?></th>

                    <?php endforeach; ?>

                    <th>Thao tác</th>

                </tr>

            </thead>

            <tbody>

                <?php if (!$rows): ?>

                    <tr>

                        <td
                            colspan="<?= count($module['columns']) + 2 ?>"
                            class="empty"
                        >
                            Chưa có dữ liệu.
                        </td>

                    </tr>

                <?php endif; ?>

                <?php foreach ($rows as $row): ?>

                    <tr>

                        <td><?= (int)$row['id'] ?></td>

                        <?php foreach ($module['columns'] as $field => $label): ?>

                            <?php

                            $value = $row[$field] ?? '';

                            if (isset($relationMaps[$field])) {

                                $value = $relationMaps[$field][(string)$value]
                                    ?? ('#' . $value);

                            }

                            if (in_array($field, [
                                'base_price',
                                'sale_price',
                                'cost_price',
                                'total_amount',
                                'subtotal',
                                'discount_amount',
                                'amount',
                                'unit_price',
                                'line_total'
                            ], true)) {

                                $value = money($value);

                            }

                            if (in_array($field, [
                                'status',
                                'payment_status',
                                'transaction_type',
                                'fulfillment_type',
                                'species',
                                'gender',
                                'item_type'
                            ], true)) {

                                $value = status_label((string)$value);

                            }

                            ?>

                            <td><?= e($value) ?></td>

                        <?php endforeach; ?>

                        <td class="actions">

                            <?php if (!empty($module['edit'])): ?>

                                <a
                                    class="btn btn-light btn-xs"
                                    href="<?= e(url(
                                        'modules/form.php?m='
                                        . $key
                                        . '&id='
                                        . (int)$row['id']
                                    )) ?>"
                                >
                                    Sửa
                                </a>

                            <?php endif; ?>

                            <?php if (!empty($module['delete'])): ?>

                                <form
                                    method="post"
                                    action="<?= e(url('modules/delete.php')) ?>"
                                    class="inline-form"
                                    onsubmit="return confirm('Bạn chắc chắn muốn xóa bản ghi này?')"
                                >

                                    <?= csrf_field() ?>

                                    <input
                                        type="hidden"
                                        name="m"
                                        value="<?= e($key) ?>"
                                    >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$row['id'] ?>"
                                    >

                                    <button
                                        class="btn btn-danger btn-xs"
                                        type="submit"
                                    >
                                        Xóa
                                    </button>

                                </form>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>

<?php render_footer(); ?>
