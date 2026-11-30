<?php
session_start();
include_once("../Common/session_check.php");
include_once("../Common/db_connection.php");

// Only Admin
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Admin') {
    header("Location: ../login.php");
    exit();
}

$msg = '';

if(isset($_POST['addMeter'])){
    $meterNumber = $_POST['meterNumber'];
    $installationDate = $_POST['installationDate'] ?: date('Y-m-d');

    // Insert new meter
    $sql = "INSERT INTO Meter (MeterNumber, InstallationDate) VALUES (?, ?)";
    $stmt = sqlsrv_query($conn, $sql, [$meterNumber, $installationDate]);

    if($stmt){
        $msg = "✅ Meter '$meterNumber' added successfully!";
    } else {
        $msg = "❌ Error: ".print_r(sqlsrv_errors(), true);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Create Meter</title>
    <style>
        body { font-family: Arial; padding: 30px; background: #f8f9fa; }
        .container { background: #fff; padding: 25px; border-radius: 10px; max-width: 400px; margin: auto; box-shadow: 0 3px 15px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #333; margin-bottom: 20px; }
        input, button { padding: 10px; width: 100%; margin: 10px 0; font-size: 16px; }
        button { background: #28a745; color: #fff; border: none; cursor: pointer; }
        button:hover { background: #218838; }
        .msg { font-weight: bold; margin: 10px 0; }
    </style>
</head>
<body>
<div class="container">
    <h2>Add New Meter</h2>
    <?php if($msg) echo "<div class='msg'>$msg</div>"; ?>
    <form method="post">
        <label>Meter Number:</label>
        <input type="text" name="meterNumber" placeholder="Enter Meter Number" required>

        <label>Installation Date (optional):</label>
        <input type="date" name="installationDate">

        <button name="addMeter">Add Meter</button>
    </form>
    <br>
    <a href="admin_dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
