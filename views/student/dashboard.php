<?php
$pageTitle = 'Student Dashboard';
require VIEW_PATH . '/layouts/header.php';
$u = Auth::user();
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <h2 class="fw-bold text-primary mb-1">Welcome, <?= e($u['full_name']) ?> </h2>
    <p class="text-muted mb-4"><i>Book your seat and track the bus — all here.</i></p>

    <div class="card border-0 shadow-sm mb-4">
      <div class="card-header bg-white fw-bold d-flex justify-content-between">
        <span>Available trips</span>
        <a href="<?= url('student/search') ?>"  class="small">Search all →</a>
      </div>
      <div class="table-responsive">
        <table class="table professional-table mb-0">
          <thead class="table-card">
            <tr>
              <th>Date</th><th>Departure</th><th>Route</th>
              <th>Fare</th><th>Seats left</th><th class="text-end">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($availableTrips)): ?>
              <tr><td colspan="6" class="text-center text-muted py-4">No trips available right now.</td></tr>
            <?php else: foreach ($availableTrips as $t): ?>
              <tr>
                <td><?= e($t['trip_date']) ?></td>
                <td><?= e(substr($t['departure_time'],0,5)) ?></td>
                <td>
                  <div class="fw-semibold"><?= e($t['route_name']) ?></div>
                  <div class="small text-muted"><?= e($t['origin']) ?> → <?= e($t['destination']) ?></div>
                </td>
                <td><?= number_format((float) $t['fare'], 0) ?> RWF</td>
                <td><span class="badge bg-success"><?= (int) $t['seats_left'] ?>/<?= (int) $t['capacity'] ?></span></td>
                <td class="text-end">
                  <a href="<?= url("student/book/{$t['id']}") ?>" class="btn btn-sm btn-primary">Book</a>
                </td>
              </tr>
            <?php endforeach; endif; ?>
          </tbody>
        </table>
      </div>
      <div class="card-footer bg-white small text-muted">
        <a href="<?= url('student/bookings') ?>">My bookings →</a>
      </div>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white fw-bold">My recent bookings</div>
      <div class="table-responsive">
        <table class="table professional-table mb-0">
          <thead class="table-card">
            <tr><th>Ref</th><th>Route</th><th>Date</th><th>Seat</th><th>Status</th></tr>
          </thead>
          <tbody>
            <?php if (empty($bookings)): ?>
              <tr><td colspan="5" class="text-center text-muted py-4">You have no bookings yet.</td></tr>
            <?php else: foreach ($bookings as $b): ?>
              <tr>
                <td class="font-monospace small"><?= e($b['booking_ref']) ?></td>
                <td><?= e($b['route_name']) ?></td>
                <td><?= e($b['trip_date']) ?> <?= e(substr($b['departure_time'],0,5)) ?></td>
                <td>#<?= (int) $b['seat_number'] ?></td>
                <td>
                  <span class="badge bg-<?= $b['status']==='confirmed' ? 'success' : ($b['status']==='cancelled' ? 'danger' : 'secondary') ?>">
                    <?= e($b['status']) ?>
                  </span>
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