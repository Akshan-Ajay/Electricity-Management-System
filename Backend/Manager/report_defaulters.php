<?php
session_start();
include_once("../Common/session_check.php");
include_once("../Common/db_connection.php");

if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Manager') {
    header("Location: ../login.php");
    exit();
}

// Select from the view instead of calling a stored procedure
$sql = "SELECT * FROM dbo.GetDefaulterList ORDER BY Balance DESC";
$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    die("SQL ERROR: " . print_r(sqlsrv_errors(), true));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Defaulter List</title>

<!-- External CSS -->
<link rel="stylesheet" href="../../Frontend/managerview/defaulter.css?v=2">

</head>
<body>

<h2>Defaulter List (View)</h2>

<div class="table-container">
<table>
<tr>
    <th>Account Number</th>
    <th>Customer Name</th>
    <th>Balance (LKR)</th>
</tr>

<?php while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)): ?>
<tr>
    <td><?= htmlspecialchars($row['AccountNumber']) ?></td>
    <td><?= htmlspecialchars($row['Name']) ?></td>
    <td><?= number_format($row['Balance'],2) ?></td>
</tr>
<?php endwhile; ?>

</table>
</div>

<a class="back-btn" href="manager_dashboard.php">← Back to Dashboard</a>

</body>
</html>