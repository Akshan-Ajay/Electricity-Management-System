<?php
session_start();
if(!isset($_SESSION['Role']) || $_SESSION['Role'] != 'Customer'){
    header("Location: ../Backend/login.php");
    exit();
}

include "../Backend/config.php";

$message = "";
if(isset($_POST['submit'])){
    $desc = $_POST['description'];
    $sql = "INSERT INTO Complaint (CustomerID, SubmittedBy, Description) 
            VALUES ((SELECT CustomerID FROM Customer WHERE Name = ?), 'Customer', ?)";
    $params = [$_SESSION['Username'], $desc];
    $stmt = sqlsrv_query($conn, $sql, $params);
    if($stmt){
        $message = "Complaint submitted successfully!";
    } else {
        $message = "Error submitting complaint.";
    }
}
?>
<h2>Submit Complaint</h2>
<?php if(!empty($message)) echo "<p>$message</p>"; ?>
<form method="post">
    <label>Complaint Description:</label><br>
    <textarea name="description" required></textarea><br><br>
    <input type="submit" name="submit" value="Submit Complaint">
</form>
<a href="customer_dashboard.php">Back to Dashboard</a>
