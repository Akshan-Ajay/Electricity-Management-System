<?php
session_start();
include_once(__DIR__ . "/../Common/session_check.php");
include_once(__DIR__ . "/../Common/db_connection.php");

// Only allow Manager
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Manager') {
    header("Location: ../login.php");
    exit();
}

// Fetch Manager details
$managerUsername = $_SESSION['Username'];
$sql = "SELECT UserID, FullName FROM [User] WHERE Username = ?";
$params = [$managerUsername];
$stmt = sqlsrv_query($conn, $sql, $params);
if ($stmt === false) die(print_r(sqlsrv_errors(), true));
$manager = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
$fullName = $manager['FullName'] ?? $managerUsername;

// Default photo
$photo = "../../Frontend/default_profile.png";
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manager Dashboard</title>
    <link rel="stylesheet" href="../../Frontend/managerview/manager_dashboard.css?v=2">
</head>

<body>
<header>
    <img src="../../Frontend/logo.png" alt="Logo" class="logo">
</header>

<div class="admin-photo-section">
    <h2>Manager</h2>
</div>

<div class="container">
    <div class="card"><a href="report_revenue.php">Revenue Reports</a></div>
    <div class="card"><a href="report_defaulters.php">Defaulter List</a></div>
    <div class="card"><a href="report_usage.php">Usage Patterns</a></div>
    <div class="card"><a href="report_customer_summary.php">Customer Summary</a></div>
    <div class="card"><a href="report_analysis.php">Digital Analysis</a></div>
</div>

<div class="logout">
    <a href="../logout.php">Logout</a>
</div>
</body>
</html>
