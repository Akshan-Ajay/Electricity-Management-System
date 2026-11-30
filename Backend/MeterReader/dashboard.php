<?php
include_once(__DIR__ . "/../Common/session_check.php");
include_once(__DIR__ . "/../Common/db_connection.php");

// Only Meter Readers
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'MeterReader') {
    header("Location: /ElectricitySystem/login.php");
    exit();
}

$username = $_SESSION['Username'];

/* ---------------------------------------------------------
   1. Get Meter Reader ID using function
--------------------------------------------------------- */
$sqlUser = "SELECT dbo.fn_GetMeterReaderID(?) AS UserID";
$paramsUser = [$username];

$stmtUser = sqlsrv_query($conn, $sqlUser, $paramsUser);
if ($stmtUser === false) {
    die(print_r(sqlsrv_errors(), true));
}

$rowUser = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC);
if (!$rowUser || $rowUser['UserID'] === null) {
    die("Error: Meter Reader ID not found.");
}

$officerID = $rowUser['UserID'];


/* ---------------------------------------------------------
   2. Get Total Assigned Customers using function
--------------------------------------------------------- */
$sqlTotal = "SELECT dbo.fn_GetTotalAssignedCustomers(?) AS Total";
$paramsTotal = [$officerID];

$stmtTotal = sqlsrv_query($conn, $sqlTotal, $paramsTotal);
if ($stmtTotal === false) {
    die(print_r(sqlsrv_errors(), true));
}

$rowTotal = sqlsrv_fetch_array($stmtTotal, SQLSRV_FETCH_ASSOC);
$totalCustomers = $rowTotal['Total'] ?? 0;


/* ---------------------------------------------------------
   3. Get Pending Readings using function
--------------------------------------------------------- */
$sqlPending = "SELECT dbo.fn_GetPendingReadings(?) AS Pending";
$paramsPending = [$officerID];

$stmtPending = sqlsrv_query($conn, $sqlPending, $paramsPending);
if ($stmtPending === false) {
    die(print_r(sqlsrv_errors(), true));
}

$rowPending = sqlsrv_fetch_array($stmtPending, SQLSRV_FETCH_ASSOC);
$pendingReadings = $rowPending['Pending'] ?? 0;

// Now $officerID, $totalCustomers, $pendingReadings are ready to use
?>




<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Meter Reader Dashboard</title>
<link rel="stylesheet" href="/ElectricitySystem2/Frontend/Meter_Reader/reader_dashboard.css?v=2">
<link rel="stylesheet" href="/ElectricitySystem2/Frontend/Meter_Reader/style.css?v=2">
</head>
<body>
<header class="dashboard-header">
    <div class="logo-container">
        <img src="/ElectricitySystem2/Frontend/logo.png" alt="Logo" class="logo">
    </div>
    <div class="header-text">
        <h1>Meter Reader Dashboard</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['Username']); ?></p>
    </div>
</header>




<div class="container">
    <div class="card">
        <h3>Total Assigned Customers</h3>
        <p><?php echo $totalCustomers; ?></p>
        <a href="customer_report.php">View Customers</a>
    </div>
    <div class="card">
        <h3>Submit Readings</h3><br><br>
        <a href="meter_entry.php">Submit Reading</a>
    </div>
    <div class="card">
        <h3>Pending Readings</h3>
        <p><?php echo $pendingReadings; ?></p>
        <a href="reading_history.php">View History</a>
    </div>
    <div class="card">
        <h3>Compliance</h3>
        <a href="compliance_submit.php">Submit Compliance</a>
    </div>
</div>

<div class="logout">
    <a href="/ElectricitySystem2/Backend/logout.php">Logout</a>
</div>
</body>
</html>
