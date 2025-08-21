<?php
session_start();
include('includes/dbconn.php');
if (!isset($_SESSION['homeowner_id'])) {
    header('location: index.php');
    exit();
}

$homeowner_id = $_SESSION['homeowner_id'];
$query = mysqli_query($con, "SELECT owner_name FROM apartment WHERE ID='$homeowner_id'");
$homeowner = mysqli_fetch_array($query);

if (!$homeowner) {
    echo "Failed to retrieve homeowner details.";
    exit();
}

$owner_name = $homeowner['owner_name'];
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Visitor Record</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet" href="dist/css/custom.css">
</head>
<body class="hold-transition skin-green sidebar-mini">
    <div class="wrapper">
        <?php include('includes/header.php'); ?>
        <?php $page = 'visitor_record'; include('includes/sidebar.php'); ?>

        <div class="content-wrapper">
            <section class="content-header">
                <h1>Visitor Record</h1>
            </section>

            <section class="content">
                <div class="box box-primary">
                    <div class="box-body">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Visitor Name</th>
                                    <th>Mobile Number</th>
                                    <th>Address</th>
                                    <th>Whom to Meet</th>
                                    <th>Reason</th>
                                    <th>Picture</th>
                                    <th>Entry Date</th>
                                   
                                    <th>Status</th>
                                </tr>
                            </thead>
<tbody>
    <?php
    $query = "SELECT * FROM tblvisitor WHERE TRIM(LOWER(WhomtoMeet)) = TRIM(LOWER('$owner_name')) AND Status IN ('Approved', 'Rejected') ORDER BY EnterDate DESC";
    $result = mysqli_query($con, $query);
    if (!$result) {
        echo "<tr><td colspan='9'>Error: " . mysqli_error($con) . "</td></tr>";
    } else {
        if (mysqli_num_rows($result) > 0) {
            while ($data = mysqli_fetch_array($result)) {
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($data['VisitorName']); ?></td>
                    <td><?php echo htmlspecialchars($data['MobileNumber']); ?></td>
                    <td><?php echo htmlspecialchars($data['Address']); ?></td>
                    <td><?php echo htmlspecialchars($data['WhomtoMeet']); ?></td>
                    <td><?php echo htmlspecialchars($data['Reason']); ?></td>
                    <td><a href="<?php echo htmlspecialchars($data['Picture']); ?>" target="_blank">View Photo</a></td>
                    <td><?php echo htmlspecialchars($data['EnterDate']); ?></td>
                    <td><?php echo htmlspecialchars($data['Status']); ?></td>
                </tr>
                <?php
            }
        } else {
            echo "<tr><td colspan='9' class='text-center'>No visitor records found</td></tr>";
        }
    }
    ?>
</tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>

        <?php include('includes/footer.php'); ?>
    </div>

    <script src="bower_components/jquery/dist/jquery.min.js"></script>
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="dist/js/adminlte.min.js"></script>
</body>
</html>
