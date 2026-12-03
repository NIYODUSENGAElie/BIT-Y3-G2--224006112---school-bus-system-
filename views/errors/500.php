<?php $pageTitle = 'Server Error'; require VIEW_PATH . '/layouts/header.php'; ?>
<div class="text-center py-5">
    <h1 class="display-1 text-danger">500</h1>
    <p class="lead">Something went wrong. Please try again later.</p>
    <a href="<?= url() ?>" class="btn btn-primary">Back to Home</a>
</div>
<?php require VIEW_PATH . '/layouts/footer.php'; ?>