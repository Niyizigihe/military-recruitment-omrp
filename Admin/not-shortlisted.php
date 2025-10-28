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
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
  <title>Not Shortlisted</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i,600,600i&amp;display=swap">
  <link rel="stylesheet" href="assets/css/styles.min.css">
  <style>
    .progress {
      margin-top: 10px;
      display: none;
    }
      body {
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }
    .progress {
      margin-top: 10px;
      display: none;
    }
  .content {
      flex: 1;
    }

    .container1{
          background-image: url('../bg5.jpg');
            background-size: cover;
            background-position: center;
        }
        .container2{
           width: 70%;
           opacity: .9;

        }
  </style>
</head>

<body class="container1">
  <main class="page landing-page">
    <section class="clean-block clean-form dark" style="padding-bottom: 0px;display: inline;">
      <div class="container">
        <div class="block-heading" style="min-width: 1100;width: 1100;padding-top: 50px;">
          <!-- <p style="text-align: center;margin-top: 37px;padding-top: 8px;margin-bottom: -24px;opacity: 1;border-width: 73px;padding-left: 0px;max-width: 578px;"> -->
            <!-- <span style="color: rgb(0, 128, 255);">Not Shortlisted Applicants</span></p> -->
        </div>
      </div>
      <div class="container-fluid container2">
        <div class="card shadow">
          <div class="card-header py-3">
            <p class="fw-bold text-primary m-0">Not Shortlisted Applicants
              <button id="mailall" class="btn btn-primary" type="button" disabled style="width: 181.0312px;max-width: 140;text-align: center;float: right;padding: 5px 9px;">Notify all Applicants</button>
            </p>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 text-nowrap"></div>
              <div class="col-md-6">
                <div class="text-md-end dataTables_filter" id="dataTable_filter">
                  <label class="form-label form-label form-label" style="margin-left: 0px;margin-bottom: 0px;padding: 0px;width: 271.3906px;">
                    <?php
                      include '../connection.php';
                      $sql = "SELECT * FROM announcements";
                      $result = $conn->query($sql);
                      $options = '<option value="">Select</option>';
                      if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                          $options .= '<option value="' . $row["AnnouncementID"] . '">' . $row["Title"] . '</option>';
                        }
                      } else {
                        $options = '<option value="">No announcements available</option>';
                      }
                    ?>
                    <select id="applSelect" class="form-select-sm d-inline-block form-select" style="display: inline-block;width: 371.375px;padding-right: 0px;padding-bottom: 0px;margin-left: -187px;">
                      <?php echo $options; ?>
                    </select>
                  </label>
                  <label class="form-label form-label form-label"></label>
                </div>
              </div>
            </div>
            <div class="table-responsive table mt-2" id="dataTable-1" role="grid" aria-describedby="dataTable_info">
              Select an announcement to see not shortlisted applicants.
              <table class="table my-0" id="dataTable" style="display:none;">
                <thead><tr></tr></thead>
                <tbody></tbody>
                <tfoot><tr></tr></tfoot>
              </table>
            </div>
          </div>
        </div>
      </div>
      <div class="progress" id="progress"></div>
      <nav class="navbar navbar-light navbar-expand-lg fixed-top bg-white clean-navbar">
        <div class="container">
          <a class="navbar-brand logo" href="#"><strong>OMRP</strong></a>
          <button data-bs-toggle="collapse" data-bs-target="#navcol-1" class="navbar-toggler">
            <span class="visually-hidden">Toggle navigation</span>
            <span class="navbar-toggler-icon"></span>
          </button>
          <div class="collapse navbar-collapse" id="navcol-2">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item"><a class="nav-link" href="announcements.php" style="font-weight: bold;">Announcements</a></li>
              <li class="nav-item"><a class="nav-link" href="applications.php" style="font-weight: bold;">applications</a></li>
              <li class="nav-item"><a class="nav-link active" href="#"><strong>NOT SHORTLISTED</strong></a></li>
              <li class="nav-item"><a class="nav-link active" href="shortlisted.php">SHORTLISTED</a></li>
              <!-- <li class="nav-item"><a class="nav-link active" href="appealed.php">APPEALED</a></li> -->
              <li class="nav-item" style="margin-right: -53px;margin-top: -44px;">
                <a class="nav-link active" href="user.php">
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
                </a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
     <!--  <div class="footer-copyright" style="padding-bottom: 21px;padding-top: 20px;margin-top: 71px;background: #222425;">
        <p style="text-align: center;"><span style="color: rgb(255, 255, 255);">© 2024 OMRP</span></p>
      </div> -->
    </section>
  </main>

  <!-- Email Message Modal -->
  <div class="modal fade" id="emailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="emailModalLabel">Send Email to Not Shortlisted Applicants</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <textarea id="emailMessage" class="form-control" rows="5" placeholder="Enter your message here" wrap="soft">
