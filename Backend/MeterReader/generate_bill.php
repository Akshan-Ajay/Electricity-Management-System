<?php
session_start();
include_once("../Common/session_check.php");
include_once("../Common/db_connection.php");

// Only Admin can generate bills
if (!isset($_SESSION['Role']) || $_SESSION['Role'] != 'Admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch all customers
$customerStmt = sqlsrv_query($conn, "SELECT AccountNumber, Name FROM Customer ORDER BY Name ASC");
if (!$customerStmt) die(print_r(sqlsrv_errors(), true));

$msg = "";

if (isset($_POST['submit'])) {
    $customerID = $_POST['customerID']; // AccountNumber
    $unitsConsumed = floatval($_POST['unitsConsumed']);

    // Example: simple tariff
    $unitPrice = 40; // LKR per unit
    $fixedCharge = 100; // LKR fixed

    // Calculate amount
    $amount = $unitsConsumed * $unitPrice + $fixedCharge;

    // Insert into Bill table (no MonthUnits, no OfficerID)
    $insertSql = "INSERT INTO Bill (CustomerID, BillDate, UnitsConsumed, Amount, Status)
                  VALUES (?, GETDATE(), ?, ?, 'Unpaid')";
    $insertStmt = sqlsrv_query($conn, $insertSql, [$customerID, $unitsConsumed, $amount]);

    if ($insertStmt) {
        $msg = "Bill generated successfully! Amount: LKR $amount";
    } else {
        $msg = "Error: " . print_r(sqlsrv_errors(), true);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Generate Bill</title>
</head>
<body>
<h2>Generate Bill</h2>

<?php if($msg) echo "<p>$msg</p>"; ?>

<form method="post">
    <label>Select Customer:</label>
    <select name="customerID" required>
        <option value="">--Choose Customer--</option>
        <?php while($row = sqlsrv_fetch_array($customerStmt, SQLSRV_FETCH_ASSOC)){ ?>
            <option value="<?php echo $row['AccountNumber']; ?>">
                <?php echo htmlspecialchars($row['Name'])." (".$row['AccountNumber'].")"; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>
    <label>Units Consumed:</label>
    <input type="number" name="unitsConsumed" min="0" step="0.01" required>
    <br><br>
    <input type="submit" name="submit" value="Generate Bill">
</form>

<a href="admin_dashboard.php">Back to Dashboard</a>
</body>
</html>
