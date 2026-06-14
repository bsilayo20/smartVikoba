<?php
require_once 'auth.php';

$user_id = $_SESSION['user_id'];

$member = mysqli_fetch_assoc(
mysqli_query($conn,
"SELECT * FROM members WHERE user_id='$user_id'")
);

if(isset($_POST['update'])){

    $fullname = $_POST['fullname'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    mysqli_query($conn,"
    UPDATE members SET
    fullname='$fullname',
    phone='$phone',
    address='$address'
    WHERE user_id='$user_id'
    ");

    header("Location: profile.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Update Profile</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">

<h3>Update Profile</h3>

<form method="POST">

<input type="text"
name="fullname"
class="form-control mb-3"
value="<?= $member['fullname']; ?>">

<input type="text"
name="phone"
class="form-control mb-3"
value="<?= $member['phone']; ?>">

<textarea
name="address"
class="form-control mb-3"><?= $member['address']; ?></textarea>

<button name="update"
class="btn btn-success">
Update Profile
</button>

</form>

</div>

</body>
</html>