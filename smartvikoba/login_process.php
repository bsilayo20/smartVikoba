<?php
require_once __DIR__ . '/config/database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login.php');
}

$phone = trim($_POST['phone'] ?? '');
$password = $_POST['password'] ?? '';

$stmt = db()->prepare('SELECT * FROM users WHERE phone = ? LIMIT 1');
$stmt->execute([$phone]);
$user = $stmt->fetch();

if (!$user || !password_verify($password, $user['password'])) {
    flash('error', 'Namba ya simu au password si sahihi.');
    redirect('login.php');
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];
$_SESSION['full_name'] = $user['full_name'];

redirect($user['role'] === 'admin' ? 'admin/dashboard.php' : 'member/dashboard.php');
