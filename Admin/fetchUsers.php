<?php
session_start();
include '../connection.php';

$sql = "SELECT session_id, MAX(timestamp) as last_message_time, (SELECT message FROM messages WHERE session_id = m.session_id ORDER BY timestamp DESC LIMIT 1) as last_message FROM messages m GROUP BY session_id ORDER BY last_message_time DESC";
$result = $conn->query($sql);

$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = [
        'session_id' => $row['session_id'],
        'last_message' => $row['last_message'],
        'last_message_time' => $row['last_message_time']
    ];
}

echo json_encode(['users' => $users]);
?>
