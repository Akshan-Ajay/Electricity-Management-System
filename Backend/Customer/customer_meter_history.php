<?php
session_start();
if(!isset($_SESSION['Role']) || $_SESSION['Role'] != 'Customer'){
    header("Location: ../Backend/login.php");
    exit();
}

include "../Backend/config.php";

$sql = "SELECT m.MeterNumber, mr.ReadingDate, mr.Units
        FROM MeterReading mr
        JOIN Meter m ON mr.MeterID = m.MeterID
        JOIN Customer c ON m.CustomerID = c.CustomerID
        WHERE c.Name = ?
        ORDER BY mr.ReadingDate DESC";
$params = [$_SESSION['Username']];
$stmt = sqlsrv_query($conn, $sql, $params);
?>
<h2>Meter Reading History</h2>
<table border="1">
<tr>
    <th>Meter Number</th>
    <th>Reading Date</th>
    <th>Units</th>
</tr>
<?php
while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
    echo "<tr>
        <td>{$row['MeterNumber']}</td>
        <td>{$row['ReadingDate']->format('Y-m-d')}</td>
        <td>{$row['Units']}</td>
    </tr>";
}
?>
</table>
<a href="customer_dashboard.php">Back to Dashboard</a>
