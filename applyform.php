<?php
include "chat.php";
if (!isset($_GET['annid']) || !filter_var($_GET['annid'], FILTER_VALIDATE_INT)) {
    echo "Invalid data!";
    exit();
}
$annid = $_GET['annid'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Application</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i,600,600i&amp;display=swap">
    <link rel="stylesheet" href="assets/css/styles.min.css">
</head>

<body>
    <main class="page contact-us-page">
        <section class="clean-block clean-form dark" style="background-image: url('bg7.jpg'); background-size: cover;">
            <div class="container">
                <div class="block-heading" style="margin-top: -33px;">
                    <h2 class="text-info" style="margin-top: 71px;"><font color="yellow">Apply</font></h2>
                    <p style="margin-top: -8px;margin-bottom: -13px;"><span
                            style="background-color: rgba(246, 246, 246, 0);">
                        <p>Join Our Team Today!</p>

                        <p style="text-align:justify;">Ready to take the next step towards a fulfilling career in the armed forces? Complete the application form below to begin your journey with us. We're excited to welcome dedicated individuals like you who are committed to serving their country. Your adventure starts here!</p>
                </div>
                <form action="apply.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="annid" value="<?= $annid ?>">
                    <label class="form-label form-label form-label form-label" for="name"
                        style="font-size: 18px;font-family: Montserrat, sans-serif;text-align: center;"><span
                            style="color: rgb(59, 153, 224);">1. Personal Information</span></label>
                    <div class="mb-3"><label class="form-label form-label form-label form-label" for="name">ID
                            Number</label>
                            <input required class="form-control form-control form-control form-control" type="number"
                            id="name" name="nid" maxlength="16"></div><label class="form-label form-label form-label form-label"
                        for="name">First name</label>
                        <input required class="form-control form-control form-control" type="text"
                        id="name" name="fname"><label class="form-label form-label form-label form-label" for="name"
                        style="padding-top: 13px;">Last name</label>
                        <input required
                        class="form-control form-control form-control" type="text" id="name" name="lname">
                    <div class="mb-3"><label class="form-label form-label form-label form-label" for="subject"
                            style="padding-top: 13px;">Phone</label>
                            <input required
                            class="form-control form-control form-control form-control" type="phone" id="email"
                            name="phone" value="+250"><label class="form-label form-label form-label form-label" for="subject"
                            style="padding-top: 13px;">E-mail</label>
                            <input required
                            class="form-control form-control form-control form-control" type="email" id="email"
                            name="email"></div><label class="form-label form-label form-label form-label"
                        for="email">Age</label>
                        <input required class="form-control form-control form-control" type="number"
                        id="subject" name="age">


<label class="form-label form-label form-label form-label"
                        for="email">Your Height</label>
                        <input required class="form-control form-control form-control" type="text"
                        id="subject" name="height">

                    <div class="mb-3"></div><label class="form-label form-label form-label form-label" for="email">Your Weight</label>
                    <input required class="form-control form-control form-control" type="text" id="subject"
                        name="weight"><label class="form-label form-label form-label form-label" for="name"
                        style="font-size: 18px;font-family: Montserrat, sans-serif;text-align: center;margin-top: 33px;"><span
                            style="color: rgb(59, 153, 224);">2. Educational Background</span></label>
                            <label
                        class="form-label form-label form-label form-label" for="name" style="display: block;">Your
                        highest level of Education</label>
                        <select name="education_level" class="form-control form-control form-control">
                            <option>Ordinary Level (S3)</option>
                            <option>Advanced Level (A2)</option>
                            <option>Advanced Diploma (A1)</option>
                            <option>Bachelor (A0)</option>
                            <option>Masters Degree</option>
                            
                        </select>
                        <label
                        class="form-label form-label form-label form-label" for="name"
                        style="display: block;padding-top: 13px;">Combination (Enter 0 if not applicable)</label>
                        <input required
                        class="form-control form-control form-control" type="text" id="subject-1" name="combination"><label
                        class="form-label form-label form-label form-label" for="name"
                        style="display: block;padding-top: 13px;">College</label>
                        <input required
                        class="form-control form-control form-control" type="text" id="subject-2" name="college">
                        <label
                        class="form-label form-label form-label form-label" for="name"
                        style="display: block;padding-top: 13px;">+
                        Attach Degree</label>
                        <input required type="file" name="degree" class="form-control form-control form-control" 
                        style="margin-top: 13px;background: rgba(253,13,13,0);color: var(--bs-btn-border-color);">
                        <label class="form-label form-label form-label form-label" for="name"
                        style="font-size: 18px;font-family: Montserrat, sans-serif;text-align: left;margin-top: 33px;display: block;"><span
                            style="color: rgb(59, 153, 224);">3. Residence information</span></label>
                            <label
                        class="form-label form-label form-label form-label" for="name"
                        style="display: block;">Province</label>
                        <select name="province" class="form-control form-control form-control">
                            <option>North</option>
                            <option>South</option>
                            <option>East</option>
                            <option>West</option>
                            <option>Kigali</option>
                        </select>
                        <label
                        class="form-label form-label form-label form-label" for="name"
                        style="display: block;padding-top: 13px;">District</label>
                        <input required
                        class="form-control form-control form-control" type="text" id="subject-1" name="district"><label
                        class="form-label form-label form-label form-label" for="name"
                        style="display: block;">Sector</label>
                        <input required class="form-control form-control form-control"
                        type="text" id="subject-1" name="sector"><label
                        class="form-label form-label form-label form-label" for="name"
                        style="display: block;padding-top: 13px;">Cell</label>
                        <input required
                        class="form-control form-control form-control" type="text" id="subject-2" name="cell">
                        <label
                        class="form-label form-label form-label form-label" for="name"
                        style="font-size: 18px;font-family: Montserrat, sans-serif;text-align: left;margin-top: 33px;display: block;"><span
                            style="color: rgb(59, 153, 224);">4. Additional Documents</span></label>
                            <label
                        class="form-label form-label form-label form-label" for="name"
                        style="display: block;margin-bottom: 5px;"><em>i. Medical Certificate</em></label>
                        <!-- <button
                        class="btn btn-primary" type="submit"
                        style="width: 146.375px;background: rgba(253,13,13,0);color: var(--bs-btn-border-color);padding: 5px 13px;">+
                        Attach Doc</button> -->

                        <input required type="file" name="medical" class="form-control form-control form-control" 
                        style="margin-top: 13px;background: rgba(253,13,13,0);color: var(--bs-btn-border-color);">


                        <label class="form-label form-label form-label form-label" for="name"
                        style="display: block;margin-top: 13px;margin-bottom: 5px;"><em>ii. Criminal Record Document</em></label>
                        <!-- button class="btn btn-primary" type="submit"
                        style="width: 146.375px;background: rgba(253,13,13,0);color: var(--bs-btn-border-color);">+
                        Attach Doc</button> -->

                        <input required type="file" name="criminal" class="form-control form-control form-control" 
                        style="margin-top: 13px;background: rgba(253,13,13,0);color: var(--bs-btn-border-color);">

                    <div class="mb-3"><label class="form-label form-label form-label form-label" for="name"
                            style="display: block;margin-top: 13px;margin-bottom: 5px;"><em>iii. National ID Card</em></label>
                            <!-- <button class="btn btn-primary" type="submit"
                            style="width: 146.375px;background: rgba(253,13,13,0);color: var(--bs-btn-border-color);">+
                            Attach Doc</button> -->

                            <input required type="file" name="idcard" class="form-control form-control form-control" 
                        style="margin-top: 13px;background: rgba(253,13,13,0);color: var(--bs-btn-border-color);">
                            <label class="form-label form-label form-label form-label" for="name"
                            style="font-size: 18px;font-family: Montserrat, sans-serif;text-align: left;margin-top: 33px;display: block;"><span
                                style="color: rgb(59, 153, 224);">5. Motivation</span></label>
                                <label
                            class="form-label form-label form-label form-label" for="name"
                            style="display: block;margin-bottom: 11px;margin-top: -12px;text-align: justify;--bs-body-font-size: -2rem;font-size: 14px;color: rgb(137,137,137);"><em>Write
                                in few words why you want to join the military&nbsp;.... </em></label>
                                <textarea
                            class="form-control form-control form-control form-control" id="message"
                            name="letter"></textarea></div>
                            <label class="form-label form-label form-label form-label"
                        for="name"
                        style="display: block;margin-bottom: 11px;margin-top: 26px;text-align: justify;"><em>Before you
                            Apply, make sure you have read the Application and Selection criteria, on <a onclick="return confirm('If you continue, any data in the form will be lost!');" href="guidelines.php">Guidelines</a>&nbsp;page and
                            you fit with required conditions . . .</em>
                        </label>
                    <div class="mb-3"><button class="btn btn-primary" type="submit"
                            style="width: 250.375px;">Apply</button></div>
                </form>
                <nav class="navbar navbar-light navbar-expand-lg fixed-top bg-white clean-navbar">
                    <div class="container"><a class="navbar-brand logo" href="#"><b>OMRP</b></a><button
                            data-bs-toggle="collapse" data-bs-target="#navcol-1" class="navbar-toggler"><span
                                class="visually-hidden">Toggle navigation</span><span
                                class="navbar-toggler-icon"></span></button>
                        <div class="collapse navbar-collapse" id="navcol-1">
                            <ul class="navbar-nav ms-auto">
                                <li class="nav-item"><a class="nav-link active" href="index.php"
                                        style="font-weight: bold;"><span style="font-weight: normal;">Home
                                            apply</span></a></li>
                                <li class="nav-item"><a class="nav-link active" href="guidelines.php"
                                        style="font-weight: bold;"><span
                                            style="font-weight: normal;">GUIDILINES</span></a></li>
                                <li class="nav-item"><a class="nav-link active" href="privacy.php"><span
                                            style="font-weight: normal;">Privacy policy</span></a></li>
                                <li class="nav-item"><a class="nav-link active" href="contact-us.php"><span
                                            style="font-weight: normal;">CONTACT US</span></a></li>
                                <li class="nav-item"><a class="nav-link active" href="about-us.php"><span
                                            style="font-weight: normal;">ABOUT US</span></a></li>
                                <li class="nav-item" style="margin-right: -53px;"><a class="nav-link active"
                                        href="faqs.php"><span style="font-weight: normal;">FAQs</span></a></li>
                            </ul>
                        </div>
                    </div>
                </nav>
            </div>
        </section>
        <?php
include 'footer.php';
?>
    </main>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/script.min.js"></script>
</body>

</html>