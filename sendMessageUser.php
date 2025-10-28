<?php
session_start();
include 'connection.php';

$message = $_POST['message'];
$user_id = $_SESSION['id'];
$admin_id = 1; 

$sql = "INSERT INTO messages (sender_id, receiver_id, message, status) 
        VALUES ($user_id, $admin_id, '$message', 'unread')";

if ($conn->query($sql) === TRUE) {
    echo "Message sent successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
?>
