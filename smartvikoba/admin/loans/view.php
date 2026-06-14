```php
<?php

include '../auth.php';

$id = $_GET['id'];

$loan = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT loans.*, members.fullname
FROM loans
JOIN members
ON loans.member_id=members.id
WHERE loans.id='$id'"
)
);

$total_due =
$loan['amount'] +
($loan['amount'] * $loan['interest'] / 100);

$paid = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT SUM(amount) as paid
FROM repayments
WHERE loan_id='$id'"
)
);

$total_paid = $paid['paid'] ?? 0;

$balance = $total_due - $total_paid;

include '../../includes/header.php';
?>

<h2>Loan Details</h2>

<p>
Member:
<?= $loan['fullname']; ?>
</p>

<p>
Loan Amount:
<?= number_format($loan['amount'],2); ?>
</p>

<p>
Interest:
<?= $loan['interest']; ?>%
</p>

<p>
Total Due:
<?= number_format($total_due,2); ?>
</p>

<p>
Amount Paid:
<?= number_format($total_paid,2); ?>
</p>

<p>
Balance:
<?= number_format($balance,2); ?>
</p>

<p>
Status:
<?= ucfirst($loan['status']); ?>
</p>

<a href="index.php">
Back
</a>

<?php include '../../includes/footer.php'; ?>
```
