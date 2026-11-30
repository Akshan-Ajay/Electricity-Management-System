<?php
if(session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html><html><head><link rel="stylesheet" href="/ElectricitySystem/assets/css/style.css"></head><body>
<div style="background:#f0f0f0;padding:8px;margin-bottom:8px;"><strong>Electricity System</strong> - Logged in: <?php echo isset($_SESSION['Username'])?htmlspecialchars($_SESSION['Username']):'Guest'; ?></div>
