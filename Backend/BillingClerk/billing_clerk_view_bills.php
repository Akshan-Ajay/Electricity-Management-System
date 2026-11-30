<?php
session_start();
include_once("../common/session_check.php");
include_once("../common/db_connection.php");

// Only Billing Clerk
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'BillingClerk') {
    header("Location: ../login.php");
    exit();
}

// Search filter
$searchAccount = $_GET['accountNumber'] ?? '';

// Fetch bills using TVF
$tsql = "SELECT * FROM dbo.fn_GetAllBills(?)";
$params = [$searchAccount];
$stmt = sqlsrv_query($conn, $tsql, $params);

if ($stmt === false) die("Error fetching bills: " . print_r(sqlsrv_errors(), true));
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Billing Clerk - All Customer Bills</title>
<link rel="stylesheet" href="/ElectricitySystem2/Frontend/billingclerk/billing_common.css?v=2">
</head>
<body>
<div class="container">
<h2>All Customer Bills</h2>

<form method="get" class="search-form">
    <label>Search by Account Number:</label>
    <input type="text" name="accountNumber" placeholder="Enter Account Number" value="<?= htmlspecialchars($searchAccount) ?>">
    <button type="submit">Search</button>
    <a href="billing_clerk_view_bills.php">Reset</a>
</form>

<table>
    <tr>
        <th>Reading ID</th>
        <th>Account Number</th>
        <th>Customer Name</th>
        <th>Meter ID</th>
        <th>Meter Number</th>
        <th>Reading Date</th>
        <th>Units</th>
        <th>Total Amount (LKR)</th>
        <th>Paid Amount</th>
        <th>Balance</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    <?php while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
    <tr>
        <td><?= $row['ReadingID'] ?></td>
        <td><?= htmlspecialchars($row['AccountNumber']) ?></td>
        <td><?= htmlspecialchars($row['CustomerName']) ?></td>
        <td><?= $row['MeterID'] ?></td>
        <td><?= htmlspecialchars($row['MeterNumber']) ?></td>
        <td><?= $row['ReadingDate']->format('Y-m-d') ?></td>
        <td><?= $row['Units'] ?></td>
        <td><?= number_format($row['TotalAmount'],2) ?></td>
        <td><?= number_format($row['PaidAmount'],2) ?></td>
        <td><?= number_format($row['Balance'],2) ?></td>
        <td class="<?= $row['Status']=='Paid'?'status-paid':'status-unpaid' ?>"><?= $row['Status'] ?></td>
        <td>
            <?php if($row['Balance']>0): ?>
                <a class="pay-btn" href="make_payment.php?readingID=<?= $row['ReadingID'] ?>">Pay Now</a>
            <?php else: ?>
                -
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<br>
<a href="billing_dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
