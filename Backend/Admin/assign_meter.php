<?php
session_start();
include_once("../Common/session_check.php");
include_once("../Common/db_connection.php");

// Only Admin
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Admin') {
    header("Location: ../login.php");
    exit();
}

$msg = '';

// --------------------
// FETCH ALL CUSTOMERS
// --------------------
$sqlCustomers = "
    SELECT AccountNumber, Name
    FROM Customer
    ORDER BY AccountNumber
";
$stmtCustomers = sqlsrv_query($conn, $sqlCustomers);
if (!$stmtCustomers) die(print_r(sqlsrv_errors(), true));

// --------------------
// FETCH ALL UNASSIGNED METERS
// --------------------
$sqlMeters = "
    SELECT MeterID, MeterNumber
    FROM Meter
    WHERE AccountNumber IS NULL
    ORDER BY MeterNumber
";
$stmtMeters = sqlsrv_query($conn, $sqlMeters);
if (!$stmtMeters) die(print_r(sqlsrv_errors(), true));

// --------------------
// FETCH ASSIGNED METERS
// --------------------
$sqlAssigned = "
    SELECT M.MeterID, M.MeterNumber, C.AccountNumber, C.Name
    FROM Meter M
    INNER JOIN Customer C ON M.AccountNumber = C.AccountNumber
    ORDER BY C.AccountNumber
";
$stmtAssigned = sqlsrv_query($conn, $sqlAssigned);
if (!$stmtAssigned) die(print_r(sqlsrv_errors(), true));

// --------------------
// ASSIGN METER
// --------------------
if(isset($_POST['assignMeter'])){
    $accountNumber = intval($_POST['accountNumber']);
    $meterID = intval($_POST['meterID']);

    $sqlAssign = "UPDATE Meter SET AccountNumber = ? WHERE MeterID = ?";
    $stmtAssign = sqlsrv_query($conn, $sqlAssign, [$accountNumber, $meterID]);

    $msg = $stmtAssign ? "✅ Meter assigned successfully!" : "❌ Error: ".print_r(sqlsrv_errors(), true);
    header("Refresh:0");
}

// --------------------
// UNASSIGN METER
// --------------------
if(isset($_GET['unassign'])){
    $meterID = intval($_GET['unassign']);
    $sqlUnassign = "UPDATE Meter SET AccountNumber = NULL WHERE MeterID = ?";
    $stmtUnassign = sqlsrv_query($conn, $sqlUnassign, [$meterID]);

    $msg = $stmtUnassign ? "✅ Meter unassigned successfully!" : "❌ Error: ".print_r(sqlsrv_errors(), true);
    header("Refresh:0");
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Assign Meter</title>
    <link rel="stylesheet" href="../../Frontend/assign_meter.css">
</head>
<body>

<div class="container">
    <h2>Assign Meter to Customer</h2>

    <?php if($msg) echo "<div class='msg'>$msg</div>"; ?>

    <form method="post">
        <!-- Select Customer -->
        <label>Select Customer:</label>
        <select name="accountNumber" required>
            <option value="">-- Select Customer --</option>
            <?php while($customer = sqlsrv_fetch_array($stmtCustomers, SQLSRV_FETCH_ASSOC)): ?>
                <option value="<?= $customer['AccountNumber'] ?>">
                    <?= htmlspecialchars($customer['AccountNumber']) ?> - <?= htmlspecialchars($customer['Name']) ?>
                </option>
            <?php endwhile; ?>
        </select>

        <!-- Add New Meter Button -->
        <button type="button" class="add-meter-btn" onclick="window.location.href='create_meter.php'">
            ➕ Add New Meter
        </button>

        <!-- Select Meter -->
        <label>Select Meter:</label>
        <select name="meterID" required>
            <option value="">-- Select Meter --</option>
            <?php while($meter = sqlsrv_fetch_array($stmtMeters, SQLSRV_FETCH_ASSOC)): ?>
                <option value="<?= $meter['MeterID'] ?>">
                    <?= htmlspecialchars($meter['MeterNumber']) ?> (Meter ID: <?= $meter['MeterID'] ?>)
                </option>
            <?php endwhile; ?>
        </select>

        <button name="assignMeter">Assign Meter</button>
    </form>

    <!-- Assigned Meters Table -->
    <h2>Assigned Meters</h2>
    <table>
        <tr>
            <th>Meter ID</th>
            <th>Meter Number</th>
            <th>Customer Account</th>
            <th>Customer Name</th>
            <th>Action</th>
        </tr>
        <?php while($assigned = sqlsrv_fetch_array($stmtAssigned, SQLSRV_FETCH_ASSOC)): ?>
        <tr>
            <td><?= $assigned['MeterID'] ?></td>
            <td><?= htmlspecialchars($assigned['MeterNumber']) ?></td>
            <td><?= $assigned['AccountNumber'] ?></td>
            <td><?= htmlspecialchars($assigned['Name']) ?></td>
            <td><a class="action" href="?unassign=<?= $assigned['MeterID'] ?>" onclick="return confirm('Are you sure you want to unassign this meter?')">Unassign</a></td>
        </tr>
        <?php endwhile; ?>
    </table>

    <br>
    <a href="admin_dashboard.php">Back to Dashboard</a>
</div>

</body>
</html>
