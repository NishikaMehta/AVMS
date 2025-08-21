<?php
    session_start();
    error_reporting(0);
    include('includes/dbconn.php');

    if (strlen($_SESSION['avmsaid']) == 0) {
        header('location:logout.php');
    } else {
        if (isset($_POST['submit'])) {
            $eid = $_GET['editid'];
            $apartmentstatus = $_POST['apartmentstatus'];
            $ownername = $_POST['ownername'];
            $username = $_POST['username'];
            $password = $_POST['password'];
            
            // Update query
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $query = mysqli_query($con, "UPDATE apartment SET apartment_status='$apartmentstatus', owner_name='$ownername', username='$username', password='$hashed_password' WHERE ID='$eid'");
            } else {
                $query = mysqli_query($con, "UPDATE apartment SET apartment_status='$apartmentstatus', owner_name='$ownername', username='$username' WHERE ID='$eid'");
            }
            
            if ($query) {
                $msg = "Apartment details have been updated successfully.";
            } else {
                $msg = "Something went wrong. Please try again.";
            }
        }
    }
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Update Apartment Details</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
</head>
<body class="hold-transition skin-green sidebar-mini">
<div class="wrapper">
    <?php include 'includes/header.php'; ?>
    <?php $page = 'apartment'; include 'includes/sidebar.php'; ?>
    <div class="content-wrapper">
        <section class="content-header">
            <h1>Update Apartment Details</h1>
        </section>
        <section class="content">
            <?php if ($msg) { echo "<div class='alert alert-success'>$msg</div>"; } ?>
            <div class="box box-default">
                <div class="box-header with-border">
                    <h3 class="box-title">Modify Apartment Details</h3>
                </div>
                <?php
                    $eid = $_GET['editid'];
                    $ret = mysqli_query($con, "SELECT * FROM apartment WHERE ID='$eid'");
                    while ($row = mysqli_fetch_array($ret)) {
                ?>
                <div class="box-body">
                    <form method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Apartment Number</label>
                                    <input type="text" class="form-control" value="<?php echo $row['apartment_number']; ?>" disabled>
                                </div>
                                <div class="form-group">
                                    <label>Owner Name</label>
                                    <input type="text" name="ownername" class="form-control" value="<?php echo $row['owner_name']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Username</label>
                                    <input type="text" name="username" class="form-control" value="<?php echo $row['username']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label>Password (Leave blank to keep unchanged)</label>
                                    <input type="password" name="password" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label>Apartment Status</label>
                                    <select class="form-control" name="apartmentstatus" required>
                                        <option value="Owned" <?php echo ($row['apartment_status'] == 'Owned') ? 'selected' : ''; ?>>Owned</option>
                                        <option value="Empty" <?php echo ($row['apartment_status'] == 'Empty') ? 'selected' : ''; ?>>Empty</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Building Number</label>
                                    <input type="text" class="form-control" value="<?php echo $row['building_number']; ?>" disabled>
                                </div>
                            </div>
                        </div>
                        <div class="box-footer">
                            <center><button type="submit" class="btn btn-primary" name="submit">Update Apartment</button></center>
                        </div>
                    </form>
                </div>
                <?php } ?>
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
