<?php
session_start();
include('includes/dbconn.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login_id = $_POST['login_id'];
    $password = $_POST['password'];

    // Query to find the personnel by login ID
    $query = "SELECT * FROM security_personnel WHERE login_id='$login_id'";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_array($result);

    if ($row) {
        // Verify the password
        if (password_verify($password, $row['password'])) {
            $_SESSION['security_id'] = $row['id']; // Store their ID in session
            header('location: visitor-entry.php'); // Redirect to the visitor entry page
            exit;
        } else {
            $error_message = "Invalid login credentials.";
        }
    } else {
        $error_message = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Security Personnel Login</title>
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2>Security Personnel Login</h2>
        <?php if (isset($error_message)) { echo "<div class='alert alert-danger'>$error_message</div>"; } ?>
        <form action="" method="post">
            <div class="form-group">
                <label for="login_id">Login ID:</label>
                <input type="text" class="form-control" id="login_id" name="login_id" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>
</body>
</html>
