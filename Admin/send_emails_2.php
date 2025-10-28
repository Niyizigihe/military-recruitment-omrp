<?php
require "Tools/SMS Client/vendor/autoload.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include("../connection.php");
    $announcementId = $_POST['announcement_id'];
    $message = $_POST['message'];
    $message = htmlspecialchars_decode($message);

    $sql = "SELECT Phone FROM applicants WHERE announcementID = ? AND Status = 'Not Shortlisted' AND mailed = 0";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        error_log("Prepare failed: " . $conn->error);
        echo json_encode(['error' => 'Database error']);
        exit;
    }
    $stmt->bind_param("i", $announcementId);
    if (!$stmt->execute()) {
        error_log("Execute failed: " . $stmt->error);
        echo json_encode(['error' => 'Database error']);
        exit;
    }
    $result = $stmt->get_result();
    if (!$result) {
        error_log("Get result failed: " . $stmt->error);
        echo json_encode(['error' => 'Database error']);
        exit;
    }

    $phone_numbers = [];
    while ($row = $result->fetch_assoc()) {
        $phone_numbers[] = $row['Phone'];
    }

    $success = [];
    $fail = [];

    foreach ($phone_numbers as $number) {
        try {
            sendViaInfobip($number, $message);
            $success[] = $number;

            // Update the database
            $updateSql = "UPDATE applicants SET mailed = 1 WHERE Phone = ?";
            $updateStmt = $conn->prepare($updateSql);
            if (!$updateStmt) {
                error_log("Prepare failed: " . $conn->error);
                continue;
            }
            $updateStmt->bind_param("s", $number);
            if (!$updateStmt->execute()) {
                error_log("Execute failed: " . $updateStmt->error);
                continue;
            }
        } catch (Exception $e) {
            error_log('Error: ' . $e->getMessage());
            $fail[] = ['number' => $number, 'error' => $e->getMessage()];
        }
    }

    echo json_encode(['success' => $success, 'fail' => $fail]);
}

function sendViaInfobip($number, $message) {
    $request = new HTTP_Request2();
    $request->setUrl('https://1vjdjd.api.infobip.com/sms/2/text/advanced');
    $request->setMethod(HTTP_Request2::METHOD_POST);
    $request->setConfig(array(
        'follow_redirects' => TRUE
    ));
    $request->setHeader(array(
        'Authorization' => 'App 4d1ea1802c2bd5eadaeacc36c7fd3ba9-092a0c50-49ca-4966-826b-420b7c054af3', // Ensure this is your actual API key
        'Content-Type' => 'application/json',
        'Accept' => 'application/json'
    ));
    $body = json_encode(array(
        'messages' => array(
            array(
                'destinations' => array(
                    array('to' => $number)
                ),
                'from' => 'RDF',
                'text' => $message
            )
        )
    ));
    $request->setBody($body);

    try {
        $response = $request->send();
        if ($response->getStatus() != 200) {
            throw new Exception('Unexpected HTTP status: ' . $response->getStatus() . ' ' . $response->getReasonPhrase() . ' | Error body: ' . $response->getBody());
        }
    } catch (HTTP_Request2_Exception $e) {
        throw new Exception('Error: ' . $e->getMessage());
    }
}
?>
