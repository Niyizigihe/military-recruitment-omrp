<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    $applicant_id = $_POST['applicant_id'];
    $ann_id = $_POST['announcement_id'];
    include("../connection.php");

    // Update query
    $sql = "UPDATE applicants SET Status = ? WHERE ApplicantID = ? AND AnnouncementID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssi", $status, $applicant_id, $ann_id);

    if ($stmt->execute()) {
        echo 'Success';
    } else {
        echo 'Error: ' . $stmt->error;
    }

    $stmt->close();
    $conn->close();
} else {
    echo 'Invalid request method';
}
?>
