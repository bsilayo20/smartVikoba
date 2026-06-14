<?php
$pageTitle = 'Login - VICOBA System';
require_once __DIR__ . '/config/database.php';

if (current_user()) {
    $user = current_user();
    redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'members/dashboard.php');
}

include __DIR__ . '/includes/header.php';
?>
<main class="container">
    <div class="row justify-content-center mt-5">
        <div class="col-md-5">
            <div class="card shadow-sm">
                <div class="card-header bg-success text-white text-center">
                    <h1 class="h4 mb-0">Digital VICOBA System</h1>
                </div>
                <div class="card-body">
                    <?php if ($message = flash('error')): ?>
                        <div class="alert alert-danger"><?= e($message) ?></div>
                    <?php endif; ?>
                    <?php if ($message = flash('success')): ?>
                        <div class="alert alert-success"><?= e($message) ?></div>
                    <?php endif; ?>

                    <form action="<?= BASE_URL ?>/login_process.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Namba ya Simu</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-success w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
