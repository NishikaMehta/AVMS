<?php
session_start();
include('includes/dbconn.php');

if (strlen($_SESSION['avmsaid'] == 0)) {
    header('location:logout.php');
} 

if (isset($_POST['add_owner'])) {
    // Retrieve form data
    $full_name = mysqli_real_escape_string($con, $_POST['full_name']);
    $apartment_number = mysqli_real_escape_string($con, $_POST['apartment_number']);
    $building_number = mysqli_real_escape_string($con, $_POST['building_number']);
    $contact_number = mysqli_real_escape_string($con, $_POST['contact_number']);
    $username = mysqli_real_escape_string($con, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // SQL query without 'email'
    $query = "INSERT INTO homeowners (full_name, apartment_number, contact_number, username, password) 
              VALUES ('$full_name', '$apartment_number', '$contact_number', '$username', '$password')";

    $result = mysqli_query($con, $query);

    if ($result) {
        $msg = "Homeowner added successfully!";
    } else {
        $msg = "Error adding homeowner. Please try again. Error: " . mysqli_error($con);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Manage Homeowners</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="dist/css/AdminLTE.min.css">
    <link rel="stylesheet" href="dist/css/skins/_all-skins.min.css">
</head>
<body class="hold-transition skin-green sidebar-mini">
    <div class="wrapper">
        <?php include 'includes/header.php'; ?>
        <?php $page = 'homeowners'; include 'includes/sidebar.php'; ?>

        <div class="content-wrapper">
            <section class="content-header">
                <h1>Manage Homeowners</h1>
                <ol class="breadcrumb">
                    <li><a href="dashboard.php"><i class="fa fa-dashboard"></i> Home</a></li>
                    <li class="active">Manage Homeowners</li>
                </ol>
            </section>
            <hr>

            <section class="content">
<?php
$msg = ''; // Initialize the variable to avoid warnings
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Your form handling logic
    if ($form_submitted_successfully) {
        $msg = 'Homeowner added successfully!';
    } else {
        $msg = 'Error: Failed to add homeowner.';
    }
}
?>
<?php if (!empty($msg)) { ?>
    <div class="alert alert-info">
        <?php echo htmlspecialchars($msg); ?>
    </div>
<?php } ?>


                <div class="box box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title">Add New Homeowner</h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i></button>
                        </div>
                    </div>

                    <div class="box-body">
                        <form method="POST">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" class="form-control" name="full_name" required>
                            </div>
  <div class="form-group">
    <label>Apartment Number</label>
    <select class="form-control" name="apartment_number" required>
        <option value="">Select Apartment</option>
        <?php
        // Fetch apartments from the apartment table
        $apartment_query = "SELECT * FROM apartment";
        $apartment_result = mysqli_query($con, $apartment_query);
        while ($apartment = mysqli_fetch_assoc($apartment_result)) {
            echo "<option value='{$apartment['apartment_number']}'>{$apartment['apartment_number']} - {$apartment['building_number']}</option>";
        }
        ?>
    </select>
</div>

                            <div class="form-group">
                                <label>Contact Number</label>
                                <input type="text" class="form-control" name="contact_number" required>
                            </div>
                            <div class="form-group">
                                <label>Username</label>
                                <input type="text" class="form-control" name="username" required>
                            </div>
                            <div class="form-group">
                                <label>Password</label>
                                <input type="password" class="form-control" name="password" required>
                            </div>
                            <button type="submit" name="add_owner" class="btn btn-primary">Add Homeowner</button>
                        </form>
                    </div>
                </div>

                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title">Existing Homeowners</h3>
                    </div>
                    <div class="box-body">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Full Name</th>
                                    <th>Apartment Number</th>
                                    <th>Contact</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $query = "SELECT * FROM homeowners";
                                $result = mysqli_query($con, $query);
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>
        <td>{$row['ID']}</td>
        <td>{$row['full_name']}</td>
        <td>{$row['apartment_number']}</td>
        <td>{$row['contact_number']}</td>
        <td>
            <a href='edit-homeowner.php?id={$row['ID']}' class='btn btn-primary btn-sm'>Edit</a>
            <a href='delete-homeowner.php?id={$row['ID']}' class='btn btn-danger btn-sm'>Delete</a>
        </td>
    </tr>";
}


                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>

        <?php include 'includes/footer.php'; ?>

        <div class="control-sidebar-bg"></div>
    </div>

    <script src="bower_components/jquery/dist/jquery.min.js"></script>
    <script src="bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
    <script src="bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
    <script src="bower_components/fastclick/lib/fastclick.js"></script>
    <script src="dist/js/adminlte.min.js"></script>
    <script src="dist/js/demo.js"></script>
</body>
</html>
