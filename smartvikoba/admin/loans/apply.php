```php
<?php
include '../auth.php';

$members = mysqli_query(
$conn,
"SELECT * FROM members ORDER BY fullname ASC"
);

if(isset($_POST['save'])){

$member_id = $_POST['member_id'];
$amount = $_POST['amount'];
$interest = $_POST['interest'];
$duration = $_POST['duration'];

mysqli_query($conn,"
INSERT INTO loans(
member_id,
amount,
interest,
duration,
status,
application_date
)
VALUES(
'$member_id',
'$amount',
'$interest',
'$duration',
'pending',
CURDATE()
)
");

header("Location:index.php");
exit();
}

include '../../includes/header.php';
?>

<h2>Loan Application</h2>

<form method="POST">

<select name="member_id" required>

<option value="">
Select Member
</option>

<?php while($m=mysqli_fetch_assoc($members)): ?>

<option value="<?= $m['id']; ?>">
<?= $m['fullname']; ?>
</option>

<?php endwhile; ?>

</select>

<br><br>

<input
type="number"
name="amount"
placeholder="Loan Amount"
required>

<br><br>

<input
type="number"
step="0.01"
name="interest"
placeholder="Interest %"
required>

<br><br>

<input
type="number"
name="duration"
placeholder="Duration (Months)"
required>

<br><br>

<button
type="submit"
name="save">
Submit Loan
</button>

</form>

<?php include '../../includes/footer.php'; ?>
```
