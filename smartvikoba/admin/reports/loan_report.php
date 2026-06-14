```php
<?php
include '../auth.php';

$query = mysqli_query($conn,"
SELECT
loans.*,
members.fullname
FROM loans
JOIN members
ON loans.member_id=members.id
ORDER BY loans.id DESC
");

include '../../includes/header.php';
?>

<h2>Loan Report</h2>

<table border="1" width="100%">

<tr>
<th>Member</th>
<th>Amount</th>
<th>Interest</th>
<th>Duration</th>
<th>Status</th>
</tr>

<?php while($row=mysqli_fetch_assoc($query)): ?>

<tr>

<td><?= $row['fullname']; ?></td>

<td>
<?= number_format($row['amount'],2); ?>
</td>

<td>
<?= $row['interest']; ?>%
</td>

<td>
<?= $row['duration']; ?> Months
</td>

<td>
<?= ucfirst($row['status']); ?>
</td>

</tr>

<?php endwhile; ?>

</table>

<?php include '../../includes/footer.php'; ?>
```
