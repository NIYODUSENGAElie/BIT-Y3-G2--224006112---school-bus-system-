<?php
$isEdit  = !empty($record);
$pageTitle = $isEdit ? 'Edit Route' : 'New Route';
$errors  = $_SESSION['_errors'] ?? [];
unset($_SESSION['_errors']);

$v = fn(string $k, $default = '') => $isEdit ? ($record[$k] ?? $default) : old($k, $default);

require VIEW_PATH . '/layouts/header.php';
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <h2 class="fw-bold text-primary mb-3"><?= $isEdit ? 'Edit Route' : 'New Route' ?></h2>

    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <?php foreach ($errors as $msgs): foreach ($msgs as $m): ?>
          <div>• <?= e($m) ?></div>
        <?php endforeach; endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post"
          action="<?= $isEdit ? url("admin/routes/{$record['id']}/update") : url('admin/routes') ?>"
          class="card border-0 shadow-sm p-4">
      <?= CSRF::field() ?>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Route name</label>
          <input type="text" name="route_name" class="form-control" value="<?= e($v('route_name')) ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Origin</label>
          <input type="text" name="origin" class="form-control" value="<?= e($v('origin')) ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Destination</label>
          <input type="text" name="destination" class="form-control" value="<?= e($v('destination')) ?>" required>
        </div>

        <div class="col-md-3">
          <label class="form-label">Distance (km)</label>
          <input type="number" step="0.1" min="0.1" name="distance_km"
                 class="form-control" value="<?= e($v('distance_km', 0)) ?>" required>
        </div>
        <div class="col-md-3">
          <label class="form-label">Fare (RWF)</label>
          <input type="number" step="1" min="0" name="fare"
                 class="form-control" value="<?= e($v('fare', 0)) ?>" required>
        </div>
        <div class="col-md-6 d-flex align-items-end">
          <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active"
                   <?= $v('is_active', $isEdit ? 0 : 1) ? 'checked' : '' ?>>
            <label class="form-check-label" for="is_active">Active route</label>
          </div>
        </div>
      </div>

      <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Create route' ?></button>
        <a href="<?= url('admin/routes') ?>" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php
unset($_SESSION['_old']);
require VIEW_PATH . '/layouts/footer.php';
?>