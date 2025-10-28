<?php
session_start();
include 'connection.php';

$session_id = $_SESSION['session_id'];

$sql = "SELECT * FROM messages WHERE session_id = '$session_id' ORDER BY timestamp ASC";
$result = $conn->query($sql);

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = [
        'sender' => $row['sender'],
        'message' => $row['message'],
        'timestamp' => $row['timestamp']
    ];
}

echo json_encode(['messages' => $messages]);
?>
