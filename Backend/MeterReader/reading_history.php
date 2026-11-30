<?php
session_start();
include_once(__DIR__ . "/../Common/session_check.php");
include_once(__DIR__ . "/../Common/db_connection.php");

// Only allow Meter Reader
if(!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'MeterReader'){
    header("Location: ../login.php");
    exit();
}

// ✅ Use Username to fetch UserID
if (!isset($_SESSION['Username'])) {
    echo "<p style='text-align:center;color:red;'>Error: Username not found in session. Please log in again.</p>";
    exit();
}

$username = $_SESSION['Username'];

// Fetch UserID from database
$sqlUser = "SELECT UserID FROM [User] WHERE Username = ?";
$stmtUser = sqlsrv_query($conn, $sqlUser, [$username]);
if($stmtUser === false) die(print_r(sqlsrv_errors(), true));

$rowUser = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC);
if(!$rowUser){
    echo "<p style='text-align:center;color:red;'>Error: User not found in database.</p>";
    exit();
}

$officerID = $rowUser['UserID'];

// ✅ CALL STORED PROCEDURE
$sql = "{CALL GetMeterReaderHistory(?)}";
$params = array($officerID);

$stmt = sqlsrv_query($conn, $sql, $params);

if($stmt === false){
    echo "<pre>";
    print_r(sqlsrv_errors());
    echo "</pre>";
    exit();
}
?>
<link rel="stylesheet" href="/ElectricitySystem2/Frontend/Meter_Reader/reading_data_view.css?v=2">
<h2>Meter Reading History</h2>
<table border="1" cellpadding="5">
<tr>
<th>ReadingID</th>
<th>AccountNumber</th>
<th>CustomerName</th>
<th>Address</th>
<th>MeterNumber</th>
<th>ReadingDate</th>
<th>Units</th>
<th>CurrentReading</th>
<th>Status</th>
</tr>

<?php while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
<tr>
<td><?= $row['ReadingID'] ?></td>
<td><?= htmlspecialchars($row['AccountNumber']) ?></td>
<td><?= htmlspecialchars($row['CustomerName']) ?></td>
<td><?= htmlspecialchars($row['Address']) ?></td>
<td><?= htmlspecialchars($row['MeterNumber']) ?></td>
<td><?= ($row['ReadingDate'] instanceof DateTime) ? $row['ReadingDate']->format('Y-m-d') : $row['ReadingDate'] ?></td>
<td><?= $row['Units'] ?></td>
<td><?= $row['CurrentReading'] ?></td>
<td><?= htmlspecialchars($row['Status']) ?></td>
</tr>
<?php endwhile; ?>
</table>
