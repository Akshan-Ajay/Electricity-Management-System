<?php
session_start();
include_once($_SERVER['DOCUMENT_ROOT'] . "/ElectricitySystem/Backend/config.php");

// Admin check
if(!isset($_SESSION['Role']) || $_SESSION['Role'] != 'Admin'){
    header("Location: /ElectricitySystem/Backend/login.php");
    exit();
}

// Check if id is provided
if(!isset($_GET['id']) || empty($_GET['id'])){
    header("Location: tariff_management.php");
    exit();
}

$tariffID = intval($_GET['id']);

// Delete the record
$sql = "DELETE FROM Tariff WHERE TariffID = ?";
$stmt = sqlsrv_query($conn, $sql, [$tariffID]);

if($stmt){
    $msg = "Tariff deleted successfully!";
} else {
    $msg = "Error deleting tariff: " . print_r(sqlsrv_errors(), true);
}

// Redirect back to tariff management page
header("Location: tariff_management.php?msg=" . urlencode($msg));
exit();
?>
