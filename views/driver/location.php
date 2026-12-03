<?php
$pageTitle = 'Broadcast Location';
require VIEW_PATH . '/layouts/header.php';
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <h2 class="fw-bold text-primary mb-3">Broadcast Location</h2>
    
    <?php if (!$bus): ?>
      <div class="alert alert-warning">You need an assigned bus to broadcast your location.</div>
    <?php else: ?>
      <div class="card border-0 shadow-sm p-4">
        <p class="text-muted">Bus assigned: <strong><?= e($bus['plate_number']) ?></strong></p>

        <div class="alert alert-info">
          In a real scenario, this page runs in the background of the driver's phone and sends GPS coordinates automatically every few seconds.
          For this project demo, click the button below to simulate the bus moving.
        </div>

        <form method="post" action="<?= url('driver/location') ?>" class="mb-4">
          <?= CSRF::field() ?>
          <button type="submit" name="simulate" value="1" class="btn btn-primary btn-lg w-100">
            🚌 Simulate Movement (Send GPS Ping)
          </button>
        </form>

        <hr>
        <h5>Manual Entry</h5>
        <form method="post" action="<?= url('driver/location') ?>">
          <?= CSRF::field() ?>
          <div class="row g-2">
            <div class="col-md-3">
              <label class="form-label">Latitude</label>
              <input type="number" step="any" name="latitude" class="form-control" value="-1.9441" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Longitude</label>
              <input type="number" step="any" name="longitude" class="form-control" value="30.0619" required>
            </div>
            <div class="col-md-3">
              <label class="form-label">Speed (km/h)</label>
              <input type="number" step="any" name="speed_kmh" class="form-control" value="60" required>
            </div>
            <div class="col-md-3 d-flex align-items-end">
              <button class="btn btn-outline-primary w-100">Send Custom</button>
            </div>
          </div>
        </form>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>