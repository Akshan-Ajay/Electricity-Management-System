<?php
session_start();
include_once(__DIR__ . "/../Common/session_check.php");
include_once(__DIR__ . "/../Common/db_connection.php");

// Admin check
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Admin') {
    header("Location: ../login.php");
    exit();
}

// --- Selected customer ---
$accountNumber = $_GET['accountNumber'] ?? null;

// --- Fetch Customers using view ---
$customers = [];
$stmtCustomers = sqlsrv_query($conn, "SELECT * FROM dbo.vw_AllCustomersForStatus ORDER BY Name ASC");
if(!$stmtCustomers){
    die("Error fetching customers: " . print_r(sqlsrv_errors(), true));
}
while ($row = sqlsrv_fetch_array($stmtCustomers, SQLSRV_FETCH_ASSOC)) {
    $customers[] = $row;
}

// Set default account if none selected
if (!$accountNumber && !empty($customers)) {
    $accountNumber = $customers[0]['AccountNumber'];
}

// --- Fetch Tariffs using view ---
$tariffs = [];
$stmtTariffs = sqlsrv_query($conn, "SELECT * FROM dbo.vw_AllTariffs");
if(!$stmtTariffs){
    die("Error fetching tariffs: " . print_r(sqlsrv_errors(), true));
}
while ($t = sqlsrv_fetch_array($stmtTariffs, SQLSRV_FETCH_ASSOC)) {
    $tariffs[] = $t;
}

// --- Fetch Meter Readings using function ---
$bills = [];
$currentBalance = 0;

if ($accountNumber) {
    $stmtReadings = sqlsrv_query($conn, "SELECT * FROM dbo.fn_GetCustomerReadings(?) ORDER BY ReadingDate ASC", [$accountNumber]);
    if(!$stmtReadings){
        die("Error fetching readings: " . print_r(sqlsrv_errors(), true));
    }

    while ($r = sqlsrv_fetch_array($stmtReadings, SQLSRV_FETCH_ASSOC)) {
        if ($r['ReadingID'] === null) continue;

        $units = $r['CurrentReading'] - $r['PreviousReading'];
        $totalBill = 0;

        foreach ($tariffs as $t) {
            $unitFrom = floatval($t['UnitFrom']);
            $unitTo = floatval($t['UnitTo']) >= 999999 ? PHP_INT_MAX : floatval($t['UnitTo']);
            $rate = floatval($t['Rate']);
            $fixed = floatval($t['FixedCharges']);
            if ($units > $unitFrom && $units <= $unitTo) {
                $totalBill = $units * $rate + $fixed;
                break;
            }
        }

        $currentBalance += $totalBill - $r['PaidAmount'];
        $r['MonthlyUnits'] = $units;
        $r['TotalBill'] = $totalBill;
        $r['CurrentBalance'] = max(0, $currentBalance);
        $bills[] = $r;
    }
}

// --- Get Customer Name ---
$customerName = '';
foreach ($customers as $c) {
    if ($c['AccountNumber'] == $accountNumber) {
        $customerName = $c['Name'];
        break;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Customer Status</title>
<!-- Correct path to external CSS -->
<link rel="stylesheet" href="/ElectricitySystem2/Frontend/style.css">
</head>
<body>
<div class="container">
<h2>Customer Status: <?= htmlspecialchars($customerName) ?> (<?= htmlspecialchars($accountNumber) ?>)</h2>

<form method="get">
    <label>Select Customer: </label>
    <select name="accountNumber" onchange="this.form.submit()">
        <option value="">-- Select Customer --</option>
        <?php foreach ($customers as $c): ?>
            <option value="<?= $c['AccountNumber'] ?>" <?= ($c['AccountNumber'] == $accountNumber) ? 'selected' : '' ?>>
                <?= htmlspecialchars($c['Name']) ?> (<?= $c['AccountNumber'] ?>)
            </option>
        <?php endforeach; ?>
    </select>
</form>

<?php if (!empty($bills)): ?>
    <table>
        <tr>
            <th>Date</th>
            <th>Units</th>
            <th>Total (LKR)</th>
            <th>Paid (LKR)</th>
            <th>Current Balance (LKR)</th>
            <th>Status</th>
        </tr>
        <?php foreach ($bills as $row): ?>
            <tr>
                <td><?= $row['ReadingDate'] ? $row['ReadingDate']->format('Y-m-d') : '-' ?></td>
                <td><?= $row['MonthlyUnits'] ?></td>
                <td><?= number_format($row['TotalBill'], 2) ?></td>
                <td><?= number_format($row['PaidAmount'], 2) ?></td>
                <td><?= number_format($row['CurrentBalance'], 2) ?></td>
                <td class="<?= $row['Status'] == 'Paid' ? 'paid' : 'unpaid' ?>"><?= $row['Status'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>No bills yet for this customer.</p>
<?php endif; ?>

<a class="back-link" href="admin_dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
