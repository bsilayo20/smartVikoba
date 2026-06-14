<?php
include '../auth.php';

$id = $_GET['id'];

$member = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM members
WHERE id='$id'"
)
);
?>

<?php include '../../includes/header.php'; ?>

<h2>Member Details</h2>

<p>
<strong>Member No:</strong>
<?= $member['member_no']; ?>
</p>

<p>
<strong>Full Name:</strong>
<?= $member['fullname']; ?>
</p>

<p>
<strong>Gender:</strong>
<?= $member['gender']; ?>
</p>

<p>
<strong>Phone:</strong>
<?= $member['phone']; ?>
</p>

<p>
<strong>Address:</strong>
<?= $member['address']; ?>
</p>

<p>
<strong>Joined Date:</strong>
<?= $member['joined_date']; ?>
</p>

<a href="index.php">
Back
</a>

<?php include '../../includes/footer.php'; ?>