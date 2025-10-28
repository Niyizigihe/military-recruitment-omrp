<?php 
include "chat.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>FAQs</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i,600,600i&amp;display=swap">
    <link rel="stylesheet" href="assets/css/styles.min.css">
    <style type="text/css">
    #overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.5);
    z-index: 999;
}

/* Popup form styles */
.popup {
    display: none;
    position: fixed;
    left: 50%;
    top: 50%;
    transform: translate(-50%, -50%);
    z-index: 1000;
    padding: 20px;
    border-radius: 10px;
}

.popup form {
    display: flex;
    flex-direction: column;
}

#closePopup {
    cursor: pointer;
    align-self: flex-end;
    font-size: 20px;
}


#successPopup {
    display: none;
    padding: 20px;
}
    </style>
</head>

<body>
    <div id="overlay"></div>
    <main class="page landing-page">
        <section class="clean-block clean-form dark">
            <div class="container">
                <div class="block-heading" style="min-width: 1100;width: 1100;">
                    <p
                        style="text-align: center;margin-top: 37px;padding-top: 8px;margin-bottom: -24px;opacity: 1;border-width: 73px;padding-left: 0px;max-width: 578px;font-size: 23px;">
                        <span style="color: rgb(0, 128, 255);">Frequently Asked Questions</span></p>
                </div>
 <div id="successPopup" class="popup">
        <div style="padding: 20px; background-color: White; border-radius: 5px">
            <p><i>Success! Your question has been submitted.</i></p>
            <center><button id="closeSuccessPopup" style="cursor: pointer; padding: 3px 30px; background-color: green; border-radius: 5px; border: 0px; color: white; ">Ok</button></center>
        </div>
    </div>

<div id="popupForm" class="popup">
        <form id="faqForm" style="width: 400px; margin: 10; max-width: 660px;padding-bottom: 10px;margin-top: 0px;padding-top: 20px;">
            <span id="closePopup" style="color: rgb(255, 255, 255);text-align: right;padding-left: 8px;display: block;background: rgba(255,255,255,0);margin-bottom: 6px;margin-top: -10px;padding-top: -1px;padding-bottom: 3px;padding-right: 8px;margin-right: -29px;font-size: 21px;">
                <span style="color: rgb(255, 0, 0);">X</span>
            </span>
            <div class="footer-copyright" style="vertical-align: middle;padding-bottom: 0px;padding-top: 0px;margin-top: 0px;background: var(--bs-btn-disabled-color);height: auto;"></div>
            <div class="mb-3"></div>
            <textarea id="question" required class="w-100 h-100 border-0" style="border-radius: 57px;resize: none;border-top-left-radius: 5px;border-top-right-radius: 5px;border-bottom-right-radius: 5px;border-bottom-left-radius: 5px;padding-left: 8px;padding-right: 8px;padding-bottom: 3px;border-width: 34px;border-color: var(--bs-blue);border-right-color: var(--bs-blue);box-shadow: inset 1px 1px var(--bs-blue), 1px 1px var(--bs-blue);padding-top: 3px;margin-bottom: 5px;height: 53px;max-height: 0px;min-height: 113px;"></textarea>
            <div class="row">
                <div class="col">
                    <button id="submitButton" class="btn btn-primary" type="submit" style="width: 100%; padding: 15px 9px; margin-left: 0px; margin-top: 3px;margin-right: 0px; padding-top: 7px;padding-bottom: 7px;">Ask</button>
                    <p style="text-align: left;width: 313px;display: inline-block;margin-bottom: 0px;background: #000000;"></p>
                </div>
            </div>
        </form>
    </div>

