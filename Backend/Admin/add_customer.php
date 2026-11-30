<?php
session_start();
include_once("../config.php");

// Only allow Admin
if(!isset($_SESSION['Role']) || $_SESSION['Role'] != 'Admin'){
    header("Location: ../login.php");
    exit();
}

$msg = "";
$msgClass = "";

if(isset($_POST['submit'])){
    $name = htmlspecialchars(trim($_POST['name']));
    $address = htmlspecialchars(trim($_POST['address']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $email = htmlspecialchars(trim($_POST['email']));

    // CALL stored procedure
    $sql = "{CALL AddCustomer(?, ?, ?, ?)}";
    $params = array($name, $address, $phone, $email);

    $stmt = sqlsrv_query($conn, $sql, $params);

    if($stmt){
        // Fetch returned AccountNumber
        $row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC);
        $accountNumber = $row['AccountNumber'];

        $msg = "Customer added successfully! Account Number: $accountNumber";
        $msgClass = "success";
    } else {
        $msg = "Error adding customer: " . print_r(sqlsrv_errors(), true);
        $msgClass = "error";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Customer</title>
    <link rel="stylesheet" href="../../Frontend/add_customer.css">
</head>
<body>

<h2>Add Customer</h2>

<?php if($msg): ?>
    <p class="<?php echo $msgClass; ?>"><?php echo $msg; ?></p>
<?php endif; ?>

<form method="post">
    <input type="text" name="name" placeholder="Name" required>
    <input type="text" name="address" placeholder="Address">
    <input type="text" name="phone" placeholder="Phone">
    <input type="email" name="email" placeholder="Email">
    <input type="submit" name="submit" value="Add Customer">
</form>

<a class="back-btn" href="admin_dashboard.php">Back to Dashboard</a>

</body>
</html>
