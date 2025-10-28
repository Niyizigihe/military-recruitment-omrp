<?php
session_start();
if (!isset($_SESSION['id'])) {
    echo "<script>alert('You are not logged in.');</script>";
    header("Location:login.php");
    exit;
}

include("../connection.php");
$user_id = $_SESSION['id'];
$stmt = $conn->prepare("SELECT fname, lname FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($ufname, $ulname);
$stmt->fetch();
$fname=$ufname;
$lname=$ulname;
$stmt->close();


if (!isset($_GET['applid']) && (!isset($_GET['annid']) || !filter_var($_GET['annid'], FILTER_VALIDATE_INT))) {
    echo "Invalid data!";
    exit();
}
$applid = $_GET['applid'];
$annid = $_GET['annid'];

$stmt = $conn->prepare("SELECT * FROM applicants WHERE ApplicantID = ? AND AnnouncementID = ?");
        $stmt->bind_param("si", $applid, $annid);
        $stmt->execute();
        $stmt->bind_result($appid, $annID, $nid, $fname, $lname, $email, $phone, $age, $height, $weight, $educ_level, $comb, $college, $province, $district, $sector, $cell, $letter, $status, $mailed, $sub_date);
$stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
  <title>Application</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i,600,600i&amp;display=swap">
  <link rel="stylesheet" href="assets/css/styles.min.css">
  <style>
        .popup {
            display: none;
            position: fixed;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            background-color: white;
            padding: 20px;
            border: 1px solid #ccc;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            z-index: 1000;
        }
        .popup-overlay {
            display: none;
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
        }

        .container1{
          background-image: url('../bg3.jpg');
            background-size: cover;
            background-position: center;
        }
        .container2{
           background-color: white/*rgba(255, 0, 0, 0.5)*/; 
           width: 50%;
           opacity: .9;

        }
    </style>
</head>

<body>
  <main class="page contact-us-page">
    <section class="clean-block clean-form dark container1">
      <div class="container container2">
        <div class="block-heading" style="margin-top: -33px;">
          <h2 class="text-info" style="margin-top: 71px;">View</h2>
          <p style="margin-top: -8px;margin-bottom: -13px;"><span
              style="background-color: rgba(246, 246, 246, 0);"></span></p>
          <p>Applicant Details</p>
          <p></p>
        </div>
        <div
          style="width: 600px;max-width: 600px;padding-bottom: 1px;margin-top: -18px;"><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="font-size: 18px;font-family: Montserrat, sans-serif;text-align: center;"><span
              style="color: rgb(59, 153, 224);font-size: 22px;display: block;">
              <strong> <?= $fname ?> <?= $lname ?> </strong>
            </span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 10px;display: block;text-align: justify;">
            <strong><em>1. Motivational letter Text
              </em>
              <br>
            </strong><em>
              <?= $letter ?>

              <label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 44px;display: block;text-align: center;"><span style="color: rgb(59, 153, 224);">- END
              -</span></label>
          <div class="mb-3"><label class="form-label form-label form-label form-label form-label form-label form-label"
              for="name" style="margin-bottom: 0px;">
              <span style="color: rgb(0, 0, 0);"><b>2. ID Number</b></span></label>
            <div class="mb-3"><label
                class="form-label form-label form-label form-label form-label form-label form-label" for="name"
                style="margin-bottom: 4px;"><span style="color: rgb(37, 37, 37);"><?= $nid ?></span></label></div>
          </div><label class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span style="color: rgb(0, 0, 0);"><b>3. Phone</b></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;"><span style="color: rgb(37, 37, 37);"><?= $phone ?></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span style="color: rgb(0, 0, 0);"><b>3. E-mail</b></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;"><span
              style="color: rgb(37, 37, 37);"><?= $email ?></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span style="color: rgb(0, 0, 0);"><b>4. Age</b></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;"><span style="color: rgb(37, 37, 37);"><?= $age ?> Years old</span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span style="color: rgb(0, 0, 0);"><b>5. Height</b></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;"><span style="color: rgb(37, 37, 37);"><?= $height ?> Meter</span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span style="color: rgb(0, 0, 0);"><b>6. Weight</b></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;"><span style="color: rgb(37, 37, 37);"><?= $weight ?> Kgs</span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span style="color: rgb(0, 0, 0);"><b>7. Highest Education
              Level</b></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;"><span style="color: rgb(37, 37, 37);"><?= $educ_level ?></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span
              style="color: rgb(0, 0, 0);"><b>8. Combination</b></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;"><span style="color: rgb(37, 37, 37);">
              <?php

              if(empty($comb) || $comb == "")
              {
                echo '<span style="color: rgb(255, 0, 0);">(!) &lt;Not applicable!&gt;</span>';
              }
              else
              {
                echo $comb;
              }

              ?>
            </span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span style="color: rgb(0, 0, 0);"><b>9. College</b></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;"><span style="color: rgb(37, 37, 37);"><?= $college ?></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span style="color: rgb(0, 0, 0);"><b>10. Attached
              Degree</b></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;">
            <?php
            $directory = '../applicants_documents/';
            $filePrefix = $applid."_degree_";
            $filePath = '';
            if ($handle = opendir($directory)) {
                while (false !== ($entry = readdir($handle))) {
                    if (strpos($entry, $filePrefix) === 0) {
                        $filePath = $directory . $entry;
                        break;
                    }
                }
                closedir($handle);
            }
            if ($filePath != '') {
                echo '<span style="color: rgb(37, 37, 37);"><a href="' . htmlspecialchars($filePath) . '" target="_blank">Open Degree</a></span>';
            } else {
                echo '<span style="color: rgb(255, 0, 0);">(!) &lt;Not
              attached!&gt;</span>';
            }

            ?>
        </label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;"></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span style="color: rgb(0, 0, 0);"><b>11. Province</b></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;"><span style="color: rgb(37, 37, 37);"><?= $province ?></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span style="color: rgb(0, 0, 0);"><b>12. District</b></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;"><span style="color: rgb(37, 37, 37);"><?= $district ?></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span style="color: rgb(0, 0, 0);"><b>13. Sector</b></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;"><span style="color: rgb(37, 37, 37);"><?= $sector ?></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span style="color: rgb(0, 0, 0);"><b>14. Cell</b></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;"><span style="color: rgb(37, 37, 37);"><?= $cell ?></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span style="color: rgb(0, 0, 0);"><b>15. Medical
              Certificate</b></span></label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 18px;">
            <?php
            $directory = '../applicants_documents/';
            $filePrefix = $applid."_medical_";
            $filePath = '';
            if ($handle = opendir($directory)) {
                while (false !== ($entry = readdir($handle))) {
                    if (strpos($entry, $filePrefix) === 0) {
                        $filePath = $directory . $entry;
                        break;
                    }
                }
                closedir($handle);
            }
            if ($filePath != '') {
                echo '<span style="color: rgb(37, 37, 37);"><a href="' . htmlspecialchars($filePath) . '" target="_blank">Open Document</a></span>';
            } 

            else {
                echo '<span style="color: rgb(255, 0, 0);">(!) &lt;Not
              attached!&gt;</span>';
            }

            ?>


          </label><label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;"><span style="color: rgb(0, 0, 0);"><b>16. Criminal Record
              Certificate</b></span></label>
          <?php
            $directory = '../applicants_documents/';
            $filePrefix = $applid."_criminal_";
            $filePath = '';
            if ($handle = opendir($directory)) {
                while (false !== ($entry = readdir($handle))) {
                    if (strpos($entry, $filePrefix) === 0) {
                        $filePath = $directory . $entry;
                        break;
                    }
                }
                closedir($handle);
            }
            if ($filePath != '') {
                echo '<span style="color: rgb(37, 37, 37);"><a href="' . htmlspecialchars($filePath) . '" target="_blank">Open Document</a></span>';
            } 

            else {
                echo '<span style="color: rgb(255, 0, 0);">(!) &lt;Not
              attached!&gt;</span>';
            }

            ?>


          <label class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="margin-bottom: 0px;display: block;">
            <span style="color: rgb(0, 0, 0);"><b>17. National ID Card</b></span></label>
          <?php
            $directory = '../applicants_documents/';
            $filePrefix = $applid."_idcard_";
            $filePath = '';
            if ($handle = opendir($directory)) {
                while (false !== ($entry = readdir($handle))) {
                    if (strpos($entry, $filePrefix) === 0) {
                        $filePath = $directory . $entry;
                        break;
                    }
                }
                closedir($handle);
            }
            if ($filePath != '') {
                echo '<span style="color: rgb(37, 37, 37);"><a href="' . htmlspecialchars($filePath) . '" target="_blank">Open Document</a></span>';
            } 

            else {
                echo '<span style="color: rgb(255, 0, 0);">(!) &lt;Not
              attached!&gt;</span>';
            }

            ?>
          <div class="mb-3"></div>
          <label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="font-size: 18px;font-family: Montserrat, sans-serif;text-align: center;margin-top: 33px;"></label>
            <button class="btn btn-primary" style="width: 87.375px; margin-left: 11px;" data-status="Shortlisted" data-applid="<?= $applid ?>" data-annid="<?= $annid ?>" id="shortlist">Shortlist</button>
    <button class="btn btn-primary" style="width: 116.375px; margin-left: 11px;" data-status="Not Shortlisted" data-applid="<?= $applid ?>" data-annid="<?= $annid ?>" id="notshortlist">Not Shortlist</button>

<div class="popup-overlay" id="popup-overlay"></div>
    <div class="popup" id="popup">
        <p id="popup-message"></p>
        <button id="ok-button">OK</button>
    </div>
            <label
            class="form-label form-label form-label form-label form-label form-label form-label" for="name"
            style="font-size: 18px;font-family: Montserrat, sans-serif;text-align: left;margin-top: 33px;display: block;"></label>
          <div class="mb-3"><label class="form-label form-label form-label form-label form-label form-label form-label"
              for="name"
              style="font-size: 18px;font-family: Montserrat, sans-serif;text-align: left;margin-top: 33px;display: block;"></label>
          </div>
          <div class="mb-3"></div>
        </div>
      </div>
    </section>
  </main>
  <div class="footer-copyright" style="padding-bottom: 21px;padding-top: 20px;margin-top: 0px;background: #222425;">
    <p style="text-align: center;"><span style="color: rgb(255, 255, 255);">© 2024 OMRP</span></p>
    <nav class="navbar navbar-light navbar-expand-lg fixed-top bg-white clean-navbar">
      <div class="container"><a class="navbar-brand logo" href="#"><strong>OMRP</strong></a><button
          data-bs-toggle="collapse" data-bs-target="#navcol-1" class="navbar-toggler"><span
            class="visually-hidden">Toggle navigation</span><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="navcol-2">
          <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link active" href="announcements.php" style="font-weight: bold;"><span
                  style="font-weight: normal;"><span style="color: rgb(0, 0, 0);">Announcements</span></span></a></li>
            <li class="nav-item"><a class="nav-link" href="applications.php" style="font-weight: bold;"><span
                  style="color: rgb(0, 0, 0);"><span style="font-weight: normal;">applications</span></span></a></li>
            <li class="nav-item"><a class="nav-link active" href="shortlisted.php"><span
                  style="font-weight: normal;">SHORTLISTED</span></a></li>
            <li class="nav-item"><a class="nav-link active" href="not-shortlisted.php"><span
                  style="font-weight: normal;">NOT SHORTLISTED</span></a></li>
            <!-- <li class="nav-item"><a class="nav-link active" href="appealed.php"><span
                  style="font-weight: normal;">APPEALED</span></a></li> -->
            <li class="nav-item" style="margin-right: -53px;margin-top: -44px;"><a class="nav-link active"
                href="user.php">
                <nav id="primary_nav_wrap">
                  <ul>

                    <li><a href="#">MORE</a>
                      <ul>
                        <li><a href="chat.php">Chat</a></li>
                        <li><a href="faqs.php">FAQs</a></li>


                      </ul>
                    </li>

                    <li><a href="#">USER</a>
                      <ul>
                        <li><a href="#"><?= $fname ?> <?= $lname ?></a></li>
                        <li><a href="logout.php">Logout</a></li>

                      </ul>
                    </li>
                  </ul>
                </nav>
              </a></li>
          </ul>
        </div>
      </div>
    </nav>
  </div>
<script>
        document.addEventListener('DOMContentLoaded', function() {
            var buttons = document.querySelectorAll('.btn');
            var popup = document.getElementById('popup');
            var popupOverlay = document.getElementById('popup-overlay');
            var popupMessage = document.getElementById('popup-message');
            var okButton = document.getElementById('ok-button');

            buttons.forEach(function(button) {
                button.addEventListener('click', function() {
                    var astatus = this.getAttribute('data-status');
                    var applicantId = this.getAttribute('data-applid');
                    var announcementId = this.getAttribute('data-annid');

                    if (applicantId && announcementId) {
                        var xhr = new XMLHttpRequest();
                        xhr.open('POST', 'update_status.php', true);
                        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
                        xhr.onload = function() {
                            if (xhr.status === 200) {
                                popupMessage.textContent = 'Applicant is ' + astatus;
                                popup.style.display = 'block';
                                popupOverlay.style.display = 'block';
                            } else {
                                popupMessage.textContent = 'Error updating status: ' + xhr.responseText;
                                popup.style.display = 'block';
                                popupOverlay.style.display = 'block';
                            }
                        };
                        xhr.send('status=' + encodeURIComponent(astatus) + '&applicant_id=' + encodeURIComponent(applicantId) + '&announcement_id=' + encodeURIComponent(announcementId));
                    } else {
                        alert("Missing applicant or announcement ID.");
                    }
                });
            });

            okButton.addEventListener('click', function() {
                window.location.href = 'applications.php';
            });
        });
    </script>
  <script src="assets/bootstrap/js/bootstrap.min.js"></script>
  <script src="assets/js/script.min.js"></script>
</body>

</html>