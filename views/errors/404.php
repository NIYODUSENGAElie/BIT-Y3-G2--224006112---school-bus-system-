<?php $pageTitle = 'Not Found'; require VIEW_PATH . '/layouts/header.php'; ?>
<div class="text-center py-5">
    <h1 class="display-1 text-primary">404</h1>
    <p class="lead">The page you're looking for doesn't exist.</p>
    <a href="<?= url() ?>" class="btn btn-primary">Back to Home</a>
</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>