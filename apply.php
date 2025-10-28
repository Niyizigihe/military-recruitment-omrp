<?php
include("connection.php");

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $annid = $_POST["annid"];
    $NID = $_POST["nid"];
    $FirstName = $_POST["fname"];
    $LastName = $_POST["lname"];
    $Email = $_POST["email"];
    $Phone = $_POST["phone"];
    $Age = $_POST["age"];
    $Height = $_POST["height"];
    $Weight = $_POST["weight"];
    $EducationLevel = $_POST["education_level"];
    $Comb = $_POST["combination"];
    $College = $_POST["college"];
    $Province = $_POST["province"];
    $District = $_POST["district"];
    $Sector = $_POST["sector"];
    $Cell = $_POST["cell"];
    $Letter = $_POST["letter"];
    $applicantID = generateId();

    // Prepare SQL statement to insert applicant data
    $stmt = $conn->prepare("INSERT INTO applicants (ApplicantID, AnnouncementID, NID, FirstName, LastName, Email, Phone, Age, Height, Weight, educ_level, comb, college, province, district, sector, cell, letter) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssssssssssss", $applicantID, $annid, $NID, $FirstName, $LastName, $Email, $Phone, $Age, $Height, $Weight, $EducationLevel, $Comb, $College, $Province, $District, $Sector, $Cell, $Letter);

    // Execute SQL statement to insert applicant data
    if ($stmt->execute()) {
        echo "Application submitted successfully!";

        // Array to store document details
        $documentsArray = array();

        // Array to store document types
        $documentTypes = ['degree', 'medical', 'criminal', 'idcard'];

        // Loop through each document type
        foreach ($documentTypes as $docType) {
            // Check if the document file exists
            if (isset($_FILES[$docType]) && $_FILES[$docType]['size'] > 0) {
                // Get document file name
                $documentFileName = $applicantID . "_" . $docType . "_" . basename($_FILES[$docType]['name']);
                $targetFilePath = "applicants_documents/" . $documentFileName;

                // Upload file
                if (move_uploaded_file($_FILES[$docType]['tmp_name'], $targetFilePath)) {
                    // Add document details to array
                    $documentsArray[] = array(
                        'ApplicantID' => $applicantID,
                        'DocumentType' => $docType,
                        'DocumentFile' => $documentFileName
                    );
                    header("Location:specializing.php?appl=$applicantID&success=1");

                } else {
                    echo "Error uploading $docType file.";
                }
            }
            else {
                echo "No document found!";
            }
        }

        // Insert documents into the database
        foreach ($documentsArray as $document) {
            $stmt = $conn->prepare("INSERT INTO documents (ApplicantID, DocumentType, DocumentFile) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $document['ApplicantID'], $document['DocumentType'], $document['DocumentFile']);
            $stmt->execute();
        }
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}

function generateId() {
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    $code = '';
    $length = 10;

    // Loop to generate 10 characters
    for ($i = 0; $i < $length; $i++) {
        // Get a random index within the length of the characters string
        $index = rand(0, strlen($characters) - 1);
        // Append the randomly selected character to the code
        $code .= $characters[$index];
    }

    return $code;
}
?>
