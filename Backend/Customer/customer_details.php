<?php
session_start();
if(!isset($_SESSION['Role']) || $_SESSION['Role'] != 'MeterReader'){
    header("Location: ../Backend/login.php");
    exit();
}

include "../Backend/config.php";

$sql = "SELECT CustomerID, Name, Address, Phone, Email FROM Customer";
$stmt = sqlsrv_query($conn, $sql);
?>
<h2>Customer Details</h2>
<table border="1">
<tr><th>ID</th><th>Name</th><th>Address</th><th>Phone</th><th>Email</th></tr>
<?php
while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
    echo "<tr>
            <td>{$row['CustomerID']}</td>
            <td>{$row['Name']}</td>
            <td>{$row['Address']}</td>
            <td>{$row['Phone']}</td>
            <td>{$row['Email']}</td>
          </tr>";
}
?>
</table>
<a href="meter_dashboard.php">Back to Dashboard</a>
