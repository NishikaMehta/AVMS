<?php 
session_start();
error_reporting(E_ALL); // Enable error reporting for debugging
include('includes/dbconn.php');

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = mysqli_real_escape_string($con, $_POST['password']);
    $role = $_POST['role'];

    // Admin Login
    if ($role == 'admin') {
        $password = md5($password); // Use md5 if stored that way
        $query_admin = mysqli_query($con, "SELECT ID FROM tbladmin WHERE UserName='$username' AND Password='$password'");
        
        if (mysqli_num_rows($query_admin) > 0) {
            $ret_admin = mysqli_fetch_array($query_admin);
            $_SESSION['avmsaid'] = $ret_admin['ID'];
            header('location: admin/dashboard.php');
            exit();
        } else {
            $msg = "Invalid Admin Details, Please Try Again!";
        }
    }

    // Homeowner Login
    elseif ($role == 'homeowner') {
        $stmt = $con->prepare("SELECT ID, password FROM apartment WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $ret_homeowner = $result->fetch_assoc();
        $stmt->close();

        if ($ret_homeowner && password_verify($password, $ret_homeowner['password'])) {
            $_SESSION['homeowner_id'] = $ret_homeowner['ID'];
            header('location: homeowner/homeowner_dashboard.php');
            exit();
        } else {
            $msg = "Invalid Homeowner Details, Please Try Again!";
        }
    }

    // Security Personnel Login
    elseif ($role == 'security') {
        $stmt = $con->prepare("SELECT ID, password FROM security_personnel WHERE login_id = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $ret_security = $result->fetch_assoc();
        $stmt->close();

        if ($ret_security && password_verify($password, $ret_security['password'])) {
            $_SESSION['security_id'] = $ret_security['ID'];
            header('location: security/security_dashboard.php');
            exit();
        } else {
            $msg = "Invalid Security Personnel Details, Please Try Again!";
        }
    } else {
        $msg = "Please select a valid role.";
    }
}
?>


<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Apartment Visitor Management System</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="plugins/iCheck/square/blue.css">
  <link rel="stylesheet" href="dist/css/custom.css">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">

  <style>
    html, body {
      height: 100%;
      width: 100%;
    }
    body {
      background-image: url('./dist/img/bg.jpg') !important;
      background-repeat: no-repeat !important;
      background-size: cover !important;
      background-position: center center !important;
    }
    .login-logo a, .register-logo a {
      color: #fff;
    }
  </style>
</head>
<body class="hold-transition login-page">
<div class="login-box">
  <div class="login-logo">
    <a href=""><b>Apartment Visitor</b> Management System</a>
  </div>

  <div class="login-box-body">
    <p class="login-box-msg">Log In to start your session</p>

    <form method="POST">

      <!-- Role selection -->
      <div class="form-group">
        <label for="role">Login As:</label>
        <select class="form-control" name="role" required>
          //<option value="">Select Role</option>
          <option value="admin">Admin</option>
          <option value="security">Security Personnel</option>
          <option value="homeowner">Home Owner</option>
        </select>
      </div>

      <div class="form-group has-feedback">
        <input type="text" class="form-control" name="username" placeholder="Username" required>
        <span class="glyphicon glyphicon-user form-control-feedback"></span>
      </div>

      <div class="form-group has-feedback">
        <input type="password" class="form-control" name="password" placeholder="Password" required>
        <span class="glyphicon glyphicon-lock form-control-feedback"></span>
      </div>

      <div class="text-right">
        <button type="submit" name="login" class="btn btn-primary rounded-0 btn-flat">Login</button>
      </div>

    </form>

    <a href="forgotpw.php">I forgot my password</a><br>

  </div>
</div>

<script src="bower_components/jquery/dist/jquery.min.js"></script>
<script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
<script src="plugins/iCheck/icheck.min.js"></script>
<script>
  $(function () {
    $('input').iCheck({
      checkboxClass: 'icheckbox_square-blue',
      radioClass: 'iradio_square-blue',
      increaseArea: '20%' /* optional */
    });
  });
</script>
</body>
</html>
