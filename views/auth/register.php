<?php
$pageTitle = 'Register';
$errors = $_SESSION['_errors'] ?? [];
unset($_SESSION['_errors']);
require VIEW_PATH . '/layouts/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-3 text-primary fw-bold">Create an account</h3>
        <p class="text-muted small">Students only. Admin and driver accounts are created by the admin.</p>

        <?php if (!empty($errors['general'])): ?>
          <div class="alert alert-danger"><?= e($errors['general'][0]) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= url('register') ?>" novalidate>
          <?= CSRF::field() ?>

          <div class="mb-3">
            <label class="form-label">Full name</label>
            <input type="text" name="full_name" class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                   value="<?= e(old('full_name')) ?>" required>
            <?php if (isset($errors['full_name'])): ?>
              <div class="invalid-feedback"><?= e($errors['full_name'][0]) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                   value="<?= e(old('email')) ?>" required>
            <?php if (isset($errors['email'])): ?>
              <div class="invalid-feedback"><?= e($errors['email'][0]) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label class="form-label">Phone</label>
            <input type="text" name="phone" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                   value="<?= e(old('phone')) ?>" placeholder="e.g. 0788123456" required>
            <?php if (isset($errors['phone'])): ?>
              <div class="invalid-feedback"><?= e($errors['phone'][0]) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                   minlength="8" required>
            <?php if (isset($errors['password'])): ?>
              <div class="invalid-feedback"><?= e($errors['password'][0]) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label class="form-label">Confirm password</label>
            <input type="password" name="password_confirm" class="form-control" minlength="8" required>
          </div>

          <button class="btn btn-primary w-100">Register</button>
        </form>

        <p class="text-center mt-3 mb-0 small">
          Already have an account? <a href="<?= url('login') ?>">Log in</a>
        </p>
      </div>
    </div>
  </div>
</div>

<?php
unset($_SESSION['_old']);
require VIEW_PATH . '/layouts/footer.php';
?>