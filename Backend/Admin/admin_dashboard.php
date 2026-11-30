<?php
session_start();
include_once(__DIR__ . "/../Common/session_check.php");
include_once(__DIR__ . "/../Common/db_connection.php");

// Only allow Admin
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch Admin details using Username
$adminUsername = $_SESSION['Username'];
$sql = "SELECT UserID, FullName FROM [User] WHERE Username = ?";
$params = [$adminUsername];
$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt === false) die(print_r(sqlsrv_errors(), true));
$admin = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
$fullName = $admin['FullName'] ?? $adminUsername;
$adminID = $admin['UserID'];

// Default logo/photo
$logo = "../../Frontend/logo.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../../Frontend/dashboard.css">
</head>
<body>

<header>
    <!-- Title on left -->
    <h2>Admin Dashboard</h2>

    <!-- Logo center -->
    <div class="admin-info">
        <img src="<?php echo $logo; ?>" class="admin-photo" alt="Logo">
    </div>

    <!-- Logout on right -->
    <div class="logout-btn">
        <a href="/ElectricitySystem2/Backend/logout.php">Logout</a>
    </div>
</header>


<!-- Dashboard Cards -->
<div class="container">
    <div class="card"><a href="add_customer.php">Add Customer</a></div>
    <div class="card"><a href="view_customers.php">View Customers</a></div>
    <div class="card"><a href="tariff_management.php">Tariff Management</a></div>
    <div class="card"><a href="assign_meter.php">Assign Meter</a></div>
    <div class="card"><a href="view_staff.php">View Staff</a></div>
    <div class="card"><a href="add_staff.php">Add Staff</a></div>
    <div class="card"><a href="customer_status.php">Status of Customer</a></div>
    <div class="card"><a href="see_complaints.php">See Complaints</a></div>
</div>

</body>
</html>
