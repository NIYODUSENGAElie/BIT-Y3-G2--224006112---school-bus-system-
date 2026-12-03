<?php
$pageTitle = 'Login';
$errors = $_SESSION['_errors'] ?? [];
unset($_SESSION['_errors']);
require VIEW_PATH . '/layouts/header.php';
?>

<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body p-4">
        <h3 class="mb-3 text-primary fw-bold">Log in</h3>

        <?php if (!empty($errors['general'])): ?>
          <div class="alert alert-danger"><?= e($errors['general'][0]) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= url('login') ?>" novalidate>
          <?= CSRF::field() ?>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                   value="<?= e(old('email')) ?>" required autofocus>
            <?php if (isset($errors['email'])): ?>
              <div class="invalid-feedback"><?= e($errors['email'][0]) ?></div>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>" required>
            <?php if (isset($errors['password'])): ?>
              <div class="invalid-feedback"><?= e($errors['password'][0]) ?></div>
            <?php endif; ?>
          </div>

          <button class="btn btn-primary w-100">Log in</button>
        </form>

        <p class="text-center mt-3 mb-0 small">
          New here? <a href="<?= url('register') ?>">Create an account</a>
        </p>
      </div>
    </div>
  </div>
</div>

<?php
unset($_SESSION['_old']);
require VIEW_PATH . '/layouts/footer.php';
?>