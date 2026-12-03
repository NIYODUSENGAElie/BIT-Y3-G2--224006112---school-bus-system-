<?php
$pageTitle = 'My Bookings';
require VIEW_PATH . '/layouts/header.php';

$statusBadge = fn(string $s) => match ($s) {
    'confirmed' => 'success',
    'cancelled' => 'secondary',
    'completed' => 'info',
    default     => 'secondary',
};
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="fw-bold text-primary mb-0">My Bookings</h2>
      <a href="<?= url('student/search') ?>" class="btn btn-primary">+ Find a trip</a>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="table-responsive">
        <table class="table professional-table mb-0">
          <thead class="table-card">
            <tr>
              <th>Ref</th><th>Route</th><th>Date</th><th>Departs</th>
              <th>Seat</th><th>Status</th><th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($bookings)): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">
                No bookings yet. <a href="<?= url('student/search') ?>">Search trips →</a>
              </td></tr>
            <?php else: foreach ($bookings as $b): ?>
              <tr>
                <td class="font-monospace small"><?= e($b['booking_ref']) ?></td>
                <td>
                  <div class="fw-semibold"><?= e($b['route_name']) ?></div>
                  <div class="small text-muted"><?= e($b['origin']) ?> → <?= e($b['destination']) ?></div>
                </td>
                <td><?= e($b['trip_date']) ?></td>
                <td><?= e(substr($b['departure_time'],0,5)) ?></td>
                <td>#<?= (int) $b['seat_number'] ?></td>
                <td><span class="badge bg-<?= $statusBadge($b['status']) ?>"><?= e($b['status']) ?></span></td>
                <td class="text-end">
                  <?php if ($b['status'] === 'confirmed'): ?>
                    <form method="post" action="<?= url("student/bookings/{$b['id']}/cancel") ?>"
                          class="d-inline" onsubmit="return confirm('Cancel this booking?');">
                      <?= CSRF::field() ?>
                      <button class="btn btn-sm btn-outline-danger">Cancel</button>
                    </form>
                  <?php else: ?>
                    <span class="text-muted small">—</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<?php require VIEW_PATH . '/layouts/footer.php'; ?>