<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (strlen($_SESSION['avmsaid'] == 0)) {
    header('location:logout.php');
} else {
    // Fetch visitor details based on ID
    $id = intval($_GET['id']);
    $query = mysqli_query($con, "SELECT * FROM tblvisitor WHERE ID = '$id'");
    $row = mysqli_fetch_array($query);
    if (!$row) {
        echo "Visitor not found.";
        exit;
    }

    // Dummy photo URL (You can replace this with a dynamic path if available)
    $dummyPhotoUrl = "path/to/dummy/photo.jpg"; // Update this path accordingly

?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Visitor Details</title>
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container">
    <h1>Visitor Details</h1>
    <div class="row">
        <div class="col-md-6">
            <h3>Name: <?php echo $row['VisitorName']; ?></h3>
            <h3>Contact: <?php echo $row['MobileNumber']; ?></h3>
            <h3>Gender: <?php echo $row['Gender']; ?></h3>
            <h3>Building: <?php echo $row['BuildingNo']; ?></h3>
            <h3>Apartment: <?php echo $row['Apartment']; ?></h3>
            <h3>Whom To Visit: <?php echo $row['WhomtoMeet']; ?></h3>
            <h3>Entry Time: <?php echo $row['EnterDate']; ?></h3>
        </div>
        <div class="col-md-6">
            <h3>Visitor Photo:</h3>
            <img src="<?php echo $dummyPhotoUrl; ?>" alt="Visitor Photo" class="img-responsive" style="width: 100%; height: auto;">
        </div>
    </div>
    <a href="visitor-management.php" class="btn btn-primary">Back to Visitor Management</a>
</div>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>

<?php } ?>
