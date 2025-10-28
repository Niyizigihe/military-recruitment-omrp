<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") 
{
    include("connection.php");
    $applicantID = $_POST["appl"];
    $fav_service = $_POST["fav_service"];
    $skills = $_POST["skills"];
    $stmt = $conn->prepare("INSERT INTO specialization (ApplicantID, fav_service,skills) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $applicantID, $fav_service, $skills);
    if ($stmt->execute())
    {
        header("Location:fin.php?send=spec");
    }
    else 
    {
        echo "Error: " . $stmt->error;
    }

    // Close statement and connection
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <title>Application</title>
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i,600,600i&amp;display=swap">
    <link rel="stylesheet" href="assets/css/styles.min.css">
</head>

<body>
    <main class="page contact-us-page">
        <section class="clean-block clean-form dark">
            <?php 
                if(isset($_GET['success']) && isset($_GET['appl']))
                {
                    $appl=$_GET['appl'];
                ?>
                <div class="container" id="spform">
                    <div class="block-heading" style="margin-top: -33px;">

                        <p style='color:green'>Your application is submitted successfully!</p>
                        <p>We appreciate your interest in joining the military. Before you go, we would like to ask a couple more questions to better understand your preferences and skills.</p>

                    </div>
                    <form style="margin-top: 80px;padding-bottom: 28px;" method="POST" action="specializing.php">
                        <input type="hidden" name="appl" value="<?php echo $appl;?>">

                        <label
                            class="form-label form-label form-label form-label" for="name"
                            style="font-size: 18px;font-family: Montserrat, sans-serif;text-align: center;"><span
                                style="color: rgb(59, 153, 224);">Specializing Choice</span></label><label
                            class="form-label form-label form-label form-label" for="name"
                            style="font-size: 14px;font-family: Montserrat, sans-serif;text-align: left;display: block;padding-top: -19px;margin-top: -11px;"><span
                                style="color: rgb(195, 195, 195);">What is your favorite military service?
                                .</span></label>
                        <div class="mb-3"><label class="form-label form-label form-label form-label" for="name">Military
                                Service&nbsp;</label>
                                <select name="fav_service" class="form-control form-control form-control form-control" required>
                                    <option>Infantry</option>
                                    <option>Special Operations Force (SOF)</option>
                                    <option>Air Force</option>
                                    <option>Marine</option>
                                    <option>Military Police (MP)</option>
                                    <option>Counter Terrorism Unit (CTU)</option>
                                    <option>Republican Guard</option>
                                    
                                </select>
                            </div><label
                            class="form-label form-label form-label form-label" for="name">Dou you have any skills? Write them here:</label><textarea class="form-control form-control form-control" type="text" id="name"
                            name="skills"></textarea>
                        <div class="mb-3"></div>
                        <div class="mb-3"><button class="btn btn-primary" type="submit"
                                style="width: 250.375px;margin-bottom: -12px;">Finish</button></div>
                    </form>
                   
                </div>
            <?php 
                }
                else
                {
                    echo "<p>This page is not available now!</p>";
                }
                ?>



        </section>
    </main>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/js/script.min.js"></script>
</body>

</html>
