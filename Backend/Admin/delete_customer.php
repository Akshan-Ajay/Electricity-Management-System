<?php
session_start();
include '../Backend/config.php';

if(!isset($_SESSION['Role']) || $_SESSION['Role'] !== 'Admin'){
    header("Location: ../Backend/login.php");
    exit();
}

if(isset($_GET['id'])){
    $id = intval($_GET['id']);
    $stmt = sqlsrv_query($conn, "DELETE FROM Customer WHERE CustomerID = ?", [$id]);

    if($stmt){
        header("Location: view_customer.php");
        exit;
    } else {
        echo "Error deleting customer: " . print_r(sqlsrv_errors(), true);
        echo "<br><a href='view_customer.php'>Back</a>";
    }
} else {
    echo "No customer selected. <a href='view_customer.php'>Back</a>";
}
?>
