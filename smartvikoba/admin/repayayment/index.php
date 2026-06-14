```php
<?php
include '../auth.php';

$query = mysqli_query($conn,"
SELECT
repayments.*,
members.fullname,
loans.amount AS loan_amount
FROM repayments
JOIN members ON repayments.member_id = members.id
JOIN loans ON repayments.loan_id = loans.id
ORDER BY repayments.id DESC
");

include '../../includes/header.php';
?>

<h2>Loan Repayments</h2>

<a href="add.php">Record Repayment</a>

<table border="1" width="100%">
<tr>
    <th>ID</th>
    <th>Member</th>
    <th>Loan Amount</th>
    <th>Paid Amount</th>
    <th>Payment Date</th>
    <th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($query)): ?>

<tr>
    <td><?= $row['id']; ?></td>
    <td><?= $row['fullname']; ?></td>
    <td><?= number_format($row['loan_amount'],2); ?></td>
    <td><?= number_format($row['amount'],2); ?></td>
    <td><?= $row['payment_date']; ?></td>

    <td>
        <a href="view.php?id=<?= $row['id']; ?>">
            View
        </a>
    </td>
</tr>

<?php endwhile; ?>

</table>

<?php include '../../includes/footer.php'; ?>
```
