<?php
$isEdit    = !empty($record);
$pageTitle = $isEdit ? 'Edit Bus' : 'New Bus';
$errors    = $_SESSION['_errors'] ?? [];
unset($_SESSION['_errors']);

$v = fn(string $k, $default = '') => $isEdit ? ($record[$k] ?? $default) : old($k, $default);

require VIEW_PATH . '/layouts/header.php';
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <h2 class="fw-bold text-primary mb-3"><?= $isEdit ? 'Edit Bus' : 'New Bus' ?></h2>

    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <?php foreach ($errors as $msgs): foreach ($msgs as $m): ?>
          <div>• <?= e($m) ?></div>
        <?php endforeach; endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post"
          action="<?= $isEdit ? url("admin/buses/{$record['id']}/update") : url('admin/buses') ?>"
          class="card border-0 shadow-sm p-4">
      <?= CSRF::field() ?>

      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Plate number</label>
          <input type="text" name="plate_number" class="form-control text-uppercase"
                 value="<?= e($v('plate_number')) ?>" placeholder="e.g. RAB 123 A" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Model</label>
          <input type="text" name="model" class="form-control" value="<?= e($v('model')) ?>" placeholder="Toyota Coaster">
        </div>
        <div class="col-md-4">
          <label class="form-label">Capacity</label>
          <input type="number" min="1" max="200" name="capacity"
                 class="form-control" value="<?= e($v('capacity', 30)) ?>" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Driver</label>
          <select name="driver_id" class="form-select">
            <option value="0">— Unassigned —</option>
            <?php foreach ($drivers as $d): ?>
              <option value="<?= (int) $d['id'] ?>" <?= (int) $v('driver_id', 0) === (int) $d['id'] ? 'selected' : '' ?>>
                <?= e($d['full_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Route</label>
          <select name="route_id" class="form-select">
            <option value="0">— Unassigned —</option>
            <?php foreach ($routes as $r): ?>
              <option value="<?= (int) $r['id'] ?>" <?= (int) $v('route_id', 0) === (int) $r['id'] ? 'selected' : '' ?>>
                <?= e($r['route_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <?php foreach (['active','maintenance','inactive'] as $s): ?>
              <option value="<?= $s ?>" <?= $v('status', 'active') === $s ? 'selected' : '' ?>>
                <?= ucfirst($s) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Create bus' ?></button>
        <a href="<?= url('admin/buses') ?>" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php
unset($_SESSION['_old']);
require VIEW_PATH . '/layouts/footer.php';
?>