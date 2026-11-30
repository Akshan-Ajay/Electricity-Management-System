<?php
// api/live.php
header('Content-Type: application/json');
require_once __DIR__ . '/../db_connection.php';

// Fetch latest 60 readings for AccountNumber = 1 (adjust if needed)
$sql = "
    SELECT TOP 60 ReadingDate, CurrentKwh, PowerW
    FROM CustomerMeterReading
    WHERE AccountNumber = 1
    ORDER BY ReadingDate DESC
";
$stmt = sqlsrv_query($conn, $sql);

$rows = [];
while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $rows[] = [
        'time' => $row['ReadingDate']->format('Y-m-d H:i:s'),
        'meter_kwh' => (float)$row['CurrentKwh'],
        'power_w' => (float)$row['PowerW'],
        // Determine status for dashboard colors
        'status' => ((float)$row['PowerW'] < 500 ? 'green' : ((float)$row['PowerW'] < 1200 ? 'yellow' : 'red'))
    ];
}

// Return latest reading for UI focus
$latest = $rows[0] ?? ['time' => date('Y-m-d H:i:s'), 'meter_kwh' => 0, 'power_w' => 0, 'status' => 'green'];

echo json_encode($latest);
