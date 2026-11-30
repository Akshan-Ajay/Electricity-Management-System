<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$serverName = "localhost\\SQLEXPRESS"; // Or "AKSHAN\\SQLEXPRESS" if using that host/instance name
$connectionOptions = [
    "Database" => "ElectricityDB",
    "CharacterSet" => "UTF-8",
    "TrustServerCertificate" => true
    // Add "Uid" and "PWD" below only if using SQL Server Authentication instead of Windows Auth
];

$conn = sqlsrv_connect($serverName, $connectionOptions);
if ($conn === false) {
    die("Connection failed: " . print_r(sqlsrv_errors(), true));
} else {
    echo "SQL Server connected successfully!";
}