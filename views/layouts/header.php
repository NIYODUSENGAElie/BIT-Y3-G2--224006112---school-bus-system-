<?php
$pageTitle = $pageTitle ?? APP_NAME;
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> — <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>

<!-- The white box wrapper -->
<div class="container mt-4">
    <nav class="site-header-box">
        <a class="brand" href="<?= url() ?>">Student bus Management system</a>
        <div>
            <a href="<?= url() ?>">Home</a>
            <?php if (Auth::check()): ?>
                <?php $u = Auth::user(); ?>
                <a href="<?= url(Auth::homeFor($u['role'])) ?>">
                    Dashboard (<?= e($u['role']) ?>)
                </a>
                <form method="post" action="<?= url('logout') ?>" class="d-inline">
                    <?= CSRF::field() ?>
                    <button class="button-ghost" style="margin-left: 15px; padding: 6px 14px;">Log out</button>
                </form>
            <?php else: ?>
                <a href="<?= url('login') ?>">Login</a>
                <a href="<?= url('register') ?>" class="button" style="margin-left: 15px;">Register</a>
            <?php endif; ?>
        </div>
    </nav>
</div>

<!-- The main content wrapper -->
<div class="container pb-4">
    <?= Flash::render() ?>