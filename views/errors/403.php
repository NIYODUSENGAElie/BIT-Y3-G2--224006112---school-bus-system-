<?php $pageTitle = 'Forbidden'; require VIEW_PATH . '/layouts/header.php'; ?>
<div class="text-center py-5">
    <h1 class="display-1 text-warning">403</h1>
    <p class="lead">You don't have permission to access this page.</p>
    <a href="<?= url() ?>" class="btn btn-primary">Back to Home</a>
</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>