```php
<?php
include '../auth.php';

$query = mysqli_query($conn,"
SELECT
contributions.*,
members.fullname
FROM contributions
JOIN members
ON contributions.member_id=members.id
ORDER BY contribution_date DESC
");

$total = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT SUM(amount) as total
FROM contributions"
)
);

include '../../includes/header.php';
?>

<h2>Savings Report</h2>

<h3>
Total Savings:
<?= number_format($total['total'] ?? 0,2); ?>
</h3>

<table border="1" width="100%">

<tr>
<th>Member</th>
<th>Amount</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($query)): ?>

<tr>
<td><?= $row['fullname']; ?></td>
<td><?= number_format($row['amount'],2); ?></td>
<td><?= $row['contribution_date']; ?></td>
</tr>

<?php endwhile; ?>

</table>

<?php include '../../includes/footer.php'; ?>
```
