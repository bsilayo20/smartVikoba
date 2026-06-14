<?php
require_once 'auth.php';

$user_id = $_SESSION['user_id'];

$member = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT * FROM members WHERE user_id='$user_id'")
);

$member_id = $member['member_id'];

$result = mysqli_query($conn,
"SELECT * FROM loans
 WHERE member_id='$member_id'
 ORDER BY loan_id DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>My Loans</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h3>My Loans</h3>

<table class="table table-bordered">

<tr>
<th>Amount</th>
<th>Interest</th>
<th>Total Payable</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)){ ?>

<tr>
<td><?= number_format($row['amount'],2); ?></td>
<td><?= $row['interest']; ?>%</td>
<td><?= number_format($row['total_payable'],2); ?></td>
<td><?= $row['status']; ?></td>
</tr>

<?php } ?>

</table>

<a href="dashboard.php" class="btn btn-secondary">
Back
</a>

</div>

</body>
</html>