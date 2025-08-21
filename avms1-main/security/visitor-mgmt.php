<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (strlen($_SESSION['security_id']) == 0) {
    header('location:logout.php');
} else {
    if (isset($_POST['submit'])) {
        $cvmsaid = $_SESSION['cvmsaid'];
        $visname = $_POST['visname'];
        $contactnumber = $_POST['mobilenumber'];
        $address = $_POST['address'];
        $gender = $_POST['gender'];
        $apartmentno = $_POST['apartmentno'];
        $buildingno = $_POST['buildingno'];
        $whomtomeet = $_POST['whomtomeet'];

        if (!preg_match("/^[a-zA-Z ]*$/", $visname)) {
            $msg = "Only letters and white space allowed in name.";
        } elseif (!preg_match("/^[0-9]{10}$/", $contactnumber)) {
            $msg = "Invalid mobile number. Must be 10 digits.";
        } else {
            $imageData = $_POST['visitor_picture_data'];
            if (!empty($imageData)) {
                $upload_dir = "uploads/visitors/";
                if (!file_exists($upload_dir)) {
                    mkdir($upload_dir, 0777, true);
                }

                $file_name = uniqid() . '.png';
                $file_path = $upload_dir . $file_name;

                $imageData = explode(',', $imageData)[1];
                $imageData = base64_decode($imageData);

                if (file_put_contents($file_path, $imageData)) {
                    $reason = ($_POST['reason'] === 'Others') ? $_POST['custom_reason'] : $_POST['reason'];

                    $query = mysqli_query($con, "INSERT INTO tblvisitor (VisitorName, MobileNumber, Address, Gender, Apartment, BuildingNo, WhomtoMeet, Reason, Picture, Status, outtime, SecurityRemark) 
                    VALUES ('$visname', '$contactnumber', '$address', '$gender', '$apartmentno', '$buildingno', '$whomtomeet', '$reason', '$file_path', 'Pending', NULL, NULL)");

                    if ($query) {
                        $msg = "Visitor entry details have been added successfully.";
                    } else {
                        $msg = "Something went wrong while saving the data.";
                    }
                } else {
                    $msg = "Failed to save the captured image.";
                }
            } else {
                $msg = "No photo was captured.";
            }
        }
    }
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
    <link rel="stylesheet" href="bower_components/datatables.net-bs/css/dataTables.bootstrap.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>
<body class="hold-transition skin-green sidebar-mini">
<div class="wrapper">
    <?php include 'includes/header.php'?>
    <?php $page='visitor-management'; include 'includes/sidebar.php'?>

    <div class="content-wrapper">
        <section class="content-header">
            <h1>Visitor Management</h1>
            <ol class="breadcrumb">
                <li><a href="security_dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="active">Visitors</li>
            </ol>
        </section>
<section class="content">
    <div class="row">
        <div class="col-xs-12">
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">Displaying All Visitor's Entry</h3>
                </div>
                <div class="box-body">
                    <table id="example1" class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Visitor's Name</th>
                                <th>Apartment</th>
                                <th>Whom To Visit</th>
                                <th>Entry Time</th>
                                <th>Exit Time</th>
                                <th>Status</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $ret = mysqli_query($con, "SELECT ID, VisitorName, CONCAT(BuildingNo, ' - ', Apartment) AS BuildingApartment, WhomtoMeet, EnterDate, outtime, Status FROM tblvisitor");
                            $cnt = 1;
                            while ($row = mysqli_fetch_array($ret)) {
                            ?>
                                <tr>
                                    <td><?php echo $cnt; ?></td>
                                    <td><?php echo $row['VisitorName']; ?></td>
                                    <td><?php echo $row['BuildingApartment']; ?></td>
                                    <td><?php echo $row['WhomtoMeet']; ?></td>
                                    <td><?php echo $row['EnterDate']; ?></td>
                                    <td><?php echo (!empty($row['outtime']) ? $row['outtime'] : 'Pending'); ?></td>
                                    <td><?php echo $row['Status']; ?></td>

                                </tr>
                            <?php
                                $cnt++;
                            } ?>
                        </tbody>
                    </table>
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
<script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<script>
  $(function () {
    $('#example1').DataTable();
  })
</script>
</body>
</html>
