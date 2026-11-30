<?php
session_start();
if(!isset($_SESSION['Role']) || $_SESSION['Role'] != 'Admin') {
    header("Location: /ElectricitySystem/Backend/login.php");
    exit();
}

include_once(__DIR__ . "/../Common/db_connection.php");

// --- Update Complaint Status ---
if(isset($_POST['update_status'])){
    $complaintID = $_POST['complaint_id'];
    $newStatus = $_POST['status'];

    $stmtUpdate = sqlsrv_query($conn, "{CALL UpdateComplaintStatus(?, ?)}", [$complaintID, $newStatus]);
    if($stmtUpdate === false){
        die("Error updating complaint: " . print_r(sqlsrv_errors(), true));
    }
}

// --- Fetch All Complaints ---
$stmt = sqlsrv_query($conn, "{CALL GetAllComplaints}");
if($stmt === false){
    die("Error fetching complaints: " . print_r(sqlsrv_errors(), true));
}

$complaints = [];
while($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)){
    $complaints[] = $row;
}
?>


<!DOCTYPE html>
<html>
<head>
    <title>All Complaints</title>
    <link rel="stylesheet" href="../../Frontend/see_complaints.css?v=2">
</head>
<body>
<h2>All Complaints (Customer & Meter Reader)</h2>
<table>
    <tr>
        <th>Complaint ID</th>
        <th>Submitted By</th>
        <th>Description</th>
        <th>Date Submitted</th>
        <th>Status</th>
        <th>Type</th>
        <th>Action</th>
    </tr>
    <?php foreach($complaints as $row) { ?>
        <tr>
            <td><?= $row['ComplaintID']; ?></td>
            <td><?= htmlspecialchars($row['SubmittedBy']); ?></td>
            <td><?= htmlspecialchars($row['Description']); ?></td>
            <td><?= $row['DateSubmitted'] instanceof DateTime ? $row['DateSubmitted']->format('Y-m-d') : $row['DateSubmitted']; ?></td>
            <td><?= htmlspecialchars($row['Status']); ?></td>
            <td><?= $row['Type']; ?></td>
            <td>
                <form method="post">
                    <input type="hidden" name="complaint_id" value="<?= $row['ComplaintID']; ?>">
                    <select name="status">
                        <option value="Pending" <?= $row['Status']=="Pending" ? "selected" : "" ?>>Pending</option>
                        <option value="Approved" <?= $row['Status']=="Approved" ? "selected" : "" ?>>Approved</option>
                        <option value="Rejected" <?= $row['Status']=="Rejected" ? "selected" : "" ?>>Rejected</option>
                    </select>
                    <input type="submit" name="update_status" value="Update">
                </form>
            </td>
        </tr>
    <?php } ?>
</table>
<a class="back-link" href="admin_dashboard.php">Back to Dashboard</a>
</body>
</html>