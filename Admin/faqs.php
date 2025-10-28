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
  <title>FAQs</title>
  <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet"
    href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i,600,600i&amp;display=swap">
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
    padding: 10px;
    border-radius: 10px;
}

.popup label {
    margin-bottom: 5px;
    display: block;
}

.popup textarea {
    margin-bottom: 10px;
    width: 100%;
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

.popup .btn-primary {
    width: 100%;
    max-width: 140px;
    padding: 5px 9px;
}
  </style>
</head>

<body>
  <main class="page landing-page">
    <div id="overlay"></div>
    <section class="clean-block clean-form dark">
      <div class="container">
        <div class="block-heading" style="min-width: 1100;width: 1100;">
          <p
            style="text-align: center;margin-top: 37px;padding-top: 8px;margin-bottom: -24px;opacity: 1;border-width: 73px;padding-left: 0px;max-width: 578px;">
            <span style="color: rgb(0, 128, 255);">Users' unanswered<strong> Frequently asked Questions</strong></span></p>
        </div>
        <form style="width: 550;height: 600;margin: 10;max-width: 660px;padding-bottom: 22px;margin-top: 0px;padding-top: 24px;">
          <?php
              include("../connection.php");
              $query = "SELECT * FROM faqs where Answered = 0";
              $result = $conn->query($query);
              if ($result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) 
                  {
                    $faqid= $row["FAQID"];
                    $qn= $row["Question"];
          ?>




          <div class="footer-copyright"
            style="vertical-align: middle;padding-bottom: 0px;padding-top: 0px;margin-top: 0px;background: var(--bs-btn-disabled-color);height: auto;">
          </div>
          <div class="mb-3"></div>
          <div class="row">
            <div class="col">
              <span style="color: rgb(255, 255, 255);text-align: left;padding-left: 8px;display: block;background: #e3e3e3;margin-bottom: 6px;margin-top: 0px;padding-top: 3px;padding-bottom: 3px;padding-right: 8px;">
                <span style="color: rgb(0, 0, 0);"><?= $row["Question"] ?></span><br>
                <!-- <span style="color: rgb(0, 0, 0);">sdfvfdsa</span> -->
              </span>
              <buttonm class="btn btn-primary  reply-button" style="width: 100%; padding: 5px 9px;margin-left: 0PX;margin-top: 0px;margin-right: 0px;height: 32px;padding-top: 3px;padding-bottom: 3px;" data-qid="<?php echo $faqid; ?>" data-qn="<?php echo $qn; ?>"> Reply &amp; Post</buttonm>
              <p style="text-align: left;width: 313px;display: inline-block;margin-bottom: 0px;background: #000000;">
              </p>
            </div>
          </div>

          <?php 
              }
                } else {
                    echo "No FAQs found.";
                }

                $conn->close();
          ?>
        </form>
      </div>

<div id="replyPopupForm" class="popup">
<form id="replyForm" style="width: 432px;height: 600;margin: 10;max-width: 660px;padding-bottom: 10px;margin-top: 0px;padding-top: 20px;">
          <span
            style="color: rgb(255, 255, 255);text-align: right;padding-left: 8px;display: block;background: rgba(255,255,255,0);margin-bottom: 6px;margin-top: -10px;padding-top: -1px;padding-bottom: 3px;padding-right: 8px;margin-right: -29px;font-size: 21px;"><span
              style="color: rgb(255, 0, 0); cursor: pointer;" id="closeReplyPopup" class="close-popup">X</span></span>
          <div class="footer-copyright"
            style="vertical-align: middle;padding-bottom: 0px;padding-top: 0px;margin-top: 0px;background: var(--bs-btn-disabled-color);height: auto;">
          </div>
          <div class="mb-3"></div>
          <input type="hidden" id="questionId" name="questionId">
