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
$sql = "SELECT * FROM dbo.vw_UsagePatterns ORDER BY [Month] ASC";
$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    die("SQL ERROR: " . print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Usage Patterns Report</title>
<link rel="stylesheet" href="../../Frontend/managerview/usage.css?v=2">
</head>
<body>

<h2>Monthly Usage Patterns Report</h2>

<table>
    <tr>
        <th>Month</th>
        <th>Average Units Consumed</th>
    </tr>
    <?php while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
    <tr>
        <td><?= htmlspecialchars($row['Month']) ?></td>
        <td><?= number_format($row['AvgUnits'], 2) ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<a href="manager_dashboard.php">Back to Dashboard</a>

</body>
</html>
