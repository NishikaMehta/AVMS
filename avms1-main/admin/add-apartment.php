<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (strlen($_SESSION['avmsaid']) == 0) {
    header('location:logout.php');
    exit;
}

if (isset($_POST['submit'])) {
    // Retrieve and sanitize inputs
    $apartmentno = trim($_POST['apartmentno']);
    $wing = trim($_POST['wing']);
    $apartmentstatus = trim($_POST['apartmentstatus']);
    $ownername = trim($_POST['ownername']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Validation checks
    if (!preg_match('/^[A-Za-z ]+$/', $ownername)) {
        $msg = "Owner name must contain only alphabets and spaces" ;
    } elseif (!preg_match('/^\d{3}$/', $apartmentno)) {
        $msg = "Apartment number must be exactly 3 digits" ;
    } elseif (!in_array($wing, ['A', 'B', 'C', 'D', 'E', 'F'])) {
        $msg = "Invalid wing selection" ;
    } elseif (!in_array($apartmentstatus, ['Owned', 'Empty'])) {
        $msg = "Invalid apartment status" ;
    } elseif (!preg_match('/^\w{3,20}$/', $username)) {
        $msg = "Username must be 3-20 characters (letters, numbers, underscores only)" ;
    } elseif (strlen($password) < 6) {
        $msg = "Password must be at least 6 characters long" ;
    } else {
        // Hash password
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Check if username already exists
        $check_query = "SELECT 1 FROM apartment WHERE username = ?";
        $stmt = $con->prepare($check_query);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $msg = "Username already exists";
        } else {
            $stmt->close();

            // Insert into database
            $query = "INSERT INTO apartment (apartment_number, building_number, apartment_status, owner_name, username, password) 
                      VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $con->prepare($query);
            $stmt->bind_param("ssssss", $apartmentno, $wing, $apartmentstatus, $ownername, $username, $hashed_password);

            if ($stmt->execute()) {
                $msg = "Apartment and Homeowner Details Added Successfully!";
            } else {
                $msg = "Error: " . $stmt->error;
            }
        }
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Apartment Visitor Management System</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
</head>
<body>
    <div class="wrapper">
        <?php include 'includes/header.php'; ?>
        <?php $page = 'apartment'; include 'includes/sidebar.php'; ?>

        <div class="content-wrapper">
            <section class="content-header">
                <h1>Manage Apartment and Homeowner Details</h1>
            </section>

            <section class="content">
                <?php if (isset($msg)) { ?>
                    <div class='alert alert-info'>
                        <?php echo $msg; ?>
                    </div>
                <?php } ?>

                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title">Fill Apartment & Homeowner Details</h3>
                    </div>
                    <div class="box-body">
                        <form method="POST" action="">
                            <div class="form-group">
                                <label>Homeowner Name</label>
                                <input type="text" class="form-control" name="ownername" required>
                            </div>
                            <div class="form-group">
                                <label>Apartment Number</label>
                                <input type="text" class="form-control" name="apartmentno" required>
                            </div>
                            <div class="form-group">
                                <label>Wing</label>
                                <select class="form-control" name="wing" required>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Apartment Status</label>
                                <select class="form-control" name="apartmentstatus" required>
                                    <option value="Owned">Owned</option>
                                    <option value="Empty">Empty</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <button type="submit" class="btn btn-primary" name="submit">Save</button>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <script src="bower_components/jquery/dist/jquery.min.js"></script>
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>
