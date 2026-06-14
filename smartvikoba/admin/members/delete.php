<?php
include '../auth.php';

$id = $_GET['id'];

mysqli_query(
$conn,
"DELETE FROM members
WHERE id='$id'"
);

header("Location:index.php");
exit();
?>