<?php
session_start();
include_once("../Common/session_check.php");
include_once("../Common/db_connection.php");

// Only Manager
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Manager') {
    header("Location: ../login.php");
    exit();
}

// Query the view directly
$sql = "SELECT * FROM dbo.vw_CustomerSummary";
$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    die("SQL ERROR: " . print_r(sqlsrv_errors(), true));
}

$row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Summary</title>
<link rel="stylesheet" href="/ElectricitySystem2/Frontend/managerview/report_customer_summary.css?v=2">


</head>
<body>
<div class="container">
<h2>Customer Summary</h2>
<p><strong>Total Customers:</strong> <?= $row['TotalCustomers'] ?></p>
<p><strong>Average Balance (LKR):</strong> <?= number_format($row['AvgBalance'], 2) ?></p>

<a href="manager_dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
