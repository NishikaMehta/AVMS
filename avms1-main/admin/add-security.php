<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (strlen($_SESSION['avmsaid']) == 0) {
    header('location:logout.php');
    exit();
} 

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $contact = trim($_POST['contact']);
    $shift = $_POST['shift'];
    $login_id = trim($_POST['login_id']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Name validation: Only letters and spaces
    if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
        echo "<script>alert('Invalid Name: Only letters and spaces allowed');</script>";
        exit();
    }

    // Contact number validation: Exactly 10 digits, starting with 9, 8, or 7
    if (!preg_match("/^[987][0-9]{9}$/", $contact)) {
        echo "<script>alert('Invalid Contact: Must be 10 digits and start with 9, 8, or 7');</script>";
        exit();
    }

    // Prepared statement to prevent SQL Injection
    $query = $con->prepare("INSERT INTO security_personnel (name, contact, shift, login_id, password) VALUES (?, ?, ?, ?, ?)");
    $query->bind_param("sssss", $name, $contact, $shift, $login_id, $password);
    
    if ($query->execute()) {
        header('location: manage-security.php');
        exit();
    } else {
        echo "<script>alert('Error: " . $query->error . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Apartment Visitor Management System - Add Security Personnel</title>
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
                <h1>Add Security Personnel</h1>
                <ol class="breadcrumb">
                    <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">Add Security Personnel</li>
                </ol>
            </section>

            <section class="content">
                <div class="row">
                    <div class="col-xs-12">
                        <div class="box">
                            <div class="box-body">
                                <form action="" method="post" onsubmit="return validateForm()">
                                    <div class="form-group">
                                        <label for="name">Name:</label>
                                        <input type="text" class="form-control" id="name" name="name" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="contact">Contact Number:</label>
                                        <input type="text" class="form-control" id="contact" name="contact" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="shift">Shift:</label>
                                        <select class="form-control" id="shift" name="shift" required>
                                            <option value="Day">Day</option>
                                            <option value="Night">Night</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label for="login_id">Login ID:</label>
                                        <input type="text" class="form-control" id="login_id" name="login_id" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="password">Password:</label>
                                        <input type="password" class="form-control" id="password" name="password" required>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Add Security Personnel</button>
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
    <script src="dist/js/adminlte.min.js"></script>

    <script>
        function validateForm() {
            let name = document.getElementById("name").value;
            let contact = document.getElementById("contact").value;

            // Name validation (Only letters and spaces)
            let nameRegex = /^[a-zA-Z ]+$/;
            if (!nameRegex.test(name)) {
                alert("Invalid Name: Only letters and spaces are allowed.");
                return false;
            }

            // Contact validation (Starts with 9, 8, or 7 and is 10 digits)
            let contactRegex = /^[987][0-9]{9}$/;
            if (!contactRegex.test(contact)) {
                alert("Invalid Contact: Must be 10 digits and start with 9, 8, or 7.");
                return false;
            }

            return true;
        }
    </script>

</body>
</html>
