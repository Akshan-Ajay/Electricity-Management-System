<?php
session_start();
include_once("../config.php");
include_once("../common/session_check.php");

// Only Admin access
if(!isset($_SESSION['Role']) || $_SESSION['Role'] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

$searchAccount = "";
$customers = array();

// Determine query
if(isset($_GET['search']) && $_GET['search'] !== ""){
    $searchAccount = $_GET['search'];

    // Use table-valued function
    $sql = "SELECT * FROM dbo.fn_GetCustomerByAccountNumber(?)";
    $params = array($searchAccount);
    $stmt = sqlsrv_query($conn, $sql, $params);

} else {
    // Default: show all customers
    $sql = "SELECT * FROM Customer";
    $stmt = sqlsrv_query($conn, $sql);
}

// Check for errors
if(!$stmt){
    die(print_r(sqlsrv_errors(), true));
}

// Fetch all results into an array
while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
    $customers[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer List</title>
    <link rel="stylesheet" href="../../Frontend/view_customers.css">
</head>
<body>

<h2>Customer List</h2>

<!-- Search Bar -->
<div class="search-box">
    <form method="GET">
        <input type="text" name="search" placeholder="Search by Account Number" value="<?= htmlspecialchars($searchAccount) ?>">
        <button class="btn" type="submit">Search</button>
        <a href="view_customers.php" class="btn">Reset</a>
    </form>
</div>

<!-- Customer Table -->
<table>
    <tr>
        <th>Account Number</th>
        <th>Name</th>
        <th>Address</th>
        <th>Phone</th>
        <th>Email</th>
        <th>Action</th>
    </tr>

    <?php if(count($customers) > 0): ?>
        <?php foreach($customers as $row): ?>
            <tr>
                <td><?= htmlspecialchars($row['AccountNumber']); ?></td>
                <td><?= htmlspecialchars($row['Name']); ?></td>
                <td><?= htmlspecialchars($row['Address']); ?></td>
                <td><?= htmlspecialchars($row['Phone']); ?></td>
                <td><?= htmlspecialchars($row['Email']); ?></td>
                <td>
                    <a class="update-btn" href="update_customer.php?acc=<?= $row['AccountNumber'] ?>">Update</a>
                </td>
            </tr>
        <?php endforeach; ?>
    <?php else: ?>
        <tr>
            <td colspan="6" class="no-data">No Customer Found</td>
        </tr>
    <?php endif; ?>
</table>

<a class="back-btn" href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
