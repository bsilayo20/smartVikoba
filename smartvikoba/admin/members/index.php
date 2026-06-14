```php
<?php
include '../auth.php';

$result = mysqli_query(
$conn,
"SELECT * FROM members ORDER BY id DESC"
);
?>

<?php include '../../includes/header.php'; ?>

<h2>Members</h2>

<a href="add.php">Add Member</a>

<table border="1" width="100%">
<tr>
    <th>ID</th>
    <th>Member No</th>
    <th>Name</th>
    <th>Phone</th>
    <th>Actions</th>
</tr>

<?php while($row=mysqli_fetch_assoc($result)): ?>

<tr>
<td><?= $row['id']; ?></td>
<td><?= $row['member_no']; ?></td>
<td><?= $row['fullname']; ?></td>
<td><?= $row['phone']; ?></td>

<td>
<a href="add.php" class="btn btn-success">Add Member</a>
<a href="view.php?id=<?= $row['id']; ?>">View</a>
<a href="edit.php?id=<?= $row['id']; ?>">Edit</a>
<a href="delete.php?id=<?= $row['id']; ?>"
onclick="return confirm('Delete Member?')">
Delete
</a>
</td>
</tr>

<?php endwhile; ?>

</table>

<?php include '../../includes/footer.php'; ?>
```
