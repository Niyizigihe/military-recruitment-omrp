<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Success</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i,600,600i&amp;display=swap">
    <link rel="stylesheet" href="assets/css/styles.min.css">
</head>
<body>
    <main class="page contact-us-page">
        <section class="clean-block clean-form dark">
                <div class="container" id="ok">
                    <div class="block-heading" style="margin-top: -33px;">
                        <?php 
                        if(isset($_GET['send']))
                        {
                            $send = $_GET['send'];
                            if($send == "spec")
                            {
                                ?>
                                <h2 style="color:green;">Thank you for providing additional information!</h2>
                                <p>Your input has been received. We appreciate your cooperation in helping us better understand your preferences and skills. </p>
                                <p>Your application is now complete, and we will review it accordingly. You will be notified via email about the status of your application. </p>
                                <p>If you have any further questions or updates, feel free to <a href="contact-us.php">contact</a> us.</p>
                                <br>
                                <?php
                            }
                            else if($send == "contact")
                            {
                                ?>
                                <h2 style="color:green;">Thank you for reaching out to us!</h2>
                                <p>Your input is important to us, and we'll respond to your message as soon as possible. </p>
                                <br>

                                <?php
                            }
                            else
                            {
                                echo "<p>Invalid request!</p>";
                            }
                            echo'<button class="btn btn-primary" style="width: 250.375px;" onclick="window.location.href=\'index.php\'">Go to home</button>';
                        }
                        else
                        {
                            echo "<p>This page is not available now!</p>";
                        }
                        ?>
                        
                    </div>
                </div>
        </section>
    </main>
</body>
</html>