<?php
session_start();
include_once("../../Backend/config.php");

// Redirect if not Customer
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Customer') {
    header("Location: ../login.php");
    exit();
}

$accountNumber = $_SESSION['AccountNumber'];

// Fetch latest unpaid bill
$sqlLatest = "SELECT TOP 1 * FROM Bill WHERE AccountNumber = ? AND Status='Unpaid' ORDER BY BillDate DESC";
$params = [$accountNumber];
$options = ["Scrollable" => SQLSRV_CURSOR_KEYSET];
$stmtLatest = sqlsrv_query($conn, $sqlLatest, $params, $options);
$bill = $stmtLatest ? sqlsrv_fetch_array($stmtLatest, SQLSRV_FETCH_ASSOC) : null;

$defaultAmount = $bill['TotalBill'] ?? 0;
$billID = $bill['BillID'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Pay Bill</title>
    <link rel="stylesheet" href="../../Frontend/Customer_view/customer_pay_bills.css">
</head>
<body>

<div class="page-wrapper">

    <!-- Header -->
    <header>
        <div class="header-left">
            <img src="../../Frontend/logo.png" alt="Logo" class="logo">
            <h2>Electricity Dashboard</h2>
        </div>
        <div class="header-right logout-btn">
            <a href="../logout.php">Logout</a>
        </div>
    </header>

    <!-- Payment Container -->
    <div class="payment-container">
        <h2>Pay Your Bill</h2>

        <div class="bill-info">
            <p><strong>Bill ID:</strong> <?= $billID ?: 'N/A' ?></p>
            <p><strong>Account Number:</strong> <?= htmlspecialchars($accountNumber) ?></p>
            <p><strong>Default Amount:</strong> LKR <?= number_format($defaultAmount, 2) ?></p>
        </div>

        <form method="post" action="process_payment.php">
            <input type="hidden" name="billID" value="<?= $billID ?>">
            <input type="hidden" name="accountNumber" value="<?= htmlspecialchars($accountNumber) ?>">

            <label>Amount to Pay (LKR)</label>
            <input type="number" name="amount" value="<?= number_format($defaultAmount, 2, '.', '') ?>" step="0.01" required>

            <label>Card Number</label>
            <input type="text" name="cardNumber" placeholder="XXXX-XXXX-XXXX-XXXX" required>

            <label>Expiry Date</label>
            <input type="text" name="expiryDate" placeholder="MM/YY" required>

            <label>CVV</label>
            <input type="text" name="cvv" placeholder="123" required>

            <input type="submit" value="Pay Now">
        </form>
         <a class="back" href="customer_dashboard.php">← Back to Dashboard</a>
    </div>

    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <p><strong>Electricity Company Ltd.</strong></p>
            <p>123 Main Street, City, Country | Phone: +123 456 789 | Email: support@electricity.com</p>
            <p class="copyright">
                &copy; 2026 Electricity Company. All rights reserved.
            </p>
        </div>
    </footer>

</div>

</body>
</html>
