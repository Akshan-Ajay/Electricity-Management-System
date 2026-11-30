<?php
session_start();
include_once("../../config.php");

// QUERY
$sql = "
SELECT 
    MR.ReadingID,
    C.AccountNumber,
    C.FirstName + ' ' + C.LastName AS CustomerName,
    C.Address,
    C.Balance,
    M.MeterNumber,
    MR.ReadingDate,
    MR.Units,
    MR.CurrentReading,
    MR.Status
FROM MeterReading MR
INNER JOIN Meter M ON MR.MeterID = M.MeterID
INNER JOIN Customer C ON M.AccountNumber = C.AccountNumber
ORDER BY MR.ReadingDate DESC
";

$stmt = sqlsrv_query($conn, $sql);

if ($stmt === false) {
    echo "<h3>SQL ERROR:</h3>";
    die(print_r(sqlsrv_errors(), true));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Meter Reading History</title>
    <link rel="stylesheet" href="/ElectricitySystem2/Frontend/Meter_Reader/reading_data_view.css">
    <link rel="stylesheet" href="/ElectricitySystem2/Frontend/Meter_Reader/style.css">
</head>
<body>

<h2>Meter Reading History</h2>

<table>
    <thead>
        <tr>
            <th>Reading ID</th>
            <th>Account Number</th>
            <th>Customer Name</th>
            <th>Address</th>
            <th>Balance (LKR)</th>
            <th>Meter Number</th>
            <th>Reading Date</th>
            <th>Units</th>
            <th>Current Reading</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>

    <?php while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) { ?>
        <tr>
            <td><?= $row['ReadingID'] ?></td>
            <td><?= $row['AccountNumber'] ?></td>
            <td><?= $row['CustomerName'] ?></td>
            <td><?= $row['Address'] ?></td>
            <td><?= number_format($row['Balance'], 2) ?></td>
            <td><?= $row['MeterNumber'] ?></td>
            <td><?= $row['ReadingDate']->format('Y-m-d') ?></td>
            <td><?= $row['Units'] ?></td>
            <td><?= $row['CurrentReading'] ?></td>
            <td><?= $row['Status'] ?></td>
        </tr>
    <?php } ?>

    </tbody>
</table>

</body>
</html>
