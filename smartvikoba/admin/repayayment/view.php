```php
<?php

include '../auth.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
mysqli_query($conn,"
SELECT
repayments.*,
members.fullname,
loans.amount AS loan_amount,
loans.interest
FROM repayments
JOIN members
ON repayments.member_id=members.id
JOIN loans
ON repayments.loan_id=loans.id
WHERE repayments.id='$id'
")
);

$total_due =
$data['loan_amount'] +
($data['loan_amount'] * $data['interest']/100);

$total_paid = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT SUM(amount) AS total
FROM repayments
WHERE loan_id='{$data['loan_id']}'"
)
);

$paid = $total_paid['total'] ?? 0;

$balance = $total_due - $paid;

include '../../includes/header.php';
?>

<h2>Repayment Details</h2>

<p>
Member:
<?= $data['fullname']; ?>
</p>

<p>
Loan Amount:
<?= number_format($data['loan_amount'],2); ?>
</p>

<p>
Interest:
<?= $data['interest']; ?>%
</p>

<p>
Total Due:
<?= number_format($total_due,2); ?>
</p>

<p>
Total Paid:
<?= number_format($paid,2); ?>
</p>

<p>
Balance:
<?= number_format($balance,2); ?>
</p>

<p>
Last Payment:
<?= number_format($data['amount'],2); ?>
</p>

<p>
Payment Date:
<?= $data['payment_date']; ?>
</p>

<a href="index.php">
Back
</a>

<?php include '../../includes/footer.php'; ?>
```
