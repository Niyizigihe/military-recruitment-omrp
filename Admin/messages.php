<?php
include("../connection.php");
// Function to fetch and display the list of users with their latest messages and unread counts
function displayUsers() {
    global $conn;
    $sql = "SELECT DISTINCT sender, MAX(timestamp) AS last_message_time, COUNT(*) AS unread FROM messages GROUP BY sender";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<li onclick=\"displayMessages('" . $row['sender'] . "')\">";
            echo "<h4>" . $row['sender'] . "</h4>";
            echo "<p>Last message: " . $row['last_message_time'] . "</p>";
            echo "<p>Unread messages: " . $row['unread'] . "</p>";
            echo "</li>";
        }
    } else {
        echo "No users found.";
    }
}

// Function to fetch and display messages between two users
function displayMessages($sender, $receiver) {
    global $conn;
    $sql = "SELECT * FROM messages WHERE (sender='$sender' AND receiver='$receiver') OR (sender='$receiver' AND receiver='$sender') ORDER BY timestamp";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='message'>";
            echo "<p><strong>" . $row['sender'] . "</strong>: " . $row['message'] . "</p>";
            echo "<span>" . $row['timestamp'] . "</span>";
            echo "</div>";
        }
    } else {
        echo "No messages found.";
    }
}

// Function to send a message
function sendMessage($sender, $receiver, $message) {
    global $conn;
    $sql = "INSERT INTO messages (sender, receiver, message) VALUES ('$sender', '$receiver', '$message')";
    if ($conn->query($sql) === TRUE) {
        echo "Message sent successfully.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Close connection
$conn->close();
?>
