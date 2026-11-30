<?php
session_start();
include_once("../../Backend/config.php");

if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Customer') {
    header("Location: ../login.php");
    exit();
}

$accountNumber = $_SESSION['AccountNumber'];

// ==============================
// Fetch payments via SP
// ==============================
$payments = [];
$stmt = sqlsrv_query($conn, "{CALL dbo.GetCustomerPayments(?)}", [$accountNumber]);
if ($stmt === false) {
    die("Error fetching payment history: " . print_r(sqlsrv_errors(), true));
}

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $payments[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment History</title>
    <link rel="stylesheet" href="/ElectricitySystem2/Frontend/Customer_view/customer_payment_history.css?v=2">

</head>

<body>
    <header>
    <div class="header-left">
    <img src="/ElectricitySystem2/Frontend/logo.png" alt="Logo" class="logo">
    </div>
    <div class="header-right logout-btn">
        <a href="../logout.php">Logout</a>
    </div>
</header>
<div class="history-container">
    <h2>Your Payment History</h2>
    <table>
        <tr>
            <th>Payment ID</th>
            <th>Bill ID</th>
            <th>Date & Time</th>
            <th>Amount Paid (LKR)</th>
            <th>Payment Mode</th>
        </tr>
        <?php foreach ($payments as $p): ?>
        <tr>
            <td><?= $p['PaymentID'] ?></td>
            <td><?= $p['BillID'] ?></td>
            <td><?= $p['PaymentDate'] ? $p['PaymentDate']->format("Y-m-d H:i") : 'N/A' ?></td>
            <td><?= number_format($p['Amount'], 2) ?></td>
            <td><?= htmlspecialchars($p['PaymentMode'] ?? 'Card') ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <a class="back-btn" href="customer_dashboard.php">Back to Dashboard</a>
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
