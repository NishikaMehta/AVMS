<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (strlen($_SESSION['security_id']) == 0) {
    header('location:logout.php');
} else {
    if (isset($_GET['id']) && is_numeric($_GET['id'])) {
        $visitor_id = intval($_GET['id']);
        $query = mysqli_query($con, "SELECT * FROM tblvisitor WHERE ID='$visitor_id'");

        if (!$query) {
            die("Query failed: " . mysqli_error($con));
        }

        $row = mysqli_fetch_assoc($query);

        if (!$row) {
            die("No visitor found with this ID");
        }
    } else {
        header("location: visitor-mgmt.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Visitor Details</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
</head>
<body class="hold-transition skin-green sidebar-mini">
<div class="wrapper">
    <?php include 'includes/header.php'?>
    <?php $page='visitor-mgmt'; include 'includes/sidebar.php'?>

    <div class="content-wrapper">
        <section class="content-header">
            <h1>Visitor Details</h1>
            <ol class="breadcrumb">
                <li><a href="security_dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
                <li><a href="visitor-mgmt.php">Visitor Management</a></li>
                <li class="active">Visitor Details</li>
            </ol>
        </section>

        <section class="content">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">Visitor Information</h3>
                        </div>
                        <div class="box-body">
                            <table class="table table-bordered">
                                <tr>
                                    <th>Visitor Name</th>
                                    <td><?php echo htmlentities($row['VisitorName']); ?></td>
                                </tr>
                                <tr>
                                    <th>Mobile Number</th>
                                    <td><?php echo htmlentities($row['MobileNumber']); ?></td>
                                </tr>
                                <tr>
                                    <th>Address</th>
                                    <td><?php echo htmlentities($row['Address']); ?></td>
                                </tr>
                                <tr>
                                    <th>Gender</th>
                                    <td><?php echo htmlentities($row['Gender']); ?></td>
                                </tr>
                                <tr>
                                    <th>Apartment</th>
                                    <td><?php echo htmlentities($row['Apartment']); ?></td>
                                </tr>
                                <tr>
                                    <th>Building No</th>
                                    <td><?php echo htmlentities($row['BuildingNo']); ?></td>
                                </tr>
                                <tr>
                                    <th>Whom To Meet</th>
                                    <td><?php echo htmlentities($row['WhomtoMeet']); ?></td>
                                </tr>
                                <tr>
                                    <th>Reason</th>
                                    <td><?php echo htmlentities($row['Reason']); ?></td>
                                </tr>
                                <tr>
                                    <th>Visitor Photo</th>
                                    <td>
                                        <img src="<?php echo htmlentities($row['Picture']); ?>" width="150px" height="150px" onerror="this.src='default.png'">
                                    </td>
                                </tr>
                                <tr>
                                    <th>Entry Time</th>
                                    <td><?php echo htmlentities($row['EnterDate']); ?></td>
                                </tr>
                                <tr>
                                    <th>Exit Time</th>
                                    <td><?php echo !empty($row['outtime']) ? htmlentities($row['outtime']) : 'Pending'; ?></td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td><?php echo htmlentities($row['Status']); ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="box-footer">
                            <a href="visitor-mgmt.php" class="btn btn-primary">Back</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <?php include 'includes/footer.php'?>
</div>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>
