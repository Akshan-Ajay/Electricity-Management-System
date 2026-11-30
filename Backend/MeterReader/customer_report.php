<?php
session_start();
include_once(__DIR__ . "/../Common/session_check.php");
include_once(__DIR__ . "/../Common/db_connection.php");

// Only Meter Readers
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'MeterReader') {
    header("Location: ../login.php");
    exit();
}

// Username from session
if (!isset($_SESSION['Username'])) {
    die("<p style='text-align:center;color:red;'>Error: Username not found in session. Please log in again.</p>");
}

$username = $_SESSION['Username'];

/* ----------------------------------------------------
   1. Get Meter Reader ID using scalar function
---------------------------------------------------- */
$sqlUser = "SELECT dbo.fn_GetMeterReaderID(?) AS UserID";
$stmtUser = sqlsrv_query($conn, $sqlUser, [$username]);
if ($stmtUser === false) die(print_r(sqlsrv_errors(), true));

$rowUser = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC);
if (!$rowUser || $rowUser['UserID'] === null) {
    die("<p style='text-align:center;color:red;'>Error: Meter Reader ID not found.</p>");
}

$officerID = $rowUser['UserID'];

/* ----------------------------------------------------
   2. Get Total Assigned Customers using scalar function
---------------------------------------------------- */
$sqlTotal = "SELECT dbo.fn_GetTotalAssignedCustomers(?) AS TotalAssigned";
$stmtTotal = sqlsrv_query($conn, $sqlTotal, [$officerID]);
if ($stmtTotal === false) die(print_r(sqlsrv_errors(), true));

$rowTotal = sqlsrv_fetch_array($stmtTotal, SQLSRV_FETCH_ASSOC);
$totalAssigned = $rowTotal['TotalAssigned'] ?? 0;

/* ----------------------------------------------------
   3. Get Pending Readings using scalar function
---------------------------------------------------- */
$sqlPending = "SELECT dbo.fn_GetPendingReadings(?) AS PendingReadings";
$stmtPending = sqlsrv_query($conn, $sqlPending, [$officerID]);
if ($stmtPending === false) die(print_r(sqlsrv_errors(), true));

$rowPending = sqlsrv_fetch_array($stmtPending, SQLSRV_FETCH_ASSOC);
$pendingReadings = $rowPending['PendingReadings'] ?? 0;

/* ----------------------------------------------------
   4. Fetch Assigned Customers using Stored Procedure
---------------------------------------------------- */
$sqlAssigned = "{CALL dbo.GetAssignedCustomersFull(?)}";
$stmtAssigned = sqlsrv_query($conn, $sqlAssigned, [$officerID]);
if ($stmtAssigned === false) die(print_r(sqlsrv_errors(), true));

$assignedCustomers = [];
while ($row = sqlsrv_fetch_array($stmtAssigned, SQLSRV_FETCH_ASSOC)) {
    $assignedCustomers[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assigned Customers</title>
    <link rel="stylesheet" href="/ElectricitySystem2/Frontend/Meter_Reader/customer_report.css?v=2">
</head>
<body>
<div class="container">
    <h2>Assigned Customers</h2>

    <div class="stats">
        <div class="stat">Total Assigned: <?= $totalAssigned ?></div>
        <div class="stat">Pending Readings: <?= $pendingReadings ?></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Account Number</th>
                <th>Name</th>
                <th>Address</th>
                <th>Phone</th>
                <th>Meter Number</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($assignedCustomers)): ?>
                <tr><td colspan="5" style="text-align:center;">No Assigned Customers</td></tr>
            <?php else: ?>
                <?php foreach ($assignedCustomers as $c): ?>
                    <tr>
                        <td><?= htmlspecialchars($c['AccountNumber']) ?></td>
                        <td><?= htmlspecialchars($c['Name']) ?></td>
                        <td><?= htmlspecialchars($c['Address']) ?></td>
                        <td><?= htmlspecialchars($c['Phone']) ?></td>
                        <td><?= htmlspecialchars($c['MeterNumber']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>

    <a class="back-link" href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
