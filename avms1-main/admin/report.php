<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (strlen($_SESSION['avmsaid']) == 0) {
    header('location:logout.php');
} 
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Apartment Visitor Management System</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet" href="dist/css/custom.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<body class="hold-transition skin-green sidebar-mini">
<div class="wrapper">

    <?php include 'includes/header.php'?>
    <?php $page = 'reports'; include 'includes/sidebar.php'?>

    <div class="content-wrapper">
        <section class="content-header">
            <h1>Reports</h1>
            <ol class="breadcrumb">
                <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="active">Reports</li>
            </ol>
        </section>
        <hr class="mb-0">

        <section class="content">
            <?php if ($msg) { 
                echo "<div class='alert alert-success alert-dismissible'>
                        <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                        <h4><i class='icon fa fa-info-circle'></i> Alert!</h4>
                        $msg
                      </div>";
            } ?>

            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Please Choose Date Range</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    </div>
                </div>

                <div class="box-body">
                    <div class="row">
                        <form name="reports" method="POST" action="view-report.php" enctype="multipart/form-data" onsubmit="return validateDates()">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>From</label>
                                    <input type="date" class="form-control" name="fromdate" id="fromdate" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>To</label>
                                    <input type="date" class="form-control" name="todate" id="todate" required>
                                </div>
                            </div>
                            <div class="box-footer">
                                <center><button type="submit" class="btn rounded-0 btn-primary btn-lg" name="submit">Generate</button></center>
                            </div>
                        </form>
                    </div>
                </div>
            </div> 
        </section>
    </div>

    <?php include 'includes/footer.php'?>

</div>

<!-- jQuery -->
<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

<script>
function validateDates() {
    let fromDate = document.getElementById("fromdate").value;
    let toDate = document.getElementById("todate").value;
    let today = new Date().toISOString().split("T")[0];

    if (fromDate === "" || toDate === "") {
        alert("Both dates are required.");
        return false;
    }

    if (fromDate > toDate) {
        alert("The 'From' date cannot be greater than the 'To' date.");
        return false;
    }

    if (toDate > today) {
        alert("The 'To' date cannot be in the future.");
        return false;
    }

    return true;
}
</script>

</body>
</html>
