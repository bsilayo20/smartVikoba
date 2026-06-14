<?php
$user = $user ?? current_user();
$role = $user['role'] ?? null;
$links = [];

if ($role === 'admin') {
    $links = [
        'Dashboard' => 'admin/dashboard.php',
        'Members' => 'admin/members/index.php',
        'Contributions' => 'admin/contributions/index.php',
        'Loans' => 'admin/loans/index.php',
        'Repayments' => 'admin/repayments/index.php',
        'Reports' => 'admin/reports/index.php',
    ];
} elseif ($role === 'member') {
    $links = [
        'Dashboard' => 'member/dashboard.php',
        'Savings' => 'member/savings.php',
        'Loans' => 'member/loans.php',
        'Repayments' => 'member/repayments.php',
        'Profile' => 'member/profile.php',
    ];
}
?>
<aside class="app-sidebar">
    <?php foreach ($links as $label => $path): ?>
        <a href="<?= BASE_URL ?>/<?= e($path) ?>"><?= e($label) ?></a>
    <?php endforeach; ?>
</aside>
