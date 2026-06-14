<?php
include '../auth.php';

$query = mysqli_query(
$conn,
"SELECT * FROM members
ORDER BY fullname ASC"
);

include '../../includes/header.php';
?>

<h2>Members Report</h2>

<table border="1" width="100%">

<tr>
<th>Member No</th>
<th>Name</th>
<th>Phone</th>
<th>Gender</th>
<th>Join Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($query)): ?>

<tr>

<td><?= $row['member_no']; ?></td>

<td><?= $row['fullname']; ?></td>

<td><?= $row['phone']; ?></td>

<td><?= $row['gender']; ?></td>

<td><?= $row['joined_date']; ?></td>

</tr>

<?php endwhile; ?>

</table>

<?php include '../../includes/footer.php'; ?>