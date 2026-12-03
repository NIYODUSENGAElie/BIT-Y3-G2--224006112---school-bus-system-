<?php
$pageTitle = 'Driver Dashboard';
require VIEW_PATH . '/layouts/header.php';
$u = Auth::user();
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <h2 class="fw-bold text-primary mb-1">Hello, <?= e($u['full_name']) ?> </h2>
    <p class="text-muted mb-4">Your assigned bus and today's schedule.</p>

    <?php if (!$bus): ?>
      <div class="alert alert-warning">
        You have not been assigned a bus yet. Please contact the admin.
      </div>
    <?php else: ?>
      <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
          <div class="row g-3">
            <div class="col-md-3"><div class="text-muted small">Plate</div><div class="fw-bold fs-5"><?= e($bus['plate_number']) ?></div></div>
            <div class="col-md-3"><div class="text-muted small">Model</div><div class="fw-semibold"><?= e($bus['model'] ?: '—') ?></div></div>
            <div class="col-md-3"><div class="text-muted small">Capacity</div><div class="fw-semibold"><?= (int) $bus['capacity'] ?></div></div>
            <div class="col-md-3"><div class="text-muted small">Route</div><div class="fw-semibold"><?= e($bus['route_name'] ?: 'Not assigned') ?></div></div>
          </div>
        </div>
      </div>

      <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-bold">Today's trips (<?= date('d M Y') ?>)</div>
        <div class="table-responsive">
          <table class="table professional-table mb-0">
          <thead class="table-card">
              <tr><th>Departure</th><th>Arrival</th><th>Route</th><th>Booked</th><th>Status</th></tr>
            </thead>
            <tbody>
              <?php if (empty($trips)): ?>
                <tr><td colspan="5" class="text-center text-muted py-4">No trips scheduled today.</td></tr>
              <?php else: foreach ($trips as $t): ?>
                <tr>
                  <td><?= e($t['departure_time']) ?></td>
                  <td><?= e($t['arrival_time']) ?></td>
                  <td><?= e($t['route_name']) ?></td>
                  <td><?= (int) $t['booked'] ?>/<?= (int) $bus['capacity'] ?></td>
                  <td><span class="badge bg-info"><?= e($t['status']) ?></span></td>
                </tr>
              <?php endforeach; endif; ?>
            </tbody>
          </table>
        </div>
        <div class="card-footer bg-white small text-muted">Location broadcasting UI arrives in Step 7.</div>
      </div>
    <?php endif; ?>
  </div>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>