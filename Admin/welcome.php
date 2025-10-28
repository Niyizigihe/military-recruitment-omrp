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
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
  <title>Welcome</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i,600,600i&amp;display=swap">
  <link rel="stylesheet" href="assets/css/styles.min.css">
</head>

<body>
  <?php include("header.php");?>
    <section class="clean-block clean-form dark" style="height: 592.5px;padding-bottom: 0px; background-image: url('../bg5.jpg'); background-size: cover;">
      <div class="container">
        <div class="block-heading" style="min-width: 1100;width: 1100;padding-top: 171px;">
          <p
            style="text-align: center;margin-top: 70px;padding-top: 8px;margin-bottom: 30px;opacity: 1;border-width: 73px;padding-left: 0px;max-width: 578px;">
            <span
              style="color: rgb(0, 128, 255);font-size: 29px;line-height: 34.5px;"><strong><em>Welcome, <?= $fname ?>!</em></strong><br><strong><em>You're
                  logged in as Admin</em></strong></span></p>
        </div>
      </div>
    
    </section>
    <footer class="page-footer dark" style="padding-top: 0px;">
      <div class="footer-copyright"
        style="padding-bottom: 21px;padding-top: 20px;margin-top: 0px;color: rgb(43,136,230);">
        <p>© 2024 OMRP</p>
      </div>
    </footer>
  </main>
  <script src="assets/bootstrap/js/bootstrap.min.js"></script>
  <script src="assets/js/script.min.js"></script>
</body>

</html>