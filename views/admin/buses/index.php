<?php
$pageTitle = 'Buses';
require VIEW_PATH . '/layouts/header.php';

$badge = fn(string $s) => match ($s) {
    'active'      => 'success',
    'maintenance' => 'warning',
    default       => 'secondary',
};
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="fw-bold text-primary mb-0">Buses</h2>
      <a href="<?= url('admin/buses/create') ?>" class="btn btn-primary">+ New bus</a>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="table-responsive">
        <table class="table professional-table mb-0">
          <thead class="table-card">
            <tr>
              <th>No</th><th>Plate</th><th>Model</th><th>Capacity</th>
              <th>Driver</th><th>Route</th><th>Status</th><th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($buses)): ?>
              <tr><td colspan="8" class="text-center text-muted py-4">No buses yet.</td></tr>
            <?php else: foreach ($buses as $b): ?>
              <tr>
                <td><?= (int) $b['id'] ?></td>
                <td class="fw-semibold font-monospace"><?= e($b['plate_number']) ?></td>
                <td><?= e($b['model'] ?: '—') ?></td>
                <td><?= (int) $b['capacity'] ?></td>
                <td><?= e($b['driver_name'] ?? '—') ?></td>
                <td><?= e($b['route_name'] ?? '—') ?></td>
                <td><span class="badge bg-<?= $badge($b['status']) ?>"><?= e($b['status']) ?></span></td>
                <td class="text-end">
                  <a href="<?= url("admin/buses/{$b['id']}/edit") ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                  <form method="post" action="<?= url("admin/buses/{$b['id']}/delete") ?>"
                        class="d-inline" data-confirm="Delete this bus? This action cannot be undone.">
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