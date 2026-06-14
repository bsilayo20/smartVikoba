<?php $user = $user ?? current_user(); ?>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container-fluid">
        <a class="navbar-brand fw-semibold" href="<?= BASE_URL ?>/index.php">Digital VICOBA</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="topNav">
            <div class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                <?php if ($user): ?>
                    <span class="navbar-text text-white">Hi, <?= e($user['full_name']) ?></span>
                    <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/logout.php">Logout</a>
                <?php else: ?>
                    <a class="btn btn-light btn-sm" href="<?= BASE_URL ?>/login.php">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>
