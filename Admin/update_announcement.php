<?php
include("../connection.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $title = $_POST["title"];
    $description = $_POST["description"];

    $stmt = $conn->prepare("UPDATE announcements SET Title = ?, Description = ? WHERE AnnouncementID = ?");
    $stmt->bind_param("ssi", $title, $description, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Announcement updated successfully!');window.location.href='announcements.php';</script>";
    } else {
        echo "Error updating announcement: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
