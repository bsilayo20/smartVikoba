<?php
require_once 'auth.php';

$user_id = $_SESSION['user_id'];

$member = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT * FROM members WHERE user_id='$user_id'")
);

$member_id = $member['member_id'];

$savings = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT IFNULL(SUM(amount),0) total
     FROM contributions
     WHERE member_id='$member_id'")
);

$loan = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT COUNT(*) total
     FROM loans
     WHERE member_id='$member_id'")
);

$repayment = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT IFNULL(SUM(amount_paid),0) total
     FROM repayments r
     JOIN loans l ON r.loan_id=l.loan_id
     WHERE l.member_id='$member_id'")
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Member Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h2>Welcome <?= $_SESSION['fullname']; ?></h2>

<div class="row">

<div class="col-md-4">
<div class="card">
<div class="card-body">
<h5>Total Savings</h5>
<h3><?= number_format($savings['total'],2); ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card">
<div class="card-body">
<h5>Total Loans</h5>
<h3><?= $loan['total']; ?></h3>
</div>
</div>
</div>

<div class="col-md-4">
<div class="card">
<div class="card-body">
<h5>Total Repayments</h5>
<h3><?= number_format($repayment['total'],2); ?></h3>
</div>
</div>
</div>

</div>

<hr>

<a href="savings.php" class="btn btn-success">My Savings</a>
<a href="loans.php" class="btn btn-primary">My Loans</a>
<a href="repayments.php" class="btn btn-info">My Repayments</a>
<a href="profile.php" class="btn btn-warning">Profile</a>
<a href="../logout.php" class="btn btn-danger">Logout</a>

</div>

</body>
</html>