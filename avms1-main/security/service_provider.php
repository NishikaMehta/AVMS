<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (!isset($_SESSION['security_id'])) {
    header('location: index.php');
    exit();
}

$security_id = $_SESSION['security_id'];
$query = mysqli_query($con, "SELECT * FROM security_personnel WHERE ID='$security_id'");
$security = mysqli_fetch_array($query);

// Fetch Service Providers List
$service_providers = mysqli_query($con, "SELECT * FROM service_providers ORDER BY id DESC");

// Manual Search Section
$manual_provider = null;
if (isset($_POST['search_by_id'])) {
    $manual_unique_id = mysqli_real_escape_string($con, $_POST['manual_unique_id']);
    $manual_result = mysqli_query($con, "SELECT * FROM service_providers WHERE unique_id='$manual_unique_id'");
    $manual_provider = mysqli_fetch_assoc($manual_result);

    if ($manual_provider) {
        $checkin_result = mysqli_query($con, "SELECT checkin_time FROM service_provider_checkins WHERE provider_unique_id='$manual_unique_id' ORDER BY checkin_time DESC LIMIT 1");
        $manual_provider['last_checkin'] = mysqli_fetch_assoc($checkin_result)['checkin_time'] ?? 'Never';

        // Fetch last check-out time if available
        $checkout_result = mysqli_query($con, "SELECT checkout_time FROM service_provider_checkouts WHERE provider_unique_id='$manual_unique_id' ORDER BY checkout_time DESC LIMIT 1");
        $manual_provider['last_checkout'] = mysqli_fetch_assoc($checkout_result)['checkout_time'] ?? 'Never';
    } else {
        $manual_search_error = "No Service Provider found with Unique ID: $manual_unique_id";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Service Provider Management</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
</head>
<body class="hold-transition skin-green sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/header.php'; ?>
        <?php $page = 'service_providers'; include 'includes/sidebar.php'; ?>

        <div class="content-wrapper">
            <section class="content-header">
                <h1>Manage Service Providers</h1>
            </section>

            <section class="content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box box-warning">
                            <div class="box-header with-border">
                                <h3 class="box-title">Search Service Provider by Unique ID</h3>
                            </div>

                            <div class="box-body">
                                <form method="POST">
                                    <div class="form-group">
                                        <label>Enter Unique ID</label>
                                        <input type="text" name="manual_unique_id" class="form-control" required>
                                    </div>
                                    <button type="submit" name="search_by_id" class="btn btn-warning">Search</button>
                                </form>

                                <?php if (isset($manual_search_error)) { ?>
                                    <div class="alert alert-danger"><?php echo $manual_search_error; ?></div>
                                <?php } elseif ($manual_provider) { ?>
                                    <div class="box box-info">
                                        <div class="box-header with-border">
                                            <h3 class="box-title">Service Provider Details</h3>
                                        </div>
                                        <div class="box-body">
                                            <table class="table table-bordered">
                                                <tr><th>Unique ID</th><td><?php echo $manual_provider['unique_id']; ?></td></tr>
                                                <tr><th>Name</th><td><?php echo $manual_provider['name']; ?></td></tr>
                                                <tr><th>Contact</th><td><?php echo $manual_provider['contact']; ?></td></tr>
                                                <tr><th>Service Type</th><td><?php echo $manual_provider['service_type']; ?></td></tr>
                                                <tr><th>Assigned Flats</th><td><?php echo $manual_provider['assigned_flats']; ?></td></tr>
                                                <tr><th>Last Check-In</th><td><?php echo $manual_provider['last_checkin']; ?></td></tr>
                                                <tr><th>Last Check-Out</th><td><?php echo $manual_provider['last_checkout']; ?></td></tr>
                                                <tr>
                                                    <th>Action</th>
                                                    <td>
                                                        <!-- Show Check-In button -->
                                                        <a href="checkin_service_provider.php?id=<?php echo $manual_provider['unique_id']; ?>" class="btn btn-primary">Check-In</a>
                                                        
                                                        <!-- Show Check-Out button only if already checked in -->
                                                        <?php if ($manual_provider['last_checkin'] !== 'Never') { ?>
                                                            <a href="checkout_service_provider.php?id=<?php echo $manual_provider['unique_id']; ?>" class="btn btn-danger" style="margin-top:5px;">Check-Out</a>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                <?php } ?>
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
