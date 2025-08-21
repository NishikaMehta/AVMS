<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (!isset($_SESSION['homeowner_id'])) {
    header('location: index.php');
    exit();
}

$homeowner_id = $_SESSION['homeowner_id'];
$query = mysqli_query($con, "SELECT * FROM apartment WHERE ID='$homeowner_id'");
$homeowner = mysqli_fetch_array($query);

// Fetch ALL service providers in the society
$service_providers = mysqli_query($con, "SELECT * FROM service_providers ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>All Service Providers</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
</head>
<body class="hold-transition skin-green sidebar-mini">
<div class="wrapper">

    <?php include 'includes/header.php'; ?>
    <?php $page = 'homeowner_service_providers'; include 'includes/sidebar.php'; ?>

    <div class="content-wrapper">
        <section class="content-header">
            <h1>All Working Service Providers</h1>
        </section>

        <section class="content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="box box-success">
                        <div class="box-header with-border">
                            <h3 class="box-title">Registered Service Providers in the Society</h3>
                        </div>
                        <div class="box-body table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Unique ID</th>
                                        <th>Name</th>
                                        <th>Contact</th>
                                        <th>Service Type</th>
                                        <th>Assigned Flats</th>
                                        <th>Last Check-In</th>
                                        <th>Last Check-Out</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    while ($row = mysqli_fetch_assoc($service_providers)) {
                                        $provider_id = $row['unique_id'];

                                        // Last Check-In
                                        $checkin_query = mysqli_query($con, "SELECT checkin_time FROM service_provider_checkins WHERE provider_unique_id='$provider_id' ORDER BY checkin_time DESC LIMIT 1");
                                        $last_checkin = mysqli_fetch_assoc($checkin_query)['checkin_time'] ?? 'Never';

                                        // Last Check-Out
                                        $checkout_query = mysqli_query($con, "SELECT checkout_time FROM service_provider_checkouts WHERE provider_unique_id='$provider_id' ORDER BY checkout_time DESC LIMIT 1");
                                        $last_checkout = mysqli_fetch_assoc($checkout_query)['checkout_time'] ?? 'Never';
                                    ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($row['unique_id']); ?></td>
                                            <td><?php echo htmlspecialchars($row['name']); ?></td>
                                            <td><?php echo htmlspecialchars($row['contact']); ?></td>
                                            <td><?php echo htmlspecialchars($row['service_type']); ?></td>
                                            <td><?php echo htmlspecialchars($row['assigned_flats']); ?></td>
                                            <td><?php echo htmlspecialchars($last_checkin); ?></td>
                                            <td><?php echo htmlspecialchars($last_checkout); ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div> <!-- box-body -->
                    </div> <!-- box -->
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
