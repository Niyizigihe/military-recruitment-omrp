<?php
    include("../connection.php");
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $stmt = $conn->prepare("SELECT ApplicantID, FirstName, LastName, NID, mailed FROM applicants WHERE AnnouncementID = ? AND Status = 'Not Shortlisted'");
        $stmt->bind_param("i", $id);

        // Execute the statement
        $stmt->execute();

        // Bind the result variables
        $stmt->bind_result($applicant_id, $fname, $lname, $nid, $mailed);

        // Fetch the data and prepare HTML table rows
        $rows = "";
        $no = 1;
        while ($stmt->fetch()) {
            $mail = $mailed == 1 ? "Notified" : "Not Yet Notified";
            $rows .= "<tr>
                        <td>{$no}</td>
                        <td>{$applicant_id}</td>
                        <td>{$fname} {$lname}</td>
                        <td>{$nid}</td>
                        <td>{$mail}</td>
                        <td style='width: 0px;'><button class='btn btn-primary' type='submit' style='width: 100.0312px;max-width: 140;text-align: center;padding: 5px 9px;' onclick='window.location.href=\"view.php?applid=$applicant_id&annid=$id\"'>View</button></td>
                      </tr>";
            $no++;
        }

        if ($rows == "") {
            echo "No applicants found for the selected announcement.";
        } else {
            echo "<table class='table my-0' id='dataTable' style='display:table;' id='applTable'>
                    <thead>
                      <tr>
                        <th style='width: 81.406px;'>No.</th>
                        <th>Applicant ID</th>
                        <th>Names</th>
                        <th>NID</th>
                        <th>Notify</th>
                      </tr>
                    </thead>
                    <tbody>
                      {$rows}
                    </tbody>
                    <tfoot>
                      <tr></tr>
                    </tfoot>
                  </table>";
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "No announcement ID provided.";
    }

    // Close the connection
    $conn->close();
?>
