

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

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if (
    ($id && empty($module['edit']))
    || (!$id && empty($module['create']))
    || in_array(
        user_role(),
        $module['readonly_roles'] ?? [],
        true
    )
) {

    app_error(
        'Bạn chỉ được xem dữ liệu này, không được thêm hoặc sửa.',
        403
    );

}

$row = $id
    ? module_row($pdo, $key, $module, $id)
    : [];

if ($id && !$row) {

    app_error(
        'Không tìm thấy bản ghi hoặc bản ghi nằm ngoài phạm vi của bạn.',
        404
    );

}

$role = user_role();

render_header(
    ($id ? 'Sửa ' : 'Thêm ') . $module['title']
);

?>

<div class="page-heading">

    <div>

        <div class="eyebrow">
            QUẢN LÝ PETSPA
        </div>

        <h1>
            <?= $id ? 'Sửa' : 'Thêm' ?>
            <?= e($module['title']) ?>
        </h1>

    </div>

    <a
        class="btn btn-light"
        href="<?= e(url('modules/index.php?m=' . $key)) ?>"
    >
        ← Quay lại
    </a>

</div>

<div class="panel form-panel">

    <form
        method="post"
        action="<?= e(url('modules/save.php')) ?>"
        class="data-form"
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
            value="<?= (int)$id ?>"
        >

        <?php foreach ($module['fields'] as $name => $field): ?>

            <?php

            if (!module_field_visible($field, $role)) {
                continue;
            }

            if ($name === 'password' && $id) {
                $field['label'] = 'Mật khẩu (để trống nếu không đổi)';
            }

            $value = $row[$name] ?? '';

            if (($field['type'] ?? '') === 'datetime-local') {
                $value = date_value($value);
            }

            ?>

            <div class="form-field <?= ($field['type'] ?? '') === 'textarea' ? 'wide' : '' ?>">

                <label for="f_<?= e($name) ?>">

                    <?= e($field['label']) ?>

                    <?php if (!empty($field['required'])): ?>

                        <b>*</b>

                    <?php endif; ?>

                </label>

                <?php if (($field['type'] ?? '') === 'textarea'): ?>

                    <textarea
                        id="f_<?= e($name) ?>"
                        name="<?= e($name) ?>"
                        rows="3"
                        <?= !empty($field['required']) ? 'required' : '' ?>
                    ><?= e($value) ?></textarea>

                <?php elseif (($field['type'] ?? '') === 'select'): ?>

                    <select
                        id="f_<?= e($name) ?>"
                        name="<?= e($name) ?>"
                        <?= !empty($field['required']) ? 'required' : '' ?>
                    >

                        <option value="">-- Chọn --</option>

                        <?php foreach (($field['options'] ?? []) as $v => $label): ?>

                            <option
                                value="<?= e($v) ?>"
                                <?= (string)$value === (string)$v ? 'selected' : '' ?>
                            >
                                <?= e($label) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                <?php elseif (($field['type'] ?? '') === 'relation'): ?>

                    <select
                        id="f_<?= e($name) ?>"
                        name="<?= e($name) ?>"
                        <?= !empty($field['required']) ? 'required' : '' ?>
                    >

                        <option value="">-- Chọn --</option>

                        <?php foreach (relation_options($pdo, $field, $key) as $option): ?>

                            <option
                                value="<?= e($option['v']) ?>"
                                <?= (string)$value === (string)$option['v'] ? 'selected' : '' ?>
                            >
                                <?= e($option['l']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                <?php else: ?>

                    <input
                        id="f_<?= e($name) ?>"
                        name="<?= e($name) ?>"
                        type="<?= e($field['type'] ?? 'text') ?>"
                        value="<?= e($value) ?>"
                        <?= !empty($field['required']) ? 'required' : '' ?>
                        <?= isset($field['step'])
                            ? 'step="' . e($field['step']) . '"'
                            : '' ?>
                    >

                <?php endif; ?>

                <?php if (!empty($field['help'])): ?>

                    <small><?= e($field['help']) ?></small>

                <?php endif; ?>

            </div>

        <?php endforeach; ?>

        <div class="form-actions">

            <button class="btn btn-primary" type="submit">
                Lưu dữ liệu
            </button>

            <a
                class="btn btn-light"
                href="<?= e(url('modules/index.php?m=' . $key)) ?>"
            >
                Hủy
            </a>

        </div>

        <p class="form-hint">
            Các trường có dấu * là bắt buộc.
            Dữ liệu được lưu vào MySQL khi kết nối thành công.
        </p>

    </form>

</div>

<?php render_footer(); ?>
