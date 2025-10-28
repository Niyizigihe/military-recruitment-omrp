<?php
session_start();
include 'connection.php';

$session_id = $_SESSION['session_id'];
$message = $_POST['message'];

$sql = "INSERT INTO messages (session_id, message, sender, timestamp) VALUES ('$session_id', '$message', 'user', NOW())";
$conn->query($sql);
?>
