<?php
include("../connection.php");
    // Check if announcement ID is provided
    if (isset($_GET['id'])) {
        $id = $_GET['id'];

        // Prepare the SQL statement
        $stmt = $conn->prepare("SELECT Description FROM announcements WHERE AnnouncementID = ?");
        $stmt->bind_param("i", $id);

        // Execute the statement
        $stmt->execute();

        // Bind the result variable
        $stmt->bind_result($description);

        // Fetch the data
        if ($stmt->fetch()) {
            echo $description;
        } else {
            echo "No announcement found for the given ID.";
        }
        $stmt->close();
    } else {
        echo "No announcement ID provided.";
    }
    $conn->close();
?>
