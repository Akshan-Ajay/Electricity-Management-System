<?php
include_once(__DIR__ . "/../Common/session_check.php");
include_once(__DIR__ . "/../Common/db_connection.php");

// Only allow Meter Reader
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'MeterReader') {
    header("Location: ../login.php");
    exit();
}

// Get officerID safely
$officerID = null;
if (isset($_SESSION['UserID'])) {
    $officerID = $_SESSION['UserID'];
} elseif (isset($_SESSION['Username'])) {
    $sqlUser = "SELECT UserID FROM [User] WHERE Username = ?";
    $stmtUser = sqlsrv_query($conn, $sqlUser, [$_SESSION['Username']]);
    if ($stmtUser !== false) {
        $rowUser = sqlsrv_fetch_array($stmtUser, SQLSRV_FETCH_ASSOC);
        $officerID = $rowUser['UserID'] ?? null;
    }
}

// Fetch customers from the view
$customerQuery = "SELECT * FROM dbo.vw_AllCustomersForStatus ORDER BY Name";
$customerStmt = sqlsrv_query($conn, $customerQuery);
$custFetchError = $customerStmt ? null : print_r(sqlsrv_errors(), true);

// Handle form submission
$submitError = "";
if (isset($_POST['submit'])) {
    if ($officerID === null) {
        $submitError = "Cannot submit: User not recognized. Please login again.";
    } else {

        $accountNumber = $_POST['account_number'];
        $issueType = $_POST['issue_type'];
        $description = $_POST['description'] ?? '';
        $complaintDate = date("Y-m-d H:i:s");

        // Handle file upload
        $photoPath = null;
        if (!empty($_FILES['evidence_photo']['name']) && $_FILES['evidence_photo']['error'] == 0) {
            $targetDir = __DIR__ . "/uploads/";
            if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

            $fileName = basename($_FILES['evidence_photo']['name']);
            $safeName = time() . "_" . preg_replace('/[^A-Za-z0-9._-]/', '_', $fileName);
            $targetFile = $targetDir . $safeName;

            if (move_uploaded_file($_FILES['evidence_photo']['tmp_name'], $targetFile)) {
                $photoPath = "uploads/" . $safeName;
            }
        }

        // Call stored procedure
        $proc = "{CALL dbo.AddCustomerComplaint(?,?,?,?,?,?)}";
        $params = [$accountNumber, $officerID, $issueType, $description, $photoPath, $complaintDate];

        $stmt = sqlsrv_query($conn, $proc, $params);
        if ($stmt) {
            echo "<script>alert('Complaint submitted successfully!'); window.location='dashboard.php';</script>";
            exit();
        } else {
            $submitError = "Error submitting complaint: " . print_r(sqlsrv_errors(), true);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Submit Complaint</title>
    <link rel="stylesheet" href="/ElectricitySystem2/Frontend/Meter_Reader/compliance_report.css?v=2">
</head>
<body>

<h2 style="text-align:center;">Submit Complaint</h2>

<div class="form-container">

    <?php if ($custFetchError) echo "<p class='error'>$custFetchError</p>"; ?>
    <?php if ($officerID === null) echo "<p class='error'>Warning: Your UserID could not be found. Form is disabled. Please login again.</p>"; ?>
    <?php if ($submitError) echo "<p class='error'>$submitError</p>"; ?>

    <form method="post" enctype="multipart/form-data">
        <label>Customer:</label>
        <select name="account_number" required <?= $officerID === null ? 'disabled' : ''; ?>>
            <option value="">Select Customer</option>
            <?php while ($row = sqlsrv_fetch_array($customerStmt, SQLSRV_FETCH_ASSOC)): ?>
                <option value="<?= $row['AccountNumber']; ?>"><?= htmlspecialchars($row['Name']); ?></option>
            <?php endwhile; ?>
        </select>

        <label>Issue Type:</label>
        <select name="issue_type" required <?= $officerID === null ? 'disabled' : ''; ?>>
            <option value="">Select Issue</option>
            <option value="Meter Tampering">Meter Tampering</option>
            <option value="Broken Meter">Broken Meter</option>
            <option value="Illegal Connection">Illegal Connection</option>
            <option value="Reading Error">Reading Error</option>
        </select>

        <label>Description:</label>
        <textarea name="description" rows="4" placeholder="Optional detailed description..." <?= $officerID === null ? 'disabled' : ''; ?>></textarea>

        <label>Evidence Photo:</label>
        <input type="file" name="evidence_photo" accept="image/*" <?= $officerID === null ? 'disabled' : ''; ?>>

        <button type="submit" name="submit" <?= $officerID === null ? 'disabled' : ''; ?>>Submit Complaint</button>
    </form>

    <div style="margin-top:20px; text-align:center;">
        <a href="dashboard.php">Back to Dashboard</a>
    </div>
</div>

</body>
</html>
