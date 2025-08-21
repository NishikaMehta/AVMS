<?php
    session_start();
    error_reporting(0);
    include('includes/dbconn.php');

    if (strlen($_SESSION['avmsaid']==0)) {
        header('location:logout.php');
    } else {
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
    <?php $page='visitor-management'; include 'includes/sidebar.php'?>

    <div class="content-wrapper">
        <section class="content-header">
            <h1>Visitor Details</h1>
            <ol class="breadcrumb">
                <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="active">Details</li>
            </ol>
        </section>
        <hr class="mb-0">

        <section class="content">
            <?php
                $eid=$_GET['editid'];
                $ret=mysqli_query($con,"SELECT * from tblvisitor where ID='$eid'");
                while ($row=mysqli_fetch_array($ret)) {
            ?>
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Visitor Information</h3>
                    <div class="box-tools pull-right">
                        <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                    </div>
                </div>

                <div class="box-body">
                    <div class="pull-left image">
                        <?php if (!empty($row['Picture'])) { ?>
                            <img src="<?php echo $row['Picture']; ?>" class="img-circle" alt="Visitor Image" style="width: 300px; height: 300px;">
                        <?php } else { ?>
                            <img src="dist/img/default-profile.png" class="img-circle" alt="Default Visitor Image" style="width: 300px; height: 300px;">
                        <?php } ?>
                    </div>

                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group" style="margin-top: 20px;">
                                    <label>Full Name</label>
                                    <input type="text" class="form-control" value="<?php echo $row['VisitorName'];?>" readonly>
                                </div>  

                                <div class="form-group">
                                    <label>Address</label>
                                    <input type="text" class="form-control" value="<?php echo $row['Address'];?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Apartment Number</label>
                                    <input type="text" class="form-control" value="<?php echo $row['Apartment'];?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Whom to Visit</label>
                                    <input type="text" class="form-control" value="<?php echo $row['WhomtoMeet'];?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Entry Date and Time</label>
                                    <input type="text" class="form-control" value="<?php echo $row['EnterDate'];?>" readonly>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Contact Number</label>
                                    <input type="number" class="form-control" value="<?php echo $row['MobileNumber'];?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Gender</label>
                                    <input type="text" class="form-control" value="<?php echo $row['Gender'];?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Building Number</label>
                                    <input type="text" class="form-control" value="<?php echo $row['BuildingNo'];?>" readonly>
                                </div>

                                <div class="form-group">
                                    <label>Reason</label>
                                    <input type="text" class="form-control" value="<?php echo $row['Reason'];?>" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </section>
    </div>

    <?php include 'includes/footer.php'?>
</div>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
<script src="bower_components/fastclick/lib/fastclick.js"></script>
<script src="dist/js/adminlte.min.js"></script>
</body>
</html>

<?php } ?>
