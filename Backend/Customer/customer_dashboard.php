<?php
session_start();
include_once("../config.php");
include_once("../common/session_check.php");

if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Customer') {
    header("Location: ../login.php");
    exit();
}

$accountNumber = $_SESSION['AccountNumber'];
$notifications = [];
$markReadMsg = "";

// Mark a notification as read if requested
if (isset($_GET['markReadID'])) {
    $notifID = intval($_GET['markReadID']);
    $stmtMark = sqlsrv_query($conn, "{CALL dbo.MarkNotificationAsRead(?)}", [$notifID]);
    if ($stmtMark === false) {
        $markReadMsg = "❌ Error marking notification as read: " . print_r(sqlsrv_errors(), true);
    } else {
        $markReadMsg = "✅ Notification marked as read.";
    }
}

// Fetch unread notifications
$stmtNotify = sqlsrv_query($conn, "{CALL dbo.GetUnreadNotifications(?)}", [$accountNumber]);
if ($stmtNotify === false) {
    die("SQL Error: " . print_r(sqlsrv_errors(), true));
}

while ($row = sqlsrv_fetch_array($stmtNotify, SQLSRV_FETCH_ASSOC)) {
    $notifications[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Dashboard</title>
<link rel="stylesheet" href="/ElectricitySystem2/Frontend/Customer_view/customer_dashboard.css">
</head>

<body>

<!-- ===== HEADER ===== -->
<header>
    <div class="header-left">
        <img src="/ElectricitySystem2/Frontend/logo.png" alt="Logo" class="logo">
    </div>
    <div class="header-right logout-btn">
        <a href="../logout.php">Logout</a>
    </div>
</header>

<!-- ===== NOTIFICATIONS ===== -->
<div class="dashboard-wrapper">

    <?php if($markReadMsg): ?>
        <div class="msg"><?= htmlspecialchars($markReadMsg) ?></div>
    <?php endif; ?>

    <?php if (!empty($notifications)): ?>
    <div class="notification-banner">
        <h3 class="notif-title">Notifications</h3>

        <?php foreach($notifications as $n): ?>
            <div class="notification-item">
                <div class="notif-text">
                    <p class="notif-message">
                        <?= htmlspecialchars($n['Message']) ?>
                        <?php if(!empty($n['Link'])): ?>
                            <a href="<?= htmlspecialchars($n['Link']) ?>" class="view-link">View</a>
                        <?php endif; ?>
                    </p>
                    <small class="notif-time">
                        <?= $n['CreatedAt']->format('Y-m-d H:i') ?>
                    </small>
                </div>
                <form method="get">
                    <input type="hidden" name="markReadID" value="<?= $n['NotificationID'] ?>">
                    <button type="submit" class="mark-btn">✓</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- ===== WELCOME ===== -->
    <div class="welcome-section">
        <h2>Welcome, <?= htmlspecialchars($_SESSION['Username']) ?></h2>
        <p class="acc-info">Account Number: <?= htmlspecialchars($accountNumber) ?></p>
    </div>

    <!-- ===== DASHBOARD CARDS ===== -->
    <div class="container">

        <div class="card">
            <h3>View Balance</h3>
            <a href="customer_view_bills.php" class="open-btn btn-balance">Open</a>
        </div>

        <div class="card">
            <h3>Payment History</h3>
            <a href="customer_payment_history.php" class="open-btn btn-history">Open</a>
        </div>

        <div class="card">
            <h3>Bill Pay</h3>
            <a href="pay_bill.php" class="open-btn btn-pay">Open</a>
        </div>

        <div class="card">
            <h3>Submit Complaint</h3>
            <a href="customer_complaint.php" class="open-btn btn-complaint">Open</a>
        </div>

        <div class="card">
            <h3>Smart Meter System</h3>
            <a href="IMR_EMS/index.php" class="open-btn btn-meter">Open</a>
        </div>

    </div>

</div>

<!-- ===== FOOTER ===== -->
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
