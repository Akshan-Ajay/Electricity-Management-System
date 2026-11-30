<?php
session_start();
include_once("../config.php");

// Admin check
if(!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Admin'){
    header("Location: ../login.php");
    exit();
}

// --------------------
// HANDLE DELETE STAFF
// --------------------
if(isset($_GET['delete_id'])){
    $deleteID = intval($_GET['delete_id']);

    // Call stored procedure
    $delStmt = sqlsrv_query($conn, "{CALL DeleteStaff(?)}", [$deleteID]);

    if(!$delStmt){
        die("Error deleting staff: " . print_r(sqlsrv_errors(), true));
    }

    header("Location: view_staff.php"); // Refresh page
    exit();
}

// --------------------
// FETCH ALL STAFF
// --------------------
// If you want all staff, you can query the [User] table directly or create a function fn_GetAllStaff()
// For demonstration, we'll fetch all staff using the table and ORDER BY
$sql = "SELECT * FROM [User] ORDER BY Role, Username";
$fetchStmt = sqlsrv_query($conn, $sql);

if(!$fetchStmt){
    die("Error fetching staff: " . print_r(sqlsrv_errors(), true));
}

// Fetch all rows into an array
$staffList = array();
while($row = sqlsrv_fetch_array($fetchStmt, SQLSRV_FETCH_ASSOC)){
    $staffList[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Staff List</title>
    <link rel="stylesheet" href="/ElectricitySystem2/Frontend/view_staff.css">
</head>
<body>
<div class="container">
    <h2>Staff List</h2>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Role</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if(count($staffList) > 0): ?>
            <?php foreach($staffList as $r): ?>
                <tr>
                    <td><?= $r['UserID'] ?></td>
                    <td><?= htmlspecialchars($r['Username']) ?></td>
                    <td><?= htmlspecialchars($r['FullName']) ?></td>
                    <td><?= htmlspecialchars($r['Role']) ?></td>
                    <td><?= htmlspecialchars($r['Email']) ?></td>
                    <td>
                        <a class="btn edit" href="edit_staff.php?id=<?= $r['UserID'] ?>">Edit</a>
                        <a class="btn delete" href="view_staff.php?delete_id=<?= $r['UserID'] ?>" onclick="return confirm('Are you sure you want to delete this staff?');">Delete</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="6" class="no-data">No staff found</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    <br>
    <a class="back-btn" href="admin_dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
