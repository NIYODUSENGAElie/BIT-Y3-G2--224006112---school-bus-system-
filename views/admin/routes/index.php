<?php
$pageTitle = 'Routes';
require VIEW_PATH . '/layouts/header.php';
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="fw-bold text-primary mb-0">Routes</h2>
      <a href="<?= url('admin/routes/create') ?>" class="btn btn-primary">+ New route</a>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="table-responsive">
        <table class="table professional-table mb-0">
          <thead class="table-card">
            <tr>
              <th>No</th><th>Route</th><th>From → To</th>
              <th>Distance</th><th>Fare (RWF)</th>
              <th>Buses</th><th>Status</th><th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($routes)): ?>
              <tr><td colspan="8" class="text-center text-muted py-4">No routes yet. Create the first one.</td></tr>
            <?php else: foreach ($routes as $r): ?>
              <tr>
                <td><?= (int) $r['id'] ?></td>
                <td class="fw-semibold"><?= e($r['route_name']) ?></td>
                <td class="small text-muted"><?= e($r['origin']) ?> → <?= e($r['destination']) ?></td>
                <td><?= number_format((float) $r['distance_km'], 1) ?> km</td>
                <td><?= number_format((float) $r['fare'], 0) ?></td>
                <td><?= (int) $r['bus_count'] ?></td>
                <td>
                  <span class="badge bg-<?= $r['is_active'] ? 'success' : 'secondary' ?>">
                    <?= $r['is_active'] ? 'active' : 'inactive' ?>
                  </span>
                </td>
                <td class="text-end">
                  <a href="<?= url("admin/routes/{$r['id']}/edit") ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                  <form method="post" action="<?= url("admin/routes/{$r['id']}/delete") ?>"
                        class="d-inline" data-confirm="Delete this route? This action cannot be undone.">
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