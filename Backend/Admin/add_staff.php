<?php
session_start();
include_once("../config.php");

// Admin check
if(!isset($_SESSION['Role']) || $_SESSION['Role'] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

$msg = "";

if(isset($_POST['submit'])){
    $username = htmlspecialchars(trim($_POST['username']));
    $password = $_POST['password'];
    $role = htmlspecialchars(trim($_POST['role']));
    $fullname = htmlspecialchars(trim($_POST['fullname']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));

    // Hash password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Call stored procedure
    $stmt = sqlsrv_query(
        $conn,
        "{CALL AddStaff(?, ?, ?, ?, ?, ?)}",
        [$username, $hashedPassword, $role, $fullname, $email, $phone]
    );

    $msg = $stmt 
        ? "<span class='success'>Staff added successfully!</span>" 
        : "<span class='error'>Error: ".print_r(sqlsrv_errors(), true)."</span>";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Staff</title>
    <link rel="stylesheet" href="../../Frontend/add_staff.css">
</head>
<body>
<div class="container">
    <h2>Add Staff</h2>
    <?php if($msg) echo $msg; ?>
    <form method="post" class="staff-form">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <select name="role" required>
            <option value="">Select Role</option>
            <option value="Admin">Admin</option>
            <option value="MeterReader">Meter Reader</option>
            <option value="BillingClerk">Billing Clerk</option>
        </select>
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email">
        <input type="text" name="phone" placeholder="Phone">
        <button type="submit" name="submit">Add Staff</button>
    </form>
    <a class="back-link" href="admin_dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