<label>Question</label>
<textarea id="questionReply" class="w-100 h-100 border-0"
            style="border-radius: 57px;resize: none;border-top-left-radius: 5px;border-top-right-radius: 5px;border-bottom-right-radius: 5px;border-bottom-left-radius: 5px;padding-left: 8px;padding-right: 8px;padding-bottom: 3px;border-width: 34px;border-color: var(--bs-blue);border-right-color: var(--bs-blue);box-shadow: inset 1px 1px var(--bs-blue), 1px 1px var(--bs-blue);padding-top: 3px;margin-bottom: 5px;height: 53px;max-height: 0px;min-height: 113px;"></textarea>


            <label>Answer</label>
          <textarea id="answerReply" class="w-100 h-100 border-0"
            style="border-radius: 57px;resize: none;border-top-left-radius: 5px;border-top-right-radius: 5px;border-bottom-right-radius: 5px;border-bottom-left-radius: 5px;padding-left: 8px;padding-right: 8px;padding-bottom: 3px;border-width: 34px;border-color: var(--bs-blue);border-right-color: var(--bs-blue);box-shadow: inset 1px 1px var(--bs-blue), 1px 1px var(--bs-blue);padding-top: 3px;margin-bottom: 5px;height: 53px;max-height: 0px;min-height: 113px;"></textarea>
          <div class="row">
            <div class="col">
              <button class="btn btn-primary" type="submit" id="submitReplyButton"
                style="width: 100%; padding: 5px 9px; margin-top: 0px; margin-right: 0px; height: 32px; padding-top: 3px;padding-bottom: 3px;">Reply
                &amp; Post</button>
              <p style="text-align: left;width: 313px;display: inline-block;margin-bottom: 0px;background: #000000;">
              </p>
            </div>
          </div>
        </form>
      </div>







      <div id="dataTable_length" class="dataTables_length" aria-controls="dataTable"></div>
      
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
  <div class="footer-copyright" style="padding-bottom: 21px;padding-top: 20px;margin-top: -36px;background: #222425;">
    <p style="text-align: center;"><span style="color: rgb(255, 255, 255);">© 2024 OMRP</span></p>
  </div>

  <script type="text/javascript">
 document.addEventListener('DOMContentLoaded', function() {
    // Get all elements with the class "replyButton"
    var replyButtons = document.querySelectorAll('.reply-button');

    // Attach event listeners to each button
    replyButtons.forEach(function(button) {
        button.addEventListener('click', function() {
            var questionId = button.dataset.qid; // Get the question ID from data attribute
            var question = button.dataset.qn; // Get the question from data attribute
            document.getElementById('overlay').style.display = 'block';
            document.getElementById('replyPopupForm').style.display = 'block';
            document.getElementById('questionReply').value = question; // Set the question in the textarea
            document.getElementById('questionId').value = questionId; // Set the question ID in the hidden input field
        });
    });

    // Close the popup when clicking on the overlay or close button
    document.getElementById('overlay').addEventListener('click', function() {
        document.getElementById('overlay').style.display = 'none';
        document.getElementById('replyPopupForm').style.display = 'none';
    });

    document.getElementById('closeReplyPopup').addEventListener('click', function() {
        document.getElementById('overlay').style.display = 'none';
        document.getElementById('replyPopupForm').style.display = 'none';
    });

    // Form submission handling
    document.getElementById('replyForm').addEventListener('submit', function(event) {
        event.preventDefault();
        var questionId = document.getElementById('questionId').value; // Get the question ID
        var questionReply = document.getElementById('questionReply').value;
        var answerReply = document.getElementById('answerReply').value;
        var submitReplyButton = document.getElementById('submitReplyButton');
        submitReplyButton.innerText = 'Sending...';
        submitReplyButton.disabled = true;

        var xhr = new XMLHttpRequest();
        xhr.open('POST', 'submit-faq-reply.php', true); // Change to your actual endpoint
        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.onreadystatechange = function() {
            if (xhr.readyState === 4) {
                submitReplyButton.innerText = 'Reply & Post';
                submitReplyButton.disabled = false;
                if (xhr.status === 200) {
                    var response = JSON.parse(xhr.responseText);
                    if (response.success) {
                        document.getElementById('replyPopupForm').style.display = 'none';
                        alert('Reply submitted successfully');
                        window.location.href='faqs.php';
                    } else {
                        alert(response.error);
                        window.location.href='faqs.php';
                    }
                } else {
                    alert('There was an error submitting your reply.');
                    window.location.href='faqs.php';
                }
            }
        };
        var data = JSON.stringify({ questionId: questionId, question: questionReply, answer: answerReply }); // Pass question ID along with answer
        xhr.send(data);
    });
});


  </script>
  <script src="assets/bootstrap/js/bootstrap.min.js"></script>
  <script src="assets/js/script.min.js"></script>
</body>

</html>