<?php
session_start();
include '../connection.php';

$session_id = $_POST['session_id'];
$message = $_POST['message'];
$sender = $_POST['sender'];

$sql = "INSERT INTO messages (session_id, message, sender, timestamp) VALUES ('$session_id', '$message', '$sender', NOW())";
$conn->query($sql);
?>
