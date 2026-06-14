<?php
require_once 'auth.php';

$user_id = $_SESSION['user_id'];

$member = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT * FROM members WHERE user_id='$user_id'")
);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h3>My Profile</h3>

<table class="table table-bordered">

<tr>
<th>Full Name</th>
<td><?= $member['fullname']; ?></td>
</tr>

<tr>
<th>Gender</th>
<td><?= $member['gender']; ?></td>
</tr>

<tr>
<th>Phone</th>
<td><?= $member['phone']; ?></td>
</tr>

<tr>
<th>Address</th>
<td><?= $member['address']; ?></td>
</tr>

<tr>
<th>Join Date</th>
<td><?= $member['join_date']; ?></td>
</tr>

</table>

<a href="update_profile.php"
class="btn btn-primary">
Edit Profile
</a>

<a href="dashboard.php"
class="btn btn-secondary">
Back
</a>

</div>

</body>
</html>