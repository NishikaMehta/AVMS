<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (strlen($_SESSION['avmsaid'] == 0)) {
    header('location:logout.php');
} else {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $query = "SELECT * FROM security_personnel WHERE id='$id'";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_array($result);
        
        if (!$row) {
            header('location: manage-security.php');
            exit;
        }
    }

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $name = $_POST['name'];
        $contact = $_POST['contact'];
        $shift = $_POST['shift'];

        $updateQuery = "UPDATE security_personnel SET name='$name', contact='$contact', shift='$shift' WHERE id='$id'";
        mysqli_query($con, $updateQuery);

        header('location: manage-security.php');
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Edit Security Personnel</title>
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
    <?php $page = 'security'; include 'includes/sidebar.php'; ?>

    <div class="content-wrapper">
        <section class="content-header">
            <h1>Edit Security Personnel</h1>
            <ol class="breadcrumb">
                <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
                <li class="active">Edit Security Personnel</li>
            </ol>
        </section>
        <hr class="mb-0">
        
        <section class="content">
            <div class="row">
                <div class="col-xs-12">
                    <div class="box">
                        <div class="box-header with-border">
                            <h3 class="box-title">Update Details</h3>
                        </div>
                        <div class="box-body">
                            <form action="" method="post">
                                <div class="form-group">
                                    <label for="name">Name:</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?php echo $row['name']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="contact">Contact Number:</label>
                                    <input type="text" class="form-control" id="contact" name="contact" value="<?php echo $row['contact']; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label for="shift">Shift:</label>
                                    <select class="form-control" id="shift" name="shift" required>
                                        <option value="Day" <?php echo ($row['shift'] == 'Day') ? 'selected' : ''; ?>>Day</option>
                                        <option value="Night" <?php echo ($row['shift'] == 'Night') ? 'selected' : ''; ?>>Night</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">Update Security Personnel</button>
                            </form>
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
</body>
</html>
