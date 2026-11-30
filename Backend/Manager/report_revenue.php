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
$sql = "SELECT * FROM dbo.vw_MonthlyRevenue ORDER BY [Month] DESC";
$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    die("SQL ERROR: " . print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Revenue Report</title>
<link rel="stylesheet" href="../../Frontend/managerview/report_revenue.css?v=2">
</head>
<body>

<h2>Monthly Revenue Report</h2>

<table>
    <tr>
        <th>Month</th>
        <th>Revenue Collected (LKR)</th>
    </tr>
    <?php while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
    <tr>
        <td><?= htmlspecialchars($row['Month']) ?></td>
        <td><?= number_format($row['RevenueCollected'], 2) ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<a class="back-btn" href="manager_dashboard.php">Back to Dashboard</a>


</body>
</html>
