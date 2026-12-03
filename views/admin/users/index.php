<?php
$pageTitle = 'Users';
require VIEW_PATH . '/layouts/header.php';

$roleBadge = fn(string $r) => match ($r) {
    'admin'  => 'danger',
    'driver' => 'info',
    default  => 'success',
};
?>

<div class="row g-4">
  <?php require VIEW_PATH . '/layouts/sidebar.php'; ?>

  <div class="col-lg-10">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="fw-bold text-primary mb-0">Users</h2>
      <a href="<?= url('admin/users/create') ?>" class="btn btn-primary">+ New user</a>
    </div>

    <div class="card border-0 shadow-sm">
      <div class="table-responsive">
        <table class="table professional-table mb-0">
          <thead class="table-card">
            <tr>
              <th>No</th><th>Name</th><th>Email</th><th>Phone</th>
              <th>Role</th><th>Status</th><th class="text-end">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($users)): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">No users.</td></tr>
            <?php else: foreach ($users as $u): ?>
              <tr>
                <td><?= (int) $u['id'] ?></td>
                <td class="fw-semibold"><?= e($u['full_name']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e($u['phone']) ?></td>
                <td><span class="badge bg-<?= $roleBadge($u['role']) ?>"><?= e($u['role']) ?></span></td>
                <td>
                  <span class="badge bg-<?= $u['is_active'] ? 'success' : 'secondary' ?>">
                    <?= $u['is_active'] ? 'active' : 'inactive' ?>
                  </span>
                </td>
                <td class="text-end">
                  <a href="<?= url("admin/users/{$u['id']}/edit") ?>" class="btn btn-sm btn-outline-primary">Edit</a>

                  <form method="post" action="<?= url("admin/users/{$u['id']}/toggle") ?>" class="d-inline">
                    <?= CSRF::field() ?>
                    <button class="btn btn-sm btn-outline-secondary">
                      <?= $u['is_active'] ? 'Deactivate' : 'Activate' ?>
                    </button>
                  </form>

                  <form method="post" action="<?= url("admin/users/{$u['id']}/delete") ?>"
                        class="d-inline" data-confirm="Delete this user? This action cannot be undone.">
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