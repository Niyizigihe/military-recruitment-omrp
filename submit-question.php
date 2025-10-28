<?php
header('Content-Type: application/json');
include("connection.php");

// Get the JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (isset($data['question'])) {
    $question = $conn->real_escape_string($data['question']);
    
    // Insert query
    $sql = "INSERT INTO faqs (Question) VALUES ('$question')";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => 'Question submitted successfully']);
    } else {
        echo json_encode(['error' => 'Error: ' . $sql . '<br>' . $conn->error]);
    }
} else {
    echo json_encode(['error' => 'Invalid input']);
}

$conn->close();
?>
