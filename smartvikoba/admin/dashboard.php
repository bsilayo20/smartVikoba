<?php
require_once '../config/database.php';

$user = require_login('admin');

$totalMembers = db()
    ->query("SELECT COUNT(*) AS total FROM members")
    ->fetch();

$totalSavings = db()
    ->query("SELECT IFNULL(SUM(amount),0) AS total FROM contributions")
    ->fetch();

$totalLoans = db()
    ->query("SELECT IFNULL(SUM(amount),0) AS total FROM loans")
    ->fetch();

$totalRepayments = db()
    ->query("SELECT IFNULL(SUM(amount_paid),0) AS total FROM repayments")
    ->fetch();

include '../includes/header.php';
?>

<div class="container mt-4">

    <h2>Admin Dashboard</h2>

    <div class="row">

        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Total Members</h5>
                    <h3><?= $totalMembers['total']; ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Total Savings</h5>
                    <h3><?= money($totalSavings['total']); ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Total Loans</h5>
                    <h3><?= money($totalLoans['total']); ?></h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-center shadow-sm">
                <div class="card-body">
                    <h5>Total Repayments</h5>
                    <h3><?= money($totalRepayments['total']); ?></h3>
                </div>
            </div>
        </div>

    </div>

</div>

<?php include '../includes/footer.php'; ?>