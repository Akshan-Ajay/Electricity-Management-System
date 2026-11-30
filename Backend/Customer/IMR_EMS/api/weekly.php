<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../db_connection.php';

$sql = "{CALL dbo.sp_GetWeeklyConsumption()}";
$stmt = sqlsrv_query($conn, $sql);

$curr = [];
$prev = [];

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $day = $row['day']->format('Y-m-d');
    if ($row['week'] === 'current_week') {
        $curr[$day] = round((float)$row['consumption'], 4);
    } else {
        $prev[$day] = round((float)$row['consumption'], 4);
    }
}

// Prepare labels for 7 days
$today = new DateTime('today');
$labels = $curr_values = $prev_values = [];

for ($i = 6; $i >= 0; $i--) {
    $d = (clone $today)->modify("-$i days")->format('Y-m-d');
    $labels[] = $d;
    $curr_values[] = $curr[$d] ?? 0.0;
    $prev_values[] = $prev[(clone $today)->modify("-".($i+7)." days")->format('Y-m-d')] ?? 0.0;
}

echo json_encode([
    "labels" => $labels,
    "current_week" => $curr_values,
    "previous_week" => $prev_values
]);
?>
