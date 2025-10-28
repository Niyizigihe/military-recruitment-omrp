<?php
    include("../connection.php");
    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        $stmt = $conn->prepare("DELETE FROM announcements WHERE announcementID = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            echo "Announcement deleted successfully.";
        } else {
            echo "Error deleting announcement: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "No announcement ID provided.";
    }
    $conn->close();
?>
