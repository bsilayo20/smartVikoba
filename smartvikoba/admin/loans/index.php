```php
<?php
include '../auth.php';

$query = mysqli_query($conn,"
SELECT
loans.*,
members.fullname
FROM loans
JOIN members
ON loans.member_id = members.id
ORDER BY loans.id DESC
");

include '../../includes/header.php';
?>

<h2>Loan Management</h2>

<a href="apply.php">Apply New Loan</a>

<table border="1" width="100%">
<tr>
    <th>ID</th>
    <th>Member</th>
    <th>Amount</th>
    <th>Interest %</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php while($row=mysqli_fetch_assoc($query)): ?>

<tr>
<td><?= $row['id']; ?></td>
<td><?= $row['fullname']; ?></td>
<td><?= number_format($row['amount'],2); ?></td>
<td><?= $row['interest']; ?></td>
<td><?= ucfirst($row['status']); ?></td>

<td>

<a href="view.php?id=<?= $row['id']; ?>">
View
</a>

<?php if($row['status']=='pending'): ?>

<a href="approve.php?id=<?= $row['id']; ?>">
Approve
</a>

<a href="reject.php?id=<?= $row['id']; ?>">
Reject
</a>

<?php endif; ?>

</td>

</tr>

<?php endwhile; ?>

</table>

<?php include '../../includes/footer.php'; ?>
```
