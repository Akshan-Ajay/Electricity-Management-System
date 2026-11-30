<?php
session_start();
include_once("../Common/session_check.php");
include_once("../Common/db_connection.php");

// Only Billing Clerk
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'BillingClerk') {
    header("Location: ../login.php");
    exit();
}

$searchAccount = $_GET['account'] ?? '';
$bills = [];

// Fetch tariffs from view
$tariffs = [];
$tariffQuery = "SELECT TariffID, UnitFrom, UnitTo, Rate, FixedCharges FROM dbo.vw_AllTariffs ORDER BY UnitFrom ASC";
$tariffStmt = sqlsrv_query($conn, $tariffQuery);
if ($tariffStmt === false) die("Error fetching tariffs: " . print_r(sqlsrv_errors(), true));
while ($row = sqlsrv_fetch_array($tariffStmt, SQLSRV_FETCH_ASSOC)) {
    $tariffs[] = [
        'UnitFrom' => floatval($row['UnitFrom']),
        'UnitTo' => floatval($row['UnitTo']),
        'Rate' => floatval($row['Rate']),
        'FixedCharges' => floatval($row['FixedCharges'])
    ];
}

// Fetch customer bills if account is searched
if (!empty($searchAccount)) {
    $stmt = sqlsrv_query($conn, "{CALL dbo.GetCustomerBills(?)}", [$searchAccount]);
    if ($stmt === false) die("Error fetching customer bills: " . print_r(sqlsrv_errors(), true));

    $cumulativeBalance = 0;

    while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {

        $units = $row['CurrentReading'] - $row['PreviousReading'];
        $totalBill = 0;

        // Calculate total bill using tiered tariffs
        foreach ($tariffs as $t) {
            $unitFrom = $t['UnitFrom'];
            $unitTo = ($t['UnitTo'] >= 999999) ? PHP_INT_MAX : $t['UnitTo'];
            if ($units > $unitFrom && $units <= $unitTo) {
                $totalBill = $units * $t['Rate'] + $t['FixedCharges'];
                break;
            }
        }

        $balance = max(0, $totalBill - $row['PaidAmount']);
        $cumulativeBalance += $balance;

        $row['MonthlyUnits'] = $units;
        $row['TotalBill'] = $totalBill;
        $row['Balance'] = $cumulativeBalance;

        $bills[] = $row;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Billing Clerk - Search Unpaid Bills</title>
   <link rel="stylesheet" href="/ElectricitySystem2/Frontend/billingclerk/billing_payment_handling.css?v=2">
</head>
<body>
<h2 style="text-align:center;">Search Customer Bills</h2>

<form method="get">
    <label>Account Number:</label>
    <input type="text" name="account" value="<?= htmlspecialchars($searchAccount) ?>" required>
    <button type="submit">Search</button>
</form>

<?php if (!empty($bills)): ?>
<h3 style="text-align:center;">Unpaid Bills for Account <?= htmlspecialchars($searchAccount) ?></h3>
<table>
    <tr>
        <th>Reading ID</th>
        <th>Reading Date</th>
        <th>Units</th>
        <th>Total Amount (LKR)</th>
        <th>Paid Amount (LKR)</th>
        <th>Cumulative Balance (LKR)</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    <?php foreach ($bills as $bill): ?>
    <tr>
        <td><?= $bill['ReadingID'] ?></td>
        <td><?= $bill['ReadingDate']->format('Y-m-d') ?></td>
        <td><?= $bill['MonthlyUnits'] ?></td>
        <td><?= number_format($bill['TotalBill'], 2) ?></td>
        <td><?= number_format($bill['PaidAmount'], 2) ?></td>
        <td><?= number_format($bill['Balance'], 2) ?></td>
        <td><?= htmlspecialchars($bill['Status']) ?></td>
        <td>
            <?php if ($bill['Balance'] > 0): ?>
                <a href="make_payment.php?readingID=<?= $bill['ReadingID'] ?>">Make Payment</a>
            <?php else: ?>
                -
            <?php endif; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>
<?php elseif (!empty($searchAccount)): ?>
<p style="text-align:center;">No unpaid bills found for this account.</p>
<?php endif; ?>

<br>
<div style="text-align:center;">
    <a href="billing_dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
