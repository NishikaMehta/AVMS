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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['visitor_id']) && !empty($_POST['visitor_id'])) {
        $visitor_id = mysqli_real_escape_string($con, $_POST['visitor_id']);

        if (isset($_POST['approve'])) {
            $update_query = "UPDATE tblvisitor SET Status='Approved' WHERE ID='$visitor_id'";
            mysqli_query($con, $update_query);
            echo "<script>alert('Visitor request approved.'); window.location.href='visitor-entrry-request.php';</script>";
        } elseif (isset($_POST['reject'])) {
            $update_query = "UPDATE tblvisitor SET Status='Rejected' WHERE ID='$visitor_id'";
            mysqli_query($con, $update_query);
            echo "<script>alert('Visitor request rejected.'); window.location.href='visitor-entrry-request.php';</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Visitor Entry Requests</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
    <link rel="stylesheet" href="dist/css/custom.css">
</head>
<body class="hold-transition skin-green sidebar-mini">
    <div class="wrapper">
        <?php include('includes/header.php'); ?>
        <?php $page = 'visitor_requests'; include('includes/sidebar.php'); ?>

        <div class="content-wrapper">
            <section class="content-header">
                <h1>Visitor Entry Requests</h1>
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
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM tblvisitor WHERE TRIM(LOWER(WhomtoMeet)) = TRIM(LOWER('$owner_name')) AND Status='Pending'";
                                $result = mysqli_query($con, $query);

                                if (!$result) {
                                    echo "<tr><td colspan='9' class='text-center'>Error: " . mysqli_error($con) . "</td></tr>";
                                } elseif (mysqli_num_rows($result) == 0) {
                                    echo "<tr><td colspan='9' class='text-center'>No visitor requests currently.</td></tr>";
                                } else {
                                    while ($data = mysqli_fetch_array($result)) {
                                        ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($data['VisitorName']); ?></td>
                                            <td><?php echo htmlspecialchars($data['MobileNumber']); ?></td>
                                            <td><?php echo htmlspecialchars($data['Address']); ?></td>
                                            <td><?php echo htmlspecialchars($data['WhomtoMeet']); ?></td>
                                            <td><?php echo htmlspecialchars($data['Reason']); ?></td>
                                            <td>
                                                <a href="<?php echo htmlspecialchars($data['Picture']); ?>" target="_blank">View Photo</a>
                                            </td>
                                            <td><?php echo htmlspecialchars($data['EnterDate']); ?></td>

                                            <td>
                                                <form method="post" style="display:inline-block;">
                                                    <input type="hidden" name="visitor_id" value="<?php echo $data['ID']; ?>">
                                                    <button type="submit" name="approve" class="btn btn-success btn-sm">Approve</button>
                                                </form>
                                                <form method="post" style="display:inline-block;">
                                                    <input type="hidden" name="visitor_id" value="<?php echo $data['ID']; ?>">
                                                    <button type="submit" name="reject" class="btn btn-danger btn-sm">Reject</button>
                                                </form>
                                            </td>
                                        </tr>
                                        <?php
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
