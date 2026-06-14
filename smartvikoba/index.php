<?php
$pageTitle = 'Digital VICOBA System';
require_once __DIR__ . '/config/database.php';

if (current_user()) {
    $user = current_user();
    redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'member/dashboard.php');
}

include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<main class="container py-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-7">
            <h1 class="display-5 fw-bold">Digital VICOBA & Community Savings Management System</h1>
            <p class="lead mt-3">
                Mfumo wa kusimamia wanachama, michango, mikopo, marejesho ya mikopo na ripoti za kifedha.
            </p>
            <a href="<?= BASE_URL ?>/login.php" class="btn btn-success btn-lg mt-2">Login</a>
        </div>
        <div class="col-lg-5">
            <div class="card stat-card shadow-sm">
                <div class="card-body">
                    <h2 class="h5">What this system handles</h2>
                    <ul class="mb-0">
                        <li>Member registration and profiles</li>
                        <li>Savings and contribution records</li>
                        <li>Loan applications, approvals and repayments</li>
                        <li>Financial and member reports</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
