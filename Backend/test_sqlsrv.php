<?php
$serverName = "localhost\\SQLEXPRESS"; // double backslash is required
$connectionOptions = [
    "Database" => "ElectricityDB",     // your database name
    "Uid" => "sa",                     // SQL Server login
    "PWD" => "YourStrongPassword"      // SQL Server password
];

$conn = sqlsrv_connect($serverName, $connectionOptions);

if($conn){
    echo "Connected successfully!";
}else{
    die(print_r(sqlsrv_errors(), true));
}
?>
