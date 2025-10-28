<?php 
include "chat.php";
if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    include("connection.php");
    $names= $_POST["names"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $subject = $_POST["subject"];
    $message = $_POST["message"];
    $stmt = $conn->prepare("INSERT INTO contacts (names, phone, email, subject, message) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $names, $phone, $email, $subject, $message);
    if ($stmt->execute())
    {
        // header("Location:fin.php?send=contact");
        echo "<script>window.location.href='fin.php?send=contact';</script>";
        exit();
    }
    else 
    {
        echo "Error: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Contact Us</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i,600,600i&amp;display=swap">
    <link rel="stylesheet" href="assets/css/styles.min.css">
    <style type="text/css">
        .bg {
    position: relative;
    background-size: cover;
    z-index: 1;
    /* Ensure form content appears above the pseudo-element */
}

.bg::before {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: url('bg1.png');
    background-size: cover;
    opacity: 0.4; /* Adjust opacity to your liking */
    z-index: -1;
}

    </style>
</head>

<body>
    <main class="page contact-us-page">
        <section class="clean-block clean-form dark">
            <div class="container">
                <div class="block-heading" style="margin-top: -33px;">
                    <h2 class="text-info" style="margin-top: 70px;">Contact Us</h2>
                    <p style="margin-top: -8px;margin-bottom: -13px;"><span>Text to introduce Contact us
                            page,&nbsp;</span><br><span style="background-color: rgba(246, 246, 246, 0);">Information
                            security, often referred to as cybersecurity.</span></p>
                </div>
                <form action="contact-us.php" method="POST" class="bg">
                    <div class="mb-3"><label class="form-label form-label form-label form-label"
                            for="name">Names</label>
                            <input class="form-control form-control form-control form-control"
                            type="text" id="names" name="names" required></div>
                    <div class="mb-3"><label class="form-label form-label form-label form-label"
                            for="subject">Phone</label>
                            <input required 
                            class="form-control form-control form-control form-control" type="text" id="phone"
                            name="phone"><label class="form-label form-label form-label form-label" for="subject"
                            style="padding-top: 13px;">E-mail</label>
                            <input
                            class="form-control form-control form-control form-control" type="email" id="email"
                            name="email" required></div><label class="form-label form-label form-label form-label"
                        for="email">Subject</label>
                        <input class="form-control form-control form-control" type="text"
                        id="subject" name="subject" required>
                    <div class="mb-3"></div>
                    <div class="mb-3"><label class="form-label form-label form-label form-label"
                            for="message">Message</label>
                            <textarea
                            class="form-control form-control form-control form-control" id="message"
                            name="message" required></textarea></div>
                    <div class="mb-3">
                        <button class="btn btn-primary" type="submit"
                            style="width: 100%; padding: 10px 0px;">Send</button></div>
                </form>
            </div>
            <nav class="navbar navbar-light navbar-expand-lg fixed-top bg-white clean-navbar">
                <div class="container"><a class="navbar-brand logo" href="#"><b>OMRP</b></a><button
                        data-bs-toggle="collapse" data-bs-target="#navcol-1" class="navbar-toggler"><span
                            class="visually-hidden">Toggle navigation</span><span
                            class="navbar-toggler-icon"></span></button>
                    <div class="collapse navbar-collapse" id="navcol-1">
                        <ul class="navbar-nav ms-auto">
                            <li class="nav-item"><a class="nav-link" href="index.php" style="font-weight: bold;"><span
                                        style="color: rgb(0, 0, 0);"><span
                                            style="font-weight: normal !important; color: rgba(0, 0, 0, 0.9);">Home to
                                            apply</span></span></a></li>
                            <li class="nav-item"><a class="nav-link active" href="guidelines.php"
                                    style="font-weight: bold;"><span style="font-weight: normal;">GUIDELINES</span></a>
                            </li>
                            <li class="nav-item"><a class="nav-link active" href="privacy.php"><span
                                        style="font-weight: normal;">Privacy policy</span></a></li>
                            <li class="nav-item"><a class="nav-link active" href="contact-us.php"><span
                                        style="font-weight: normal;"><strong><span style="color: rgb(0, 0, 0);">CONTACT
                                                US</span></strong></span></a></li>
                            <li class="nav-item"><a class="nav-link active" href="about-us.php"><span
                                        style="font-weight: normal;">ABOUT US</span></a></li>
                            <li class="nav-item" style="margin-right: -53px;"><a class="nav-link active"
                                    href="faqs.php"><span style="font-weight: normal;">FAQs</span></a></li>
                        </ul>
                    </div>
                </div>
            </nav>
        </section>
        <?php
include 'footer.php';
?>
    </main>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/script.min.js"></script>
</body>

</html>