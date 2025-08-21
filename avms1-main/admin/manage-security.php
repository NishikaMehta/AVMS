<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (strlen($_SESSION['avmsaid'] == 0)) {
    header('location:logout.php');
} else {
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Apartment Visitor Management System - Manage Security Personnel</title>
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

        <?php include 'includes/header.php' ?>

        <?php $page = 'security'; include 'includes/sidebar.php' ?>

        <div class="content-wrapper">
            <section class="content-header">
                <h1>
                    Manage Security Personnel
                </h1>
                <ol class="breadcrumb">
                    <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">Manage Security Personnel</li>
                </ol>
            </section>
            <hr class="mb-0">

            <section class="content">
                <div class="row">
                    <div class="col-xs-12">

                        <div class="box">
                            <div class="box-header">
                                <h3 class="box-title">
                                    <a href="add-security.php">
                                        <button type="button" class="btn btn-block btn-primary btn-sm rounded-0">
                                            <i class="fa fa-plus"></i> Add New Security Personnel
                                        </button>
                                    </a>
                                </h3>
                            </div>
                            <div class="box-body">
                                <table id="example1" class="table table-bordered table-hover table-striped">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Name</th>
                                            <th>Contact Number</th>
                                            <th>Shift</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $ret = mysqli_query($con, "SELECT * from security_personnel");
                                        $cnt = 1;
                                        while ($row = mysqli_fetch_array($ret)) {
                                        ?>
                                            <tr>
                                                <td><?php echo $cnt; ?></td>
                                                <td><?php echo $row['name']; ?></td>
                                                <td><?php echo $row['contact']; ?></td>
                                                <td><?php echo $row['shift']; ?></td>
                                                <td class="text-center">
                                                    <a href="edit-security.php?id=<?php echo $row['id']; ?>" title="Edit"><i class="fa fa-edit" style="color:green;"></i></a>
                                                    <a href="delete-security.php?id=<?php echo $row['id']; ?>" title="Delete"><i class="fa fa-trash" style="color:red;"></i></a>
                                                </td>
                                            </tr>
                                        <?php
                                            $cnt = $cnt + 1;
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>

        <?php include 'includes/footer.php' ?>

        <div class="control-sidebar-bg"></div>
    </div>

    <script src="bower_components/jquery/dist/jquery.min.js"></script>
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    <script src="dist/js/adminlte.min.js"></script>
    
    <script>
        $(function () {
            $('#example1').DataTable()
        })
    </script>
</body>
</html>

<?php } ?>
