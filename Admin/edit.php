<?php
session_start();
if (!isset($_SESSION['id'])) {
    echo "<script>alert('You are not logged in.');</script>";
    header("Location: login.php");
    exit;
}

include("../connection.php");

// Check if an ID is provided in the URL
if (isset($_GET['id'])) {
    $announcementID = $_GET['id'];

    // Fetch the announcement details from the database
    $stmt = $conn->prepare("SELECT * FROM announcements WHERE AnnouncementID = ?");
    $stmt->bind_param("i", $announcementID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $announcement = $result->fetch_assoc();
    } else {
        echo "Announcement not found.";
        exit;
    }

    $stmt->close();
    $conn->close();
} else {
    echo "No announcement ID provided.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Announcement</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Montserrat:400,400i,700,700i,600,600i&amp;display=swap">
    <link rel="stylesheet" href="assets/css/styles.min.css">
</head>
<body>
    <center>
    <header>
        <div class="container">
            <h1>Edit Announcement</h1>
        </div>
    </header>
    <form action="update_announcement.php" method="POST" style="width: 432px;height: 600;margin: 10;max-width: 660px;padding-bottom: 10px;margin-top: 0px;padding-top: 20px;">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($announcement['AnnouncementID']); ?>">
        <div class="footer-copyright" style="vertical-align: middle;padding-bottom: 0px;padding-top: 0px;margin-top: 0px;background: var(--bs-btn-disabled-color);height: auto;"></div>
        
        <label for="title">Title</label>
        <textarea id="title" class="w-100 h-100 border-0" name="title" required style="border-radius: 57px;resize: none;border-top-left-radius: 5px;border-top-right-radius: 5px;border-bottom-right-radius: 5px;border-bottom-left-radius: 5px;padding-left: 8px;padding-right: 8px;padding-bottom: 3px;border-width: 34px;border-color: var(--bs-blue);border-right-color: var(--bs-blue);box-shadow: inset 1px 1px var(--bs-blue), 1px 1px var(--bs-blue);padding-top: 3px;margin-bottom: 5px;height: 53px;max-height: 0px;min-height: 70px;">
            <?php echo htmlspecialchars($announcement['Title']); ?>
        </textarea>

        <label for="description">Description</label>
        <textarea id="description" class="w-100 h-100 border-0" name="description" required style="border-radius: 57px;resize: none;border-top-left-radius: 5px;border-top-right-radius: 5px;border-bottom-right-radius: 5px;border-bottom-left-radius: 5px;padding-left: 8px;padding-right: 8px;padding-bottom: 3px;border-width: 34px;border-color: var(--bs-blue);border-right-color: var(--bs-blue);box-shadow: inset 1px 1px var(--bs-blue), 1px 1px var(--bs-blue);padding-top: 3px;margin-bottom: 5px;height: 53px;max-height: 0px;min-height: 300px;">
            <?php echo htmlspecialchars($announcement['Description']); ?>
        </textarea>

        <div class="row">
            <div class="col">
                <button class="btn btn-primary" type="submit" style="width: 100%;max-width: 140;padding: 5px 9px;margin-left: 0px;margin-top: 0px;margin-right: 0px;height: 32px;padding-top: 3px;padding-bottom: 3px;">Save changes</button>
                <p style="text-align: left;width: 313px;display: inline-block;margin-bottom: 0px;background: #000000;"></p>
            </div>
        </div>
    </form>
    </center>
</body>
</html>
