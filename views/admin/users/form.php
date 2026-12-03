<?php
$isEdit    = !empty($record);
$pageTitle = $isEdit ? 'Edit User' : 'New User';
$errors    = $_SESSION['_errors'] ?? [];
unset($_SESSION['_errors']);

$v = fn(string $k, $default = '') => $isEdit ? ($record[$k] ?? $default) : old($k, $default);

require VIEW_PATH . '/layouts/header.php';
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <h2 class="fw-bold text-primary mb-3"><?= $isEdit ? 'Edit User' : 'New User' ?></h2>

    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <?php foreach ($errors as $msgs): foreach ($msgs as $m): ?>
          <div>• <?= e($m) ?></div>
        <?php endforeach; endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post"
          action="<?= $isEdit ? url("admin/users/{$record['id']}/update") : url('admin/users') ?>"
          class="card border-0 shadow-sm p-4">
      <?= CSRF::field() ?>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Full name</label>
          <input type="text" name="full_name" class="form-control"
                 value="<?= e($v('full_name')) ?>" required>
        </div>
        <div class="col-md-6">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control"
                 value="<?= e($v('email')) ?>" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Phone</label>
          <input type="text" name="phone" class="form-control"
                 value="<?= e($v('phone')) ?>" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Role</label>
          <select name="role" class="form-select">
            <?php foreach (['student','driver','admin'] as $r): ?>
              <option value="<?= $r ?>" <?= $v('role', 'student') === $r ? 'selected' : '' ?>>
                <?= ucfirst($r) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4 d-flex align-items-end">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                   <?= $v('is_active', $isEdit ? 0 : 1) ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_active">Active account</label>
          </div>
        </div>

        <div class="col-12"><hr class="my-2"></div>

        <div class="col-md-6">
          <label class="form-label">
            Password <?= $isEdit ? '<span class="text-muted small">(leave blank to keep current)</span>' : '' ?>
          </label>
          <input type="password" name="password" class="form-control" minlength="8"
                 <?= $isEdit ? '' : 'required' ?>>
        </div>
        <div class="col-md-6">
          <label class="form-label">Confirm password</label>
          <input type="password" name="password_confirm" class="form-control" minlength="8"
                 <?= $isEdit ? '' : 'required' ?>>
        </div>
      </div>

      <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Create user' ?></button>
        <a href="<?= url('admin/users') ?>" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php
unset($_SESSION['_old']);
require VIEW_PATH . '/layouts/footer.php';
?>