```php
<?php
include '../auth.php';

$loans = mysqli_query($conn,"
SELECT
loans.id,
members.fullname,
loans.amount
FROM loans
JOIN members
ON loans.member_id = members.id
WHERE loans.status='approved'
");

if(isset($_POST['save'])){

    $loan_id = $_POST['loan_id'];
    $amount = $_POST['amount'];
    $payment_date = $_POST['payment_date'];

    $loan = mysqli_fetch_assoc(
        mysqli_query(
            $conn,
            "SELECT * FROM loans WHERE id='$loan_id'"
        )
    );

    $member_id = $loan['member_id'];

    mysqli_query($conn,"
    INSERT INTO repayments(
    loan_id,
    member_id,
    amount,
    payment_date
    )
    VALUES(
    '$loan_id',
    '$member_id',
    '$amount',
    '$payment_date'
    )
    ");

    header("Location:index.php");
    exit();
}

include '../../includes/header.php';
?>

<h2>Record Loan Repayment</h2>

<form method="POST">

<label>Select Loan</label>

<select name="loan_id" required>

<option value="">
Select Loan
</option>

<?php while($loan=mysqli_fetch_assoc($loans)): ?>

<option value="<?= $loan['id']; ?>">
<?= $loan['fullname']; ?>
- Loan:
<?= number_format($loan['amount'],2); ?>
</option>

<?php endwhile; ?>

</select>

<br><br>

<input
type="number"
step="0.01"
name="amount"
placeholder="Amount Paid"
required>

<br><br>

<input
type="date"
name="payment_date"
required>

<br><br>

<button
type="submit"
name="save">
Save Payment
</button>

</form>

<?php include '../../includes/footer.php';  
$total_due =
$loan['amount'] +
($loan['amount'] * $loan['interest']/100);

$paid = mysqli_fetch_assoc(
mysqli_query(
$conn,
"SELECT SUM(amount) AS total
FROM repayments
WHERE loan_id='$loan_id'"
)
);

if(($paid['total'] ?? 0) >= $total_due){

mysqli_query(
$conn,
"UPDATE loans
SET status='completed'
WHERE id='$loan_id'"
);

}
?>