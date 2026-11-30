<?php
session_start();

// Include config file
include_once(__DIR__ . "/../config.php");

$msg = "";

// Form submit
if (isset($_POST['register'])) {

    $accountNumber = trim($_POST['accountNumber']);
    $email = trim($_POST['email']);
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Validation
    if (empty($accountNumber) || empty($email) || empty($username) || empty($password) || empty($confirmPassword)) {
        $msg = "<span style='color:red;'>All fields are required.</span>";
    } elseif (!is_numeric($accountNumber)) {
        $msg = "<span style='color:red;'>Account Number must be a number.</span>";
    } elseif ($password !== $confirmPassword) {
        $msg = "<span style='color:red;'>Passwords do not match.</span>";
    } else {
        $accountNumber = (int)$accountNumber; // cast to integer

        // Check if account exists in Customer table
        $sql = "SELECT * FROM Customer WHERE AccountNumber = ? AND Email = ?";
        $stmt = sqlsrv_query($conn, $sql, [$accountNumber, $email]);

        if ($stmt === false) {
            $msg = "<span style='color:red;'>SQL Error: " . print_r(sqlsrv_errors(), true) . "</span>";
        } else {
            $customer = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

            if (!$customer) {
                $msg = "<span style='color:red;'>Account Number and Email do not match our records.</span>";
            } else {
                // Check username availability
                $sqlCheck = "SELECT * FROM CustomerLogin WHERE Username = ?";
                $stmtCheck = sqlsrv_query($conn, $sqlCheck, [$username]);

                if ($stmtCheck === false) {
                    $msg = "<span style='color:red;'>SQL Error: " . print_r(sqlsrv_errors(), true) . "</span>";
                } elseif (sqlsrv_fetch_array($stmtCheck, SQLSRV_FETCH_ASSOC)) {
                    $msg = "<span style='color:red;'>Username already taken. Try another.</span>";
                } else {
                    // Insert new customer login
                    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                    $sqlInsert = "INSERT INTO CustomerLogin (AccountNumber, Username, Password) VALUES (?, ?, ?)";
                    $stmtInsert = sqlsrv_query($conn, $sqlInsert, [$accountNumber, $username, $hashedPassword]);

                    if ($stmtInsert) {
                        $msg = "<span style='color:green;'>Registration successful! <a href='../login.php'>Login here</a></span>";
                    } else {
                        $msg = "<span style='color:red;'>SQL Error: " . print_r(sqlsrv_errors(), true) . "</span>";
                    }
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Registration</title>
    <style>
        .container { width: 420px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 10px; background: white; }
        label { font-weight: bold; display: block; margin-top: 12px; }
        input { width: 100%; padding: 8px; margin-top: 5px; }
        button { width: 100%; margin-top: 15px; padding: 10px; background: #0057b3; color: white; border-radius: 5px; cursor: pointer; }
        .msg { margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Customer Registration</h2>

    <div class="msg"><?= $msg ?></div>

    <form method="post">

        <label>Account Number</label>
        <input type="text" name="accountNumber" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Confirm Password</label>
        <input type="password" name="confirm_password" required>

        <button type="submit" name="register">Register</button>

    </form>
</div>

</body>
</html>
