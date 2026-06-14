<?php
require_once '../../config/database.php';

$user = require_login('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $fullname  = trim($_POST['fullname']);
    $gender    = $_POST['gender'];
    $phone     = trim($_POST['phone']);
    $address   = trim($_POST['address']);
    $join_date = $_POST['join_date'];

    $password = password_hash('123456', PASSWORD_DEFAULT);

    try {

        db()->beginTransaction();

        // Tengeneza account ya login
        $stmt = db()->prepare("
            INSERT INTO users
            (fullname, phone, password, role)
            VALUES (?, ?, ?, 'member')
        ");

        $stmt->execute([
            $fullname,
            $phone,
            $password
        ]);

        $user_id = db()->lastInsertId();

        // Hifadhi taarifa za member
        $stmt = db()->prepare("
            INSERT INTO members
            (user_id, fullname, gender, phone, address, join_date)
            VALUES (?, ?, ?, ?, ?, ?)
        ");

        $stmt->execute([
            $user_id,
            $fullname,
            $gender,
            $phone,
            $address,
            $join_date
        ]);

        db()->commit();

        flash('success', 'Member added successfully');
        redirect('admin/members/index.php');

    } catch(Exception $e){

        db()->rollBack();
        die($e->getMessage());
    }
}
?>

<?php include '../../includes/header.php'; ?>

<div class="container mt-4">

<h3>Add Member</h3>

<form method="POST">

    <div class="mb-3">
        <label>Full Name</label>
        <input type="text" name="fullname" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Gender</label>
        <select name="gender" class="form-control">
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
    </div>

    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Address</label>
        <textarea name="address" class="form-control"></textarea>
    </div>

    <div class="mb-3">
        <label>Join Date</label>
        <input type="date" name="join_date" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success">
        Save Member
    </button>

</form>

</div>

<?php include '../../includes/footer.php'; ?>