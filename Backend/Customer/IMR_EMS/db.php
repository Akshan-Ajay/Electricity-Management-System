<?php
// db_connection.php
$serverName = "AKSHAN\\SQLEXPRESS";
$connectionOptions = [
    "Database" => "ElectricityDB",
    "Uid" => "sa",
    "PWD" => "YourStrongPassword", // replace with your actual password
    "CharacterSet" => "UTF-8"
];

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die("Database connection failed: " . print_r(sqlsrv_errors(), true));
}
?>
