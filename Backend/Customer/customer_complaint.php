<?php
session_start();
include_once("../../Backend/config.php");

// Check if user is logged in and is a Customer
if (!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Customer') {
    header("Location: ../login.php");
    exit();
}

$accountNumber = $_SESSION['AccountNumber'];
$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $issueType = $_POST['issue_type'] ?? '';
    $description = trim($_POST['description']) ?? '';
    $complaintDate = date("Y-m-d H:i:s");

    // Handle photo upload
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

    if (empty($accountNumber)) {
        $message = "⚠ Error: Account number not found. Please login again.";
    } elseif (empty($issueType) || empty($description)) {
        $message = "⚠ Please select issue type and enter description.";
    } else {
        // Call stored procedure
        $stmt = sqlsrv_query(
            $conn,
            "{CALL dbo.AddCustomerComplaint(?, ?, ?, ?, ?, ?)}",
            [$accountNumber, $accountNumber, $issueType, $description, $photoPath, $complaintDate]
        );

        if ($stmt) {
            $message = "✅ Your complaint has been submitted successfully!";
        } else {
            $message = "⚠ Error submitting complaint: " . print_r(sqlsrv_errors(), true);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Submit Complaint</title>
<link rel="stylesheet" href="/ElectricitySystem2/Frontend/Customer_view/customer_complaint.css?v=2">

</head>
<body>
        <!-- Header -->
    <header>
        <div class="header-left">
            <img src="../../Frontend/logo.png" alt="Logo" class="logo">
        </div>
        <div class="header-right logout-btn">
            <a href="../logout.php">Logout</a>
        </div>
    </header>

<div class="form-wrapper">
    <h2>Submit a Complaint</h2>

    <?php if ($message) echo "<p class='message'>$message</p>"; ?>

    <form method="post" enctype="multipart/form-data">

        <label>Issue Type:</label>
        <select name="issue_type" required>
            <option value="">Select Issue</option>
            <option value="Billing Issue">Billing Issue</option>
            <option value="Service Interruption">Service Interruption</option>
            <option value="Meter Problem">Meter Problem</option>
            <option value="Other">Other</option>
        </select>

        <label>Description:</label>
        <textarea name="description" rows="4" placeholder="Describe your complaint..." required></textarea>

        <label>Evidence Photo (Optional):</label>
        <input type="file" name="evidence_photo" accept="image/*">

        <button type="submit">Submit Complaint</button>
    </form>

    <a class="back" href="customer_dashboard.php">← Back to Dashboard</a>
</div>

 <!-- Footer -->
    <footer>
        <div class="footer-content">
            <p><strong>Electricity Company Ltd.</strong></p>
            <p>123 Main Street, City, Country | Phone: +123 456 789 | Email: support@electricity.com</p>
            <p class="copyright">
                &copy; 2026 Electricity Company. All rights reserved.
            </p>
        </div>
    </footer>

</body>

</html>
