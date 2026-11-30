<?php
session_start();
include_once("../config.php");

// Admin check
if(!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Admin'){
    header("Location: ../login.php");
    exit();
}

// Get staff ID
if(!isset($_GET['id'])){
    die("Staff ID not provided.");
}
$staffID = intval($_GET['id']);

// Handle form submission
if(isset($_POST['update'])){
    $username = $_POST['username'];
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $role = $_POST['role'];

    // Update staff directly using SQL
    $updateQuery = "
        UPDATE [User]
        SET Username = ?, FullName = ?, Email = ?, Role = ?
        WHERE UserID = ?
    ";
    $updateStmt = sqlsrv_query($conn, $updateQuery, [$username, $fullname, $email, $role, $staffID]);

    if(!$updateStmt){
        die("Error updating staff: " . print_r(sqlsrv_errors(), true));
    }

    header("Location: view_staff.php");
    exit();
}

// Fetch staff details
$fetchStmt = sqlsrv_query($conn, "SELECT * FROM dbo.fn_GetStaffByID(?)", [$staffID]);
if(!$fetchStmt){
    die("Error fetching staff: " . print_r(sqlsrv_errors(), true));
}

$staff = sqlsrv_fetch_array($fetchStmt, SQLSRV_FETCH_ASSOC);
if(!$staff){
    die("Staff not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Staff</title>
<style>
/* Global */
body {
    font-family: Arial, sans-serif;
    background-color: #111;
    color: #FFD700;
    margin: 0;
    padding: 0;
}

/* Container */
.container {
    max-width: 500px;
    margin: 60px auto;
    padding: 30px;
    background-color: #1A1A1A;
    border: 2px solid #FFD700;
    border-radius: 12px;
    box-shadow: 0 0 20px rgba(255,215,0,0.2);
}

/* Form elements */
input, select {
    width: 100%;
    padding: 10px;
    margin: 10px 0 20px;
    border-radius: 6px;
    border: 1px solid #FFD700;
    background-color: #111;
    color: #FFD700;
}

input::placeholder {
    color: #FFD700;
    opacity: 0.7;
}

button {
    padding: 12px 20px;
    background-color: #FFD700;
    color: #000;
    font-weight: bold;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.2s;
}

button:hover {
    background-color: #FFA500;
}

/* Links */
a {
    display: inline-block;
    margin-top: 15px;
    color: #FFD700;
    text-decoration: none;
}

a:hover {
    color: #FFA500;
}

/* Form title */
h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 28px;
    font-weight: bold;
    color: #FFD700;
}

/* Hover animation for container */
.container:hover {
    box-shadow: 0 0 30px rgba(255,215,0,0.5);
    transform: translateY(-3px);
    transition: 0.3s;
}
</style>
</head>
<body>
<div class="container">
    <h2>Edit Staff Details</h2>
    <form method="post">
        <label>Username:</label>
        <input type="text" name="username" value="<?= htmlspecialchars($staff['Username']) ?>" required>

        <label>Full Name:</label>
        <input type="text" name="fullname" value="<?= htmlspecialchars($staff['FullName']) ?>" required>

        <label>Email:</label>
        <input type="email" name="email" value="<?= htmlspecialchars($staff['Email']) ?>" required>

        <label>Role:</label>
        <select name="role" required>
            <option value="Admin" <?= $staff['Role']=="Admin"?"selected":"" ?>>Admin</option>
            <option value="MeterReader" <?= $staff['Role']=="MeterReader"?"selected":"" ?>>Meter Reader</option>
            <option value="BillingClerk" <?= $staff['Role']=="BillingClerk"?"selected":"" ?>>Billing Clerk</option>
        </select>

        <button type="submit" name="update">Update</button>
    </form>
    <a href="view_staff.php">Back to Staff List</a>
</div>
</body>
</html>
