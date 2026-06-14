<?php
include '../auth.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT * FROM members WHERE id='$id'"
)
);

if(isset($_POST['update'])){

$member_no = $_POST['member_no'];
$fullname  = $_POST['fullname'];
$gender    = $_POST['gender'];
$phone     = $_POST['phone'];
$address   = $_POST['address'];

mysqli_query(
$conn,
"UPDATE members SET
member_no='$member_no',
fullname='$fullname',
gender='$gender',
phone='$phone',
address='$address'
WHERE id='$id'"
);

header("Location:index.php");
exit();
}
?>

<?php include '../../includes/header.php'; ?>

<form method="POST">

<input type="text"
name="member_no"
value="<?= $data['member_no']; ?>">

<input type="text"
name="fullname"
value="<?= $data['fullname']; ?>">

<input type="text"
name="phone"
value="<?= $data['phone']; ?>">

<textarea
name="address"><?= $data['address']; ?></textarea>

<button
type="submit"
name="update">
Update
</button>

</form>

<?php include '../../includes/footer.php'; ?>