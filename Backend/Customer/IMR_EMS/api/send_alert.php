<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../db_connection.php';

$input = json_decode(file_get_contents('php://input'), true);
$level = $input['level'] ?? 'warning';
$message = $input['message'] ?? 'High usage detected';
$to = $input['to'] ?? 'you@example.com';

// Log alert to database
$insert_sql = "INSERT INTO SimAlertLogs (AlertAt, Level, Message) VALUES (?, ?, ?)";
$params = [date('Y-m-d H:i:s'), $level, $message];
sqlsrv_query($conn, $insert_sql, $params);

// Optional: send PHP mail if configured
$sent = false;
if (function_exists('mail')) {
    $subject = "Electricity Alert: $level";
    $headers = "From: noreply@yourdomain.com\r\n";
    $sent = mail($to, $subject, $message, $headers);
}

echo json_encode(['sent' => (bool)$sent, 'to' => $to, 'level' => $level]);
?>