Dear applicant, We regret to inform you that after careful consideration, you have not been shortlisted for the Army. We appreciate your interest and application, but unfortunately, your qualifications and skills did not match our current requirements. We encourage you to continue pursuing your career goals, and we wish you the best in your future endeavors. Best regards, From Fred Kamugisha, HR Officer, MoD.
          </textarea>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary" id="sendEmailsButton">Send</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Progress Modal -->
  <div class="modal fade" id="progressModal" tabindex="-1" aria-labelledby="progressModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="progressModalLabel">Sending SMS</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p id="progressText">Sending 0/0</p>
        </div>
      </div>
    </div>
  </div>

  <script>
    function fetchNotShortlistedApplicants(id) {
      if (id == "") {
        document.getElementById("dataTable-1").innerHTML = "Select an announcement to see not shortlisted applicants.";
        document.getElementById('mailall').disabled = true;
        return;
      }
      const xhr = new XMLHttpRequest();
      xhr.open("GET", "fetch_not_shortlisted.php?id=" + id, true);
      xhr.onload = function () {
        const dataTable = document.getElementById("dataTable");
        if (this.status == 200) {
          const response = this.responseText;
          if (response.includes("No applicants found")) {
            dataTable.style.display = "none";
            document.getElementById("dataTable-1").innerHTML = response;
          } else {
            document.getElementById("dataTable-1").innerHTML = response;
            dataTable.style.display = "table";
            document.getElementById('mailall').disabled = false;
          }
        } else {
          document.getElementById("dataTable-1").innerHTML = "Failed to fetch applicants.";
        }
      };
      xhr.send();
    }

    function sendEmails(announcementId, message) {
      const xhr = new XMLHttpRequest();
      xhr.open("POST", "send_emails_2.php", true);
      xhr.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
      xhr.onreadystatechange = function () {
        if (xhr.readyState === 4 && xhr.status === 200) {
          const response = JSON.parse(xhr.responseText);
          const successCount = response.success.length;
          const failCount = response.fail.length;
          const total = successCount + failCount;

          document.getElementById("progressText").innerText = `Sending ${successCount + failCount}/${total}`;

          if (successCount + failCount === total) {
            const progressModal = bootstrap.Modal.getInstance(document.getElementById('progressModal'));
            progressModal.hide();
            alert(`SMS sent successfully: ${successCount}\nFailed to send: ${failCount}`);
            window.location.href='not-shortlisted.php';
          }
        } else if (xhr.readyState === 4) {
          console.error("Failed to send SMS messages:", xhr.responseText);
        }
      };

      xhr.send(`announcement_id=${announcementId}&message=${encodeURIComponent(message)}`);
    }

    window.onload = function () {
      const select = document.getElementById("applSelect");
      select.addEventListener("change", function () {
        fetchNotShortlistedApplicants(this.value);
      });

      document.getElementById("mailall").addEventListener("click", function () {
        const emailModal = new bootstrap.Modal(document.getElementById('emailModal'));
        const progressModal = bootstrap.Modal.getInstance(document.getElementById('progressModal'));
        if (progressModal) {
          progressModal.hide(); // Close progress modal if open
        }
        emailModal.show();
      });

      document.getElementById("sendEmailsButton").addEventListener("click", function () {
        const announcementId = document.getElementById("applSelect").value;
        var message = document.getElementById("emailMessage").value;
        message = message.replace(/\n/g, "<br>");
        const emailModal = bootstrap.Modal.getInstance(document.getElementById('emailModal'));
        const progressModal = new bootstrap.Modal(document.getElementById('progressModal'));
        if (emailModal) {
          emailModal.hide(); // Close email modal if open
        }
        document.getElementById("progressText").innerText = "Sending SMS...";
        progressModal.show();

        sendEmails(announcementId, message);
      });
    };

  </script>
  <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/script.min.js"></script>
</body>
</html>

