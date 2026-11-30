<?php
session_start();
include_once("../config.php");
include_once("../common/session_check.php");

// Only Billing Clerk
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'BillingClerk') {
    header("Location: ../login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Billing Clerk Dashboard</title>
<link rel="stylesheet" href="/ElectricitySystem2/Frontend/billingclerk/billing_dashboard.css?v=4">
</head>
<body>

<!-- Header with Logo -->
<header class="dashboard-header">
    <div class="logo-container">
        <img src="/ElectricitySystem2/Frontend/logo.png" alt="Logo" class="logo">
    </div>
    <div class="header-text">
        <h1>Billing Clerk Dashboard</h1>
        <p>Welcome, <?php echo htmlspecialchars($_SESSION['Username']); ?></p>
    </div>
</header>

<!-- Dashboard Cards -->
<div class="dashboard-container">
    <a href="Payment_Handling.php" class="card">Make Payment</a>
    <a href="billing_clerk_view_bills.php" class="card">View Bills</a>
</div>

<!-- Logout Button -->
<div class="logout-btn">
    <a href="/ElectricitySystem2/Backend/logout.php">Logout</a>
</div>

</body>
</html>
