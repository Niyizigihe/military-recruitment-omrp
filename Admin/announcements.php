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
  <title>Announcements</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i,600,600i&amp;display=swap">
  <link rel="stylesheet" href="assets/css/styles.min.css">
</head>

<body>
  <main class="page landing-page">
    <section class="clean-block clean-form dark">
      <div class="container">
        <div class="block-heading" style="min-width: 1100;width: 1100;">
          <button class="btn btn-primary" onclick="window.location.href='addnew.php'" 
              style="width: 100.0312px;max-width: 140;text-align: center;padding: 5px 9px;">Add New</button>
          <p
            style="text-align: center;margin-top: 37px;padding-top: 8px;margin-bottom: -24px;opacity: 1;border-width: 73px;padding-left: 0px;max-width: 578px;">
            <span style="color: rgb(0, 128, 255);" id="title">Select An anouncement!</span></p>
        </div>
        <?php
           // Fetch announcements
          $sql = "SELECT * FROM announcements";
          $result = $conn->query($sql);

          // Initialize options string
          $options = "";
        ?>
        <label class="form-label form-label form-label" style="margin-left: -40px;width: 251.219px;">Select
          announcements
          <select class="form-select-sm d-inline-block form-select" id="announcementSelect">
            $options = '<option value="">Select</option>';
            <?php 
            if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
            $options .= '<option style="text-align: justify;" value="' . $row["AnnouncementID"] . '" >' . $row["Title"] . '</option>';
        }
        } else {
        $options = '<option value="" style="text-align: justify;" >No announcements available</option>';
    }
echo $options;
        ?>

          </select>
        </label>
        <form 
          style="width: 550;height: 600;margin: 10;padding: 10;max-width: 660px;padding-bottom: 22px;margin-top: -58px;">
          <div class="mb-3">
            <label
              class="form-label form-label form-label form-label form-label form-label form-label form-label"
              for="message">
              <span style="color: rgb(0, 127, 255);" id="announcementBody">

              </span>

          </em><br><br></label></div>
          <div class="mb-3" id="buttons" style="display:none">
            <button class="btn btn-primary" onclick="editAnnouncement();" style="width: 100.0312px;max-width: 140;text-align: center;padding: 5px 9px;">Edit</button>
            <button class="btn btn-primary" style="width: 100.0312px;max-width: 140;text-align: center;padding: 5px 9px;margin-left: 10px;background: rgb(253,13,13);" onclick="deleteAnnouncement();">Delete</button>
          </div>
        </form>
      </div>
      <div id="dataTable_length" class="dataTables_length" aria-controls="dataTable"></div>
    </section>
  </main>
  <div class="collapse navbar-collapse" id="navcol-1">
    <ul class="nav ms-auto">
      <li class="nav-item"><a class="nav-link active" href="welcome.php" style="font-weight: bold;"><span
            style="font-weight: normal;">Annoucements</span></a></li>
      <li class="nav-item"><a class="nav-link" href="welcome.php" style="font-weight: bold;"><span
            style="color: rgb(0, 0, 0);"><span style="font-weight: normal;">applications</span></span></a></li>
      <li class="nav-item"><a class="nav-link active" href="privacy.php"><span
            style="font-weight: normal;">SHORTLISTED</span></a></li>
      <li class="nav-item"><a class="nav-link active" href="about-us.php"><span style="font-weight: normal;">NOT
            SHORTLISTED</span></a></li>
      <li class="nav-item"><a class="nav-link active" href="contact-us.php"><span
            style="font-weight: normal;">APPEALED</span></a></li>
      <li class="nav-item" style="margin-right: -53px;"><a class="nav-link active" href="contact-us.php"><span
            style="font-weight: normal;">USER</span></a></li>
    </ul>
  </div>
  <nav class="navbar navbar-light navbar-expand-lg fixed-top bg-white clean-navbar">
    <div class="container"><a class="navbar-brand logo" href="#"><strong>OMRP</strong></a><button
        data-bs-toggle="collapse" data-bs-target="#navcol-1" class="navbar-toggler"><span class="visually-hidden">Toggle
          navigation</span><span class="navbar-toggler-icon"></span></button>
      <div class="collapse navbar-collapse" id="navcol-2">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link active" href="#" style="font-weight: bold;"><span
                style="font-weight: normal;"><span
                  style="color: rgb(0, 0, 0);"><strong>Announcements</strong></span></span></a></li>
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
  <div class="footer-copyright" style="padding-bottom: 21px;padding-top: 20px;margin-top: 0px;background: #222425;">
    <p style="text-align: center;"><span style="color: rgb(255, 255, 255);">© 2024 OMRP</span></p>
  </div>


<script>
        function fetchAnnouncementBody(id) {
            if (id == "") {
                document.getElementById("announcementBody").innerHTML = "Select an announcement to see the details.";
                return;
            }
            const xhr = new XMLHttpRequest();
            xhr.open("GET", "fetch_announcement_body.php?id=" + id, true);
            xhr.onload = function() {
                if (this.status == 200) {
                    document.getElementById("announcementBody").innerHTML = this.responseText;
                } else {
                    document.getElementById("announcementBody").innerHTML = "Failed to fetch announcement body.";
                }
            };
            xhr.send();
        }
            function deleteAnnouncement() {
            const select = document.getElementById("announcementSelect");
            const id = select.value;

            if (id == "") {
                alert("Please select an announcement to delete.");
                return;
            }

            if (confirm("Are you sure you want to delete this announcement?")) {
                const xhr = new XMLHttpRequest();
                xhr.open("POST", "delete_announcement.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onload = function() {
                    if (this.status == 200) {
                        alert(this.responseText);
                        // Optionally, you can remove the deleted announcement from the select list
                        const option = select.querySelector(`option[value="${id}"]`);
                        if (option) {
                            option.remove();
                        }
                        // Clear the announcement body display
                        document.getElementById("announcementBody").innerHTML = "Select an announcement to see the details.";
                        // Show success message
                        document.getElementById("popupMessage").innerText = this.responseText;
                        document.getElementById("popupMessage").style.display = "block";
                    } else {
                        alert("Error deleting announcement.");
                    }
                };
                xhr.send("id=" + id);
            }
        }





function editAnnouncement() {
    const select = document.getElementById("announcementSelect");
    const id = select.value;

    if (id === "") {
        alert("Please select an announcement to edit.");
        return;
    }

    const xhr = new XMLHttpRequest();
    xhr.open("POST", "edit.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");

    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            // Redirect to the edit page with the announcement ID as a query parameter
            window.location.href = `edit.php?id=${id}`;
        } else if (xhr.readyState === 4 && xhr.status !== 200) {
            alert("An error occurred while trying to edit the announcement.");
        }
    };

    xhr.send("id=" + id);
}


        window.onload = function() {
            const select = document.getElementById("announcementSelect");
            select.addEventListener("change", function() {
              const selectedOption = this.selectedOptions[0];
              const selectedText = selectedOption.text;
              if(selectedText!=="Select"){
                document.getElementById("title").innerHTML=selectedText;
                document.getElementById("buttons").style.display="block";
              }
              else{
                document.getElementById("title").innerHTML="Select An anouncement!";
                document.getElementById("buttons").style.display="none";
              }
              fetchAnnouncementBody(this.value);
            });
        };
    </script>



  <script src="assets/bootstrap/js/bootstrap.min.js"></script>
  <script src="assets/js/script.min.js"></script>
</body>

</html>