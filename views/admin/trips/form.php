<?php
$isEdit    = !empty($record);
$pageTitle = $isEdit ? 'Edit Trip' : 'Schedule Trip';
$errors    = $_SESSION['_errors'] ?? [];
unset($_SESSION['_errors']);

$v = fn(string $k, $default = '') => $isEdit ? ($record[$k] ?? $default) : old($k, $default);

require VIEW_PATH . '/layouts/header.php';
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <h2 class="fw-bold text-primary mb-3"><?= $isEdit ? 'Edit Trip' : 'Schedule Trip' ?></h2>

    <?php if ($errors): ?>
      <div class="alert alert-danger">
        <?php foreach ($errors as $msgs): foreach ($msgs as $m): ?>
          <div>• <?= e($m) ?></div>
        <?php endforeach; endforeach; ?>
      </div>
    <?php endif; ?>

    <form method="post"
          action="<?= $isEdit ? url("admin/trips/{$record['id']}/update") : url('admin/trips') ?>"
          class="card border-0 shadow-sm p-4">
      <?= CSRF::field() ?>

      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label">Bus</label>
          <select name="bus_id" class="form-select" required>
            <option value="0">— Select bus —</option>
            <?php foreach ($buses as $b): ?>
              <option value="<?= (int) $b['id'] ?>"
                <?= (int) $v('bus_id', 0) === (int) $b['id'] ? 'selected' : '' ?>>
                <?= e($b['plate_number']) ?> (cap <?= (int) $b['capacity'] ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-6">
          <label class="form-label">Route</label>
          <select name="route_id" class="form-select" required>
            <option value="0">— Select route —</option>
            <?php foreach ($routes as $r): ?>
              <option value="<?= (int) $r['id'] ?>"
                <?= (int) $v('route_id', 0) === (int) $r['id'] ? 'selected' : '' ?>>
                <?= e($r['route_name']) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>

        <div class="col-md-4">
          <label class="form-label">Date</label>
          <input type="date" name="trip_date" class="form-control"
                 value="<?= e($v('trip_date', date('Y-m-d'))) ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Departure</label>
          <input type="time" name="departure_time" class="form-control"
                 value="<?= e(substr($v('departure_time', '07:00'),0,5)) ?>" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Arrival</label>
          <input type="time" name="arrival_time" class="form-control"
                 value="<?= e(substr($v('arrival_time', '09:00'),0,5)) ?>" required>
        </div>

        <div class="col-md-4">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <?php foreach (['scheduled','ongoing','completed','cancelled'] as $s): ?>
              <option value="<?= $s ?>" <?= $v('status', 'scheduled') === $s ? 'selected' : '' ?>>
                <?= ucfirst($s) ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>

      <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary"><?= $isEdit ? 'Save changes' : 'Schedule trip' ?></button>
        <a href="<?= url('admin/trips') ?>" class="btn btn-outline-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>

<?php
unset($_SESSION['_old']);
require VIEW_PATH . '/layouts/footer.php';
?>