<button class="btn btn-primary"
                        style="width: 132.0312px;max-width: 140;text-align: center;padding: 5px 9px;" id="askButton">Ask Question</button>
                <form style="width: 550;height: 600;margin: 10;max-width: 660px;">

                    <?php

                        include("connection.php");
                        $query = "SELECT Question, Answer FROM faqs where Answered = 1";
                        $result = $conn->query($query);

                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) 
                            {
                                //echo "<strong>Q: " . $row["Question"] . "</strong><br>";

                                echo '<p
                        style="background: var(--bs-blue);text-align: justify;padding: 8px;padding-top: 3px;padding-bottom: 5px;line-height: 20px;border-radius: 6px;max-width: 470px;margin-top: -5px;">
                        <span style="color: rgb(255, 255, 255);background-color: rgb(13, 110, 253);"> '. $row["Question"] .' </span></p>';


                            echo '<p
                        style="background: rgba(13,110,253,0.09);text-align: justify;padding: 8px;padding-top: 3px;padding-bottom: 5px;line-height: 20px;border-radius: 0;max-width: 586px;margin-top: -11px;margin-left: 98px;border-top-width: 14px;border-top-color: var(--bs-blue);margin-bottom: 38px;">
                        <span style="color: rgb(13, 110, 253);background-color: rgba(13, 110, 253, 0);">'. $row["Answer"] .'</span></p>';
                                //echo "A: " . $row["Answer"] . "<br><br>";
                            }
                        } else {
                            echo "No FAQs found.";
                        }

                        $conn->close();
                        ?>

                    <div class="mb-3"></div>
                </form>
            </div>
        </section>
        <nav class="navbar navbar-light navbar-expand-lg fixed-top bg-white clean-navbar">
            <div class="container"><a class="navbar-brand logo" href="#"><b>OMRP</b></a><button data-bs-toggle="collapse"
                    data-bs-target="#navcol-1" class="navbar-toggler"><span class="visually-hidden">Toggle
                        navigation</span><span class="navbar-toggler-icon"></span></button>
                <div class="collapse navbar-collapse" id="navcol-1">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link" href="index.php" style="font-weight: bold;"><span
                                    style="color: rgb(0, 0, 0);"><span style="font-weight: normal !important;">Home to
                                        apply</span></span></a></li>
                        <li class="nav-item"><a class="nav-link active" href="guidelines.php"
                                style="font-weight: bold;"><span style="font-weight: normal;">GUIDELINES</span></a></li>
                        <li class="nav-item"><a class="nav-link active" href="privacy.php"><span
                                    style="font-weight: normal;">Privacy policy</span></a></li>
                        <li class="nav-item"><a class="nav-link active" href="contact-us.php"><span
                                    style="font-weight: normal;">CONTACT US</span></a></li>
                        <li class="nav-item"><a class="nav-link active" href="about-us.php"><span
                                    style="font-weight: normal;">ABOUT US</span></a></li>
                        <li class="nav-item" style="margin-right: -53px;"><a class="nav-link active"
                                href="faqs.php"><span style="font-weight: normal;"><strong><span
                                            style="color: rgb(0, 0, 0);">FAQs</span></strong></span></a></li>
                    </ul>
                </div>
            </div>
        </nav>
        <?php
include 'footer.php';
?>
    </main>
    <script type="text/javascript">
    document.getElementById('askButton').addEventListener('click', function() {
    document.getElementById('overlay').style.display = 'block';
    document.getElementById('popupForm').style.display = 'block';
});

document.getElementById('closePopup').addEventListener('click', function() {
    document.getElementById('overlay').style.display = 'none';
    document.getElementById('popupForm').style.display = 'none';
});

document.getElementById('closeSuccessPopup').addEventListener('click', function() {
    document.getElementById('overlay').style.display = 'none';
    document.getElementById('successPopup').style.display = 'none';
});

window.addEventListener('click', function(event) {
    if (event.target == document.getElementById('overlay')) {
        document.getElementById('overlay').style.display = 'none';
        document.getElementById('popupForm').style.display = 'none';
        document.getElementById('successPopup').style.display = 'none';
    }
});

document.getElementById('faqForm').addEventListener('submit', function(event) {
    event.preventDefault();
    var question = document.getElementById('question').value;
    var submitButton = document.getElementById('submitButton');
    submitButton.innerText = 'Sending...';
    submitButton.disabled = true;

    var xhr = new XMLHttpRequest();
    xhr.open('POST', 'submit-question.php', true); // Change to your actual endpoint
    xhr.setRequestHeader('Content-Type', 'application/json');
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4) {
            submitButton.innerText = 'Ask';
            submitButton.disabled = false;
            if (xhr.status === 200) {
                var response = JSON.parse(xhr.responseText);
                if (response.success) {
                    document.getElementById('popupForm').style.display = 'none';
                    document.getElementById('successPopup').style.display = 'block';
                } else {
                    alert(response.error);
                }
            } else {
                alert('There was an error submitting your question.');
            }
        }
    };
    var data = JSON.stringify({ question: question });
    xhr.send(data);
});

    </script>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/script.min.js"></script>
</body>

</html>