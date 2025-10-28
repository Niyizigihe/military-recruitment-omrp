<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Home - OMRP</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i,600,600i&amp;display=swap">
    <link rel="stylesheet" href="assets/css/styles.min.css">
</head>

<body>
    <nav class="navbar navbar-light navbar-expand-lg fixed-top bg-white clean-navbar">
        <div class="container"><a class="navbar-brand logo" href="#"><b>OMRP</b></a><button data-bs-toggle="collapse"
                data-bs-target="#navcol-1" class="navbar-toggler"><span class="visually-hidden">Toggle
                    navigation</span><span class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navcol-1">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php" style="font-weight: bold;"><span
                                style="color: rgb(0, 0, 0);">Home to apply</span></a></li>
                    <li class="nav-item"><a class="nav-link active" href="guidelines.php"
                            style="font-weight: bold;"><span style="font-weight: normal;">GUIDELINES</span></a></li>
                    <li class="nav-item"><a class="nav-link active" href="privacy.php"><span
                                style="font-weight: normal;">Privacy policy</span></a></li>
                    <li class="nav-item"><a class="nav-link active" href="contact-us.php"><span
                                style="font-weight: normal;">CONTACT US</span></a></li>
                    <li class="nav-item"><a class="nav-link active" href="about-us.php"><span
                                style="font-weight: normal;">ABOUT US</span></a></li>
                    <li class="nav-item" style="margin-right: -53px;"><a class="nav-link active" href="faqs.php"><span
                                style="font-weight: normal;">FAQs</span></a></li>
                </ul>
            </div>
        </div>
    </nav>
    <?php 
    include "chat.php";
        include("connection.php");
        $sql = "SELECT * FROM Announcements ORDER BY UploadDate DESC LIMIT 1";
        $result = $conn->query($sql);
        $row = $result->fetch_assoc();
        $annid = $row["AnnouncementID"];


    ?>
    <main class="page landing-page">
        <section class="clean-block clean-form dark" style="background-image: url('bg.jpg'); background-size: cover;">
            <div class="container" style="opacity: 0.8;">
                <div class="block-heading" style="min-width: 1100;width: 1100;">
                    <h3 class="text-info"
                        style="backdrop-filter: blur(0px);-webkit-backdrop-filter: blur(0px);padding-bottom: 0px;margin-top: -32px;margin-bottom: 9px;">
                        Itangazo</h3>
                    <p style="text-align: center;min-width: 0;max-width: 430;margin-bottom: -23px;padding-left: 0px;">
                    <br>
                    <br>
                    <hh style='color:yellow;'><?= $row["Title"]?></hh>
                </div>

                <form style="width: 550;height: 600;margin: 10;padding: 10;max-width: 660px;"><b><?= date('d-M-Y', strtotime($row["UploadDate"])) ?></b>
<br>
                    <div class="mb-3"><label class="form-label form-label form-label form-label" for="message"
                            style="text-align: justify;">
                            <?= $row["Description"] ?>

                            <br><br></label></div>
                    <div clasds="mb-3">
                        <button class="btn btn-primary" type="button" style="width: 117.0312px;max-width: 140;text-align: center;padding: 5px 9px;" onclick="window.location.href='applyform.php?annid=<?= $annid ?>'">Apply</button>
                        <button class="btn btn-primary" style="margin-left: 14px;width: 117.0312px;" id="shareBtn">Share</button></div>
                </form>
            </div>
        </section>
    </main>
 <?php
 include 'footer.php';
 ?>

    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/script.min.js"></script>
    <script>
        document.getElementById('shareBtn').addEventListener('click', async () => {
            if (navigator.share) {
                try {
                    await navigator.share({
                        title: 'OMRP Army Recruitment',
                        text: 'Check out the OMRP Army Recruitment website!',
                        url: window.location.href,
                    });
                    console.log('Content shared successfully');
                } catch (error) {
                    console.error('Error sharing content:', error);
                }
            } else {
                alert('Sharing is not supported on this browser. Please copy and share the URL manually.');
            }
        });
    </script>
</body>

</html>