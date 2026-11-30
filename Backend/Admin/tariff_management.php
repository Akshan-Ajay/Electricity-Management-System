<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
include_once($_SERVER['DOCUMENT_ROOT'] . "/ElectricitySystem/Backend/config.php");
include_once($_SERVER['DOCUMENT_ROOT'] . "/ElectricitySystem/Backend/common/session_check.php");

// Only Admin
if(!isset($_SESSION['Role']) || $_SESSION['Role'] != 'Admin'){
    header("Location: /ElectricitySystem/Backend/login.php");
    exit();
}

$msg = "";

/* DELETE TARIFF */
if(isset($_GET['delete'])){
    $deleteID = intval($_GET['delete']);
    $delStmt = sqlsrv_query($conn, "{CALL DeleteTariff(?)}", array($deleteID));
    $msg = $delStmt 
        ? "<span class='success'>Tariff deleted successfully!</span>" 
        : "<span class='error'>Error: " . print_r(sqlsrv_errors(), true) . "</span>";
}

/* ADD TARIFF */
if(isset($_POST['submit'])){
    $unitFrom = intval($_POST['unitFrom']);
    $unitTo = ($_POST['unitTo'] === "" || $_POST['unitTo'] === "-" || strtolower($_POST['unitTo']) === 'inf') ? 999999 : intval($_POST['unitTo']);
    $rate = floatval($_POST['rate']);
    $fixedCharges = floatval($_POST['fixedCharges']);

    $addStmt = sqlsrv_query($conn, "{CALL AddTariff(?, ?, ?, ?)}", array($unitFrom, $unitTo, $rate, $fixedCharges));
    $msg = $addStmt 
        ? "<span class='success'>Tariff added successfully!</span>" 
        : "<span class='error'>Error: " . print_r(sqlsrv_errors(), true) . "</span>";
}

/* GET ALL TARIFFS USING VIEW */
$sql = "SELECT * FROM dbo.vw_AllTariffs ORDER BY UnitFrom ASC";  // Query the view
$tariffs = sqlsrv_query($conn, $sql);

if(!$tariffs){
    die("SQL Error: " . print_r(sqlsrv_errors(), true));
}

// Fetch all results into an array
$tariffList = array();
while($row = sqlsrv_fetch_array($tariffs, SQLSRV_FETCH_ASSOC)){
    $tariffList[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Tariff Management</title>
    <style>
        body { font-family: Arial, sans-serif; background: #111; color: #FFD700; margin:0; padding:0;}
        .container { width: 90%; max-width: 1200px; margin: 40px auto; padding:25px; background:#1A1A1A; border-radius:10px;}
        h2,h3 { text-align:center; color:#FFD700; margin-bottom:20px; }
        .tariff-form { display:flex; gap:15px; flex-wrap:wrap; justify-content:center; margin-bottom:30px;}
        .tariff-form input { padding:10px; border:1px solid #FFD700; border-radius:6px; width:180px; background:#111; color:#FFD700;}
        .tariff-form button { padding:10px 20px; border:none; border-radius:6px; cursor:pointer; background:#FFD700; color:#111; font-weight:bold;}
        .tariff-form button:hover { background:#FFA500;}
        table { width:100%; border-collapse: collapse; margin-top:20px;}
        th { background:#FFD700; color:#111; padding:12px; text-align:left;}
        td { padding:10px; border-bottom:1px solid #FFD700;}
        tr:hover { background:#222;}
        .delete-btn { color:#111; background:#FF4500; padding:5px 10px; border-radius:5px; text-decoration:none; font-weight:bold;}
        .delete-btn:hover { background:#c23300; color:#fff;}
        .back-link { display:inline-block; margin-top:20px; background:#FFD700; color:#111; padding:10px 18px; border-radius:6px; text-decoration:none; font-weight:bold;}
        .back-link:hover { background:#FFA500; color:#111;}
        .success { color:#00FF00; font-weight:bold; display:block; text-align:center; margin-bottom:15px;}
        .error { color:#FF3333; font-weight:bold; display:block; text-align:center; margin-bottom:15px;}
    </style>
</head>
<body>
<div class="container">
    <h2>Tariff Management</h2>

    <?php if($msg) echo $msg; ?>

    <!-- Add Tariff Form -->
    <form method="post" class="tariff-form">
        <input type="number" name="unitFrom" placeholder="Unit From (kWh)" required>
        <input type="text" name="unitTo" placeholder="Unit To (kWh) or '-' for above">
        <input type="number" step="0.01" name="rate" placeholder="Rate (LKR/kWh)" required>
        <input type="number" step="0.01" name="fixedCharges" placeholder="Fixed Charge (LKR/month)">
        <button type="submit" name="submit">Add Tariff</button>
    </form>

    <!-- Existing Tariffs -->
    <h3>Existing Tariffs</h3>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Unit From</th>
                <th>Unit To</th>
                <th>Rate</th>
                <th>Fixed Charges</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if(count($tariffList) > 0): ?>
                <?php foreach($tariffList as $t): ?>
                <tr>
                    <td><?= $t['TariffID']; ?></td>
                    <td><?= $t['UnitFrom']; ?></td>
                    <td><?= ($t['UnitTo'] >= 999999) ? 'Above '.$t['UnitFrom'] : $t['UnitTo']; ?></td>
                    <td><?= $t['Rate']; ?></td>
                    <td><?= $t['FixedCharges']; ?></td>
                    <td><a class="delete-btn" href="?delete=<?= $t['TariffID']; ?>" onclick="return confirm('Are you sure?')">Delete</a></td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="no-data">No Tariffs Found</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a class="back-link" href="admin_dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
