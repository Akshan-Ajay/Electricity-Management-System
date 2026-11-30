<?php
session_start();
include_once("../Common/session_check.php");
include_once("../Common/db_connection.php");

if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Customer') {
    header("Location: ../login.php");
    exit();
}

$accountNumber = $_SESSION['AccountNumber'];

// Fetch tariffs
$tariffs = [];
$stmtTariff = sqlsrv_query($conn, "SELECT TariffID, UnitFrom, UnitTo, Rate, FixedCharges FROM vw_AllTariffs");
if ($stmtTariff === false) die("Error fetching tariffs: " . print_r(sqlsrv_errors(), true));

while ($row = sqlsrv_fetch_array($stmtTariff, SQLSRV_FETCH_ASSOC)) {
    $tariffs[] = $row;
}

// Fetch customer bills
$bills = [];
$stmtBills = sqlsrv_query($conn, "{CALL dbo.GetCustomerBills(?)}", [$accountNumber]);
if ($stmtBills === false) die("Error fetching bills: " . print_r(sqlsrv_errors(), true));

while ($row = sqlsrv_fetch_array($stmtBills, SQLSRV_FETCH_ASSOC)) {
    $units = $row['CurrentReading'] - $row['PreviousReading'];
    $totalBill = 0;

    foreach ($tariffs as $t) {
        $unitFrom = (int)$t['UnitFrom'];
        $unitTo   = (int)$t['UnitTo'];
        $rate     = (float)$t['Rate'];
        $fixed    = (float)$t['FixedCharges'];

        if ($units >= $unitFrom && $units <= $unitTo) {
            $totalBill = ($units * $rate) + $fixed;
            break;
        }
    }

    $paid = floatval($row['PaidAmount']);
    $balance = $totalBill - $paid;

    $bills[] = [
        "ReadingID"   => $row['ReadingID'],
        "ReadingDate" => $row['ReadingDate'] ? $row['ReadingDate']->format('Y-m-d') : '-',
        "Units"       => $units,
        "TotalBill"   => $totalBill,
        "PaidAmount"  => $paid,
        "Balance"     => $balance,
        "Status"      => $row['Status']
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Bills</title>
    <link rel="stylesheet" href="/ElectricitySystem2/Frontend/Customer_view/customer_bills.css?v=2">


</head>
<body>

<header>
    <div class="header-left">
    <img src="/ElectricitySystem2/Frontend/logo.png" alt="Logo" class="logo">
        <h2>Electricity Dashboard</h2>
    </div>
    <div class="header-right logout-btn">
        <a href="../logout.php">Logout</a>
    </div>
</header>

<div class="dashboard-wrapper" style="max-width:1100px; margin:auto; padding:20px;">
    <div class="welcome-section" style="margin-top:20px; text-align:center;">
        <h2>Your Bills</h2>
        <p>Account Number: <?= htmlspecialchars($accountNumber) ?></p>
    </div>

    <table>
        <tr>
            <th>Date</th>
            <th>Units</th>
            <th>Total (LKR)</th>
            <th>Paid (LKR)</th>
            <th>Balance (LKR)</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        <?php foreach ($bills as $b): ?>
        <tr>
            <td><?= $b['ReadingDate'] ?></td>
            <td><?= $b['Units'] ?></td>
            <td><?= number_format($b['TotalBill'],2) ?></td>
            <td><?= number_format($b['PaidAmount'],2) ?></td>
            <td><?= number_format($b['Balance'],2) ?></td>
            <td><?= $b['Status'] ?></td>
            <td>
                <?php if ($b['Balance'] > 0): ?>
                    <a href="pay_bill.php?readingID=<?= $b['ReadingID'] ?>" class="btn-pay">Pay Now</a>
                <?php endif; ?>
                <a href="view_bill.php?readingID=<?= $b['ReadingID'] ?>" target="_blank" class="btn-view">View</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>

    <div style="text-align:center; margin:20px 0;">
        <a href="customer_dashboard.php" class="btn-back">Back to Dashboard</a>
    </div>
</div>

<footer>
    <div class="footer-content">
        <p><strong>Electricity Company Ltd.</strong></p>
        <p>123 Main Street, City, Country | Phone: +123 456 789 | Email: support@electricity.com</p>
        <p class="copyright">
            &copy; 2026 Electricity Company. All rights reserved.
        </p>
    </div>
</footer>

</body>
</html>
