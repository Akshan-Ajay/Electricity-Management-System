<?php
session_start();
include_once("../Common/session_check.php");
include_once("../Common/db_connection.php");

// Only Billing Clerk
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'BillingClerk') {
    header("Location: ../login.php");
    exit();
}

$readingID = $_GET['readingID'] ?? null;
if (!$readingID) {
    die("No bill selected.");
}

$msg = "";

// Handle payment submission
if (isset($_POST['pay'])) {
    $paymentAmount = floatval($_POST['paymentAmount']);
    $paymentMode = $_POST['paymentMode'] ?? 'Cash';

    if ($paymentAmount <= 0) {
        $msg = "❌ Invalid payment amount.";
    } else {
        // Call MakePayment stored procedure
        $params = [
            [$readingID, SQLSRV_PARAM_IN],
            [$paymentAmount, SQLSRV_PARAM_IN],
            [$paymentMode, SQLSRV_PARAM_IN]
        ];

        $stmt = sqlsrv_query($conn, "{CALL dbo.MakePayment(?, ?, ?)}", $params);

        if ($stmt === false) {
            $msg = "❌ Payment failed: " . print_r(sqlsrv_errors(), true);
        } else {
            $msg = "✅ Payment of LKR " . number_format($paymentAmount, 2) . " recorded successfully!";
            // Refresh page to show updated bill
            header("Refresh:0; url=make_payment.php?readingID=$readingID");
            exit();
        }
    }
}

// Fetch updated bill using fn_GetBillDetails TVF
$tsql = "SELECT * FROM dbo.fn_GetBillDetails(?)";
$params = [$readingID];
$stmt = sqlsrv_query($conn, $tsql, $params);

if ($stmt === false) die("Error fetching bill: " . print_r(sqlsrv_errors(), true));

$bill = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
if (!$bill) die("Bill not found.");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Make Payment - Billing Clerk</title>
    <link rel="stylesheet" href="/ElectricitySystem2/Frontend/billingclerk/billing_make_payment.css?v=2">
</head>
<body>
<div class="container">
    <h2>Make Payment for Account <?= htmlspecialchars($bill['AccountNumber']) ?></h2>

    <?php if($msg) echo "<div class='msg'>$msg</div>"; ?>

    <table>
        <tr><th>Customer Name</th><td><?= htmlspecialchars($bill['Name']) ?></td></tr>
        <tr><th>Meter Number</th><td><?= $bill['MeterNumber'] ?></td></tr>
        <tr><th>Reading Date</th><td><?= $bill['ReadingDate']->format('Y-m-d') ?></td></tr>
        <tr><th>Units</th><td><?= $bill['MonthlyUnits'] ?></td></tr>
        <tr><th>Total Amount</th><td><?= number_format($bill['TotalAmount'],2) ?></td></tr>
        <tr><th>Paid Amount</th><td><?= number_format($bill['PaidAmount'],2) ?></td></tr>
        <tr><th>Balance</th><td><?= number_format($bill['Balance'],2) ?></td></tr>
        <tr><th>Status</th><td><?= htmlspecialchars($bill['Status']) ?></td></tr>
    </table>

    <form method="post">
        <label>Payment Amount (LKR):</label>
        <input type="number" name="paymentAmount" step="0.01" max="<?= $bill['Balance'] ?>" required>

        <label>Payment Mode:</label>
        <select name="paymentMode">
            <option value="Cash">Cash</option>
            <option value="Card">Card</option>
          
        </select>

        <button type="submit" name="pay">Submit Payment</button>
    </form>

    <a href="Payment_Handling.php?account=<?= $bill['AccountNumber'] ?>">Back to Unpaid Bills</a>
    <br>
    <a href="billing_dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
