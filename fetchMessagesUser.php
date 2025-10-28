<?php
session_start();
include 'connection.php';

$session_id = $_SESSION['session_id'];

$sql = "SELECT * FROM messages WHERE session_id = '$session_id' ORDER BY timestamp ASC";
$result = $conn->query($sql);

$messages = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = [
            'message' => $row['message'],
            'sender_id' => $row['sender_id']
        ];
    }
}

echo json_encode(['messages' => $messages]);
?>
