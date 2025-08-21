<?php
session_start();
error_reporting(E_ALL);
include('includes/dbconn.php');

if (!isset($_SESSION['homeowner_id'])) {
    header('location: index.php');
    exit();
}

$homeowner_id = $_SESSION['homeowner_id'];
$query = mysqli_query($con, "SELECT * FROM apartment WHERE ID='$homeowner_id'");
$homeowner = mysqli_fetch_array($query);

if (!$homeowner) {
    echo "Failed to retrieve homeowner details.";
    exit();
}

// Fetch pending visitors
$visitorQuery = mysqli_query($con, "SELECT COUNT(*) as pending_count FROM tblvisitor WHERE WhomtoMeet = '".$homeowner['owner_name']."' AND Status = 'Pending'");
$visitorData = mysqli_fetch_array($visitorQuery);
$pendingCount = $visitorData['pending_count'];

// Fetch unseen notifications (show_alert = 1)
$notificationsQuery = mysqli_query($con, "SELECT * FROM notifications WHERE user_id = '$homeowner_id' AND show_alert = 1 ORDER BY created_at DESC");
$notifications = mysqli_fetch_all($notificationsQuery, MYSQLI_ASSOC);

// Prepare JS alert messages
$jsAlerts = [];

if ($pendingCount > 0) {
    $jsAlerts[] = "You have {$pendingCount} visitor(s) waiting for approval. Check the Visitor Request Section.";
}

if (!empty($notifications)) {
    $combinedMessages = '';
    foreach ($notifications as $notification) {
        $combinedMessages .= $notification['message'] . "\\n\\n";
        $notifId = $notification['id'];
        // Mark as seen
        mysqli_query($con, "UPDATE notifications SET show_alert = 0 WHERE id = '$notifId'");
    }
    $jsAlerts[] = $combinedMessages;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Homeowner Dashboard</title>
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
    <?php $page = 'homeowner_dashboard'; include 'includes/sidebar.php'; ?>

    <div class="content-wrapper">
        <section class="content-header">
            <h1>Welcome, <?php echo htmlspecialchars($homeowner['owner_name']); ?>!</h1>
        </section>

        <section class="content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="box box-primary">
                        <div class="box-header with-border">
                            <h3 class="box-title">Your Apartment Details</h3>
                        </div>
                        <div class="box-body">
                            <p><strong>Name:</strong> <?php echo htmlspecialchars($homeowner['owner_name']); ?></p>
                            <p><strong>Apartment Number:</strong> <?php echo htmlspecialchars($homeowner['apartment_number']); ?></p>
                            <p><strong>Building Number:</strong> <?php echo htmlspecialchars($homeowner['building_number']); ?></p>
                            <p><strong>Apartment Status:</strong> <?php echo htmlspecialchars($homeowner['apartment_status']); ?></p>
                            <p><strong>Username:</strong> <?php echo htmlspecialchars($homeowner['username']); ?></p>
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

<script>
    window.onload = function () {
        <?php
        foreach ($jsAlerts as $alert) {
            echo "alert(\"" . addslashes($alert) . "\");\n";
        }
        ?>
    };
</script>

</body>
</html>
