<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (!isset($_SESSION['security_id'])) {
    header('location: index.php'); // Redirect to login page if not logged in
    exit();
}

$security_id = $_SESSION['security_id'];
$query = mysqli_query($con, "SELECT * FROM security_personnel WHERE ID='$security_id'");
$security = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Security Personnel Dashboard</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet" href="dist/css/custom.css">
</head>
<body class="hold-transition skin-green sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/header.php'; ?>
        <?php $page = 'security_dashboard'; include 'includes/sidebar.php'; ?>

        <div class="content-wrapper">
            <section class="content-header">
                <h1>Welcome, <?php echo htmlspecialchars($security['name']); ?>!</h1>
            </section>

            <section class="content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box box-primary">
                            <div class="box-header with-border">
                                <h3 class="box-title">Your Details</h3>
                            </div>
                            <div class="box-body">
                                <p><strong>Name:</strong> <?php echo htmlspecialchars($security['name']); ?></p>
                                <p><strong>Contact:</strong> <?php echo htmlspecialchars($security['contact']); ?></p>
                                <p><strong>Shift:</strong> <?php echo htmlspecialchars($security['shift']); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php include 'includes/footer.php'; ?>
    </div>
    
    <script src="bower_components/jquery/dist/jquery.min.js"></script>
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="dist/js/adminlte.min.js"></script>
</body>
</html>