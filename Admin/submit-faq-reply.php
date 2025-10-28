<?php
include("../connection.php");

// Get the JSON input
$input = file_get_contents('php://input');
$data = json_decode($input, true);

if (isset($data['questionId']) && isset($data['question']) && isset($data['answer'])) {
    $questionId = $data['questionId'];
    $question = $conn->real_escape_string($data['question']);
    $answer = $conn->real_escape_string($data['answer']);
    
    // Update query
    $sql = "UPDATE faqs SET Question = '$question', Answer='$answer', Answered =1  WHERE FAQID=$questionId";
    
    if ($conn->query($sql) === TRUE) {
        echo json_encode(['success' => 'Reply updated successfully']);
    } else {
        echo json_encode(['error' => 'Error updating reply: ' . $conn->error]);
    }
} else {
    echo json_encode(['error' => 'Invalid input']);
}

$conn->close();
?>
