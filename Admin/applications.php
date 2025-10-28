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
  <title>Applicants</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i,600,600i&amp;display=swap">
  <link rel="stylesheet" href="assets/css/styles.min.css">
   <style>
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
          background-image: url('../bg4.jpg');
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
          <!-- <p style="text-align: center;margin-top: 37px;padding-top: 8px;margin-bottom: -24px;opacity: 1;border-width: 73px;padding-left: 0px;max-width: 578px;">
            <span style="color: rgb(0, 128, 255);">Applicants</span></p> -->
        </div>
      </div>
      <div class="container-fluid container2">
        <div class="card shadow">
          <div class="card-header py-3">
            <p class="fw-bold text-primary m-0">Applicants</p>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-6 text-nowrap">
              </div>
              <div class="col-md-6">
                <div class="text-md-end dataTables_filter" id="dataTable_filter"><label
                    class="form-label form-label form-label"
                    style="margin-left: 0px;margin-bottom: 0px;padding: 0px;width: 271.3906px;">
                    <?php
                       // Fetch announcements
                      $sql = "SELECT * FROM announcements";
                      $result = $conn->query($sql);

                      // Initialize options string
                      $options = "";
                    ?>
                    <select id="applSelect" 
                      class="form-select-sm d-inline-block form-select"
                      style="display: inline-block;width: 371.375px;padding-right: 0px;padding-bottom: 0px;margin-left: -187px;">
                  
                      <?php
                      $options = '<option value="">Select</option>';
                     
                      if ($result->num_rows > 0) {
                      while($row = $result->fetch_assoc()) {
                      $options .= '<option value="' . $row["AnnouncementID"] . '">' . $row["Title"] . '</option>';
                      }
                      } else {
                      $options = '<option value="">No announcements available</option>';
                      }
                      echo $options;
                      ?>
                    </select></label><label class="form-label form-label form-label"></label></div>
              </div>
            </div>
            <div class="table-responsive table mt-2" id="dataTable-1" role="grid" aria-describedby="dataTable_info">Select an announcement to see the Applicants.
              <table class="table my-0" id="dataTable" style="display:none;" id="applTable">
                <thead>
                  <tr>
                  </tr>
                </thead>
                <tbody>
                </tbody>
                <tfoot>
                  <tr></tr>
                </tfoot>
              </table>
            </div>
          </div>
        </div>
      </div>
      <nav class="navbar navbar-light navbar-expand-lg fixed-top bg-white clean-navbar">
        <div class="container"><a class="navbar-brand logo" href="#"><strong>OMRP</strong></a><button
            data-bs-toggle="collapse" data-bs-target="#navcol-1" class="navbar-toggler"><span
              class="visually-hidden">Toggle navigation</span><span class="navbar-toggler-icon"></span></button>
          <div class="collapse navbar-collapse" id="navcol-2">
            <ul class="navbar-nav ms-auto">
              <li class="nav-item"><a class="nav-link active" href="announcements.php" style="font-weight: bold;"><span
                    style="font-weight: normal;"><span style="color: rgb(0, 0, 0);">Announcements</span></span></a></li>
              <li class="nav-item"><a class="nav-link" href="#" style="font-weight: bold;"><span
                    style="color: rgb(0, 0, 0);"><span
                      style="font-weight: normal;"><strong>applications</strong></span></span></a></li>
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
      <!-- <div class="footer-copyright"
        style="padding-bottom: 21px;padding-top: 20px;margin-top: 71px;background: #222425;">
        <p style="text-align: center;"><span style="color: rgb(255, 255, 255);">© 2024 OMRP</span></p>
      </div> -->
    </section>
  </main>
  <div class="collapse navbar-collapse" id="navcol-1">
    <ul class="nav ms-auto">
      <li class="nav-item"><a class="nav-link active" href="welcome.html" style="font-weight: bold;"><span
            style="font-weight: normal;">Annoucements</span></a></li>
      <li class="nav-item"><a class="nav-link" href="welcome.html" style="font-weight: bold;"><span
            style="color: rgb(0, 0, 0);"><span style="font-weight: normal;">applications</span></span></a></li>
      <li class="nav-item"><a class="nav-link active" href="privacy.html"><span
            style="font-weight: normal;">SHORTLISTED</span></a></li>
      <li class="nav-item"><a class="nav-link active" href="about-us.html"><span style="font-weight: normal;">NOT
            SHORTLISTED</span></a></li>
      <li class="nav-item"><a class="nav-link active" href="contact-us.html"><span
            style="font-weight: normal;">APPEALED</span></a></li>
      <li class="nav-item" style="margin-right: -53px;"><a class="nav-link active" href="contact-us.html"><span
            style="font-weight: normal;">USER</span></a></li>
    </ul>
  </div>

  <script>
        function fetchApplicants(id) {
            if (id == "") {
                document.getElementById("dataTable-1").innerHTML = "Select an announcement to see the Applicants.";
                return;
            }
            const xhr = new XMLHttpRequest();
            xhr.open("GET", "fetch_applicants.php?id=" + id, true);
            xhr.onload = function() {
                const dataTable = document.getElementById("dataTable");
                if (this.status == 200) {
                    const response = this.responseText;
                    if (response.includes("No applicants found")) {
                        dataTable.style.display = "none";
                        document.getElementById("dataTable-1").innerHTML = response;
                    } else {
                        document.getElementById("dataTable-1").innerHTML = response;
                        dataTable.style.display = "table";
                    }
                } else {
                    document.getElementById("dataTable-1").innerHTML = "Failed to fetch applicants.";
                }
            };
            xhr.send();
        }

        window.onload = function() {
            const select = document.getElementById("applSelect");
            select.addEventListener("change", function() {
                fetchApplicants(this.value);
            });
        };
    </script>
  <script src="assets/bootstrap/js/bootstrap.min.js"></script>
  <script src="assets/js/script.min.js"></script>
</body>

</html>