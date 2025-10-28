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
?>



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
                          <li><a href="contacted-us.php">Contacted Us</a></li>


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
      </nav>