<?php
$pageTitle = 'Trips';
require VIEW_PATH . '/layouts/header.php';

$statusBadge = fn(string $s) => match ($s) {
    'scheduled' => 'primary',
    'ongoing'   => 'info',
    'completed' => 'success',
    'cancelled' => 'secondary',
    default     => 'secondary',
};
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="fw-bold text-primary mb-0">Trips</h2>
      <a href="<?= url('admin/trips/create') ?>" class="btn btn-primary">+ Schedule trip</a>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="table-responsive">
        <table class="table professional-table mb-0">
          <thead class="table-card">
            <tr>
              <th>No</th><th>Date</th><th>Dep → Arr</th><th>Route</th>
              <th>Bus</th><th>Booked</th><th>Status</th><th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($trips)): ?>
              <tr><td colspan="8" class="text-center text-muted py-4">No trips scheduled.</td></tr>
            <?php else: foreach ($trips as $t): ?>
              <tr>
                <td><?= (int) $t['id'] ?></td>
                <td><?= e($t['trip_date']) ?></td>
                <td class="small"><?= e(substr($t['departure_time'],0,5)) ?> → <?= e(substr($t['arrival_time'],0,5)) ?></td>
                <td>
                  <div class="fw-semibold"><?= e($t['route_name']) ?></div>
                  <div class="small text-muted"><?= e($t['origin']) ?> → <?= e($t['destination']) ?></div>
                </td>
                <td class="font-monospace"><?= e($t['plate_number']) ?></td>
                <td><?= (int) $t['booked'] ?>/<?= (int) $t['capacity'] ?></td>
                <td><span class="badge bg-<?= $statusBadge($t['status']) ?>"><?= e($t['status']) ?></span></td>
                <td class="text-end">
                  <a href="<?= url("admin/trips/{$t['id']}/edit") ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                  <form method="post" action="<?= url("admin/trips/{$t['id']}/delete") ?>"
                        class="d-inline" data-confirm="Delete this trip? This action cannot be undone.">
                    <?= CSRF::field() ?>
                    <button class="btn btn-sm btn-outline-danger">Delete</button>
                  </form>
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