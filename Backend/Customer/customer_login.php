<?php
session_start();
include_once("../config.php");

$msg = "";

// Handle login submission
if(isset($_POST['login'])) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if(empty($username) || empty($password)) {
        $msg = "<span style='color:red;'>Both fields are required.</span>";
    } else {
        // Check username in CustomerLogin table
        $sql = "SELECT * FROM CustomerLogin WHERE Username = ?";
        $stmt = sqlsrv_query($conn, $sql, [$username]);
        $user = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

        if(!$user) {
            $msg = "<span style='color:red;'>Invalid username or password.</span>";
        } else {
            // Verify password
            if(password_verify($password, $user['Password'])) {
                // Login successful
                $_SESSION['CustomerUsername'] = $user['Username'];
                $_SESSION['AccountNumber'] = $user['AccountNumber'];
                header("Location: customer_dashboard.php");
                exit();
            } else {
                $msg = "<span style='color:red;'>Invalid username or password.</span>";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customer Login</title>
    <style>
        .container { width: 350px; margin: 50px auto; padding: 20px; border: 1px solid #ccc; border-radius: 10px; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type=text], input[type=password] { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 15px; padding: 10px 20px; background-color: #004aad; color: white; border-radius: 5px; cursor:pointer; }
        .msg { margin-bottom: 15px; }
    </style>
</head>
<body>

<div class="container">
    <h2>Customer Login</h2>

    <div class="msg"><?= $msg ?></div>

    <form method="post">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <button type="submit" name="login">Login</button>
    </form>

    <p>Don't have an account? <a href="customer_registration.php">Register here</a></p>
</div>

</body>
</html>
