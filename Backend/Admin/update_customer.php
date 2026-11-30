<?php
session_start();

include_once("../config.php");
include_once("../common/session_check.php");

if(!isset($_SESSION['Role']) || $_SESSION['Role'] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

// Get Account Number
if (!isset($_GET['acc']) || empty($_GET['acc'])) {
    die("Invalid request!");
}

$acc = $_GET['acc'];

// Fetch customer data
$sql = "SELECT * FROM Customer WHERE AccountNumber = ?";
$stmt = sqlsrv_query($conn, $sql, [$acc]);
$customer = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);

if (!$customer) {
    die("Customer not found!");
}

$msg = "";

// If Update Form Submitted
if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];

    $updateSQL = "UPDATE Customer SET Name = ?, Address = ?, Phone = ?, Email = ? 
                  WHERE AccountNumber = ?";

    $updateStmt = sqlsrv_query($conn, $updateSQL, [$name, $address, $phone, $email, $acc]);

    if ($updateStmt) {
        $msg = "<p style='color:green;'>✔ Customer updated successfully!</p>";

        // Refresh updated values
        $stmt = sqlsrv_query($conn, $sql, [$acc]);
        $customer = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
    } else {
        $msg = "<p style='color:red;'>❌ Error updating: " . print_r(sqlsrv_errors(), true) . "</p>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Customer</title>
    <link rel="stylesheet" href="../../Frontend/update_customer.css">


</head>
<body>

<div class="container">
    <h2>Update Customer (<?= $acc ?>)</h2>

    <?= $msg ?>

    <form method="post">

        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($customer['Name']) ?>" required>

        <label>Address</label>
        <input type="text" name="address" value="<?= htmlspecialchars($customer['Address']) ?>" required>

        <label>Phone</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($customer['Phone']) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($customer['Email']) ?>" required>

        <button type="submit" name="update">Update Customer</button>

    </form>

    <a class="back-btn" href="view_customers.php">← Back to Customer List</a>
</div>

</body>
</html>
