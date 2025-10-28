<?php
include("../connection.php");

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $title = $_POST["title"];
    $description = $_POST["description"];

    // Prepare SQL statement
    $stmt = $conn->prepare("INSERT INTO announcements (Title, Description) VALUES (?, ?)");
    $stmt->bind_param("ss", $title, $description);

    // Execute SQL statement
    if ($stmt->execute()) {
        echo "<script>alert('Announcement created successfully!');window.location.href='announcements.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>
