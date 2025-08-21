<?php
session_start();
include('includes/dbconn.php');

if (strlen($_SESSION['avmsaid'] == 0)) {
    header('location:logout.php');
}

// Check if 'id' is passed in the URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sanitize input

    // Fetch homeowner details
    $query = "SELECT * FROM homeowners WHERE ID = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $homeowner = $result->fetch_assoc();
    $stmt->close();
} else {
    header("Location: manage-homeowners.php");
}

// Handle form submission
if (isset($_POST['update_owner'])) {
    $full_name = mysqli_real_escape_string($con, $_POST['full_name']);
    $apartment_number = mysqli_real_escape_string($con, $_POST['apartment_number']);
    $contact_number = mysqli_real_escape_string($con, $_POST['contact_number']);
    $username = mysqli_real_escape_string($con, $_POST['username']);

    // Update query
    $query = "UPDATE homeowners SET full_name = ?, apartment_number = ?, contact_number = ?, username = ? WHERE ID = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("ssssi", $full_name, $apartment_number, $contact_number, $username, $id);

    if ($stmt->execute()) {
        header("Location: manage-homeowners.php?msg=Homeowner updated successfully!");
    } else {
        $msg = "Error updating homeowner: " . $stmt->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Homeowner</title>
    <link rel="stylesheet" href="bower_components/bootstrap/dist/css/bootstrap.min.css">
</head>
<body>
    <div class="container">
        <h2>Edit Homeowner</h2>
        <?php if (isset($msg)) { echo "<div class='alert alert-danger'>$msg</div>"; } ?>
        <form method="POST">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" class="form-control" name="full_name" value="<?php echo htmlspecialchars($homeowner['full_name']); ?>" required>
            </div>
            <div class="form-group">
                <label>Apartment Number</label>
                <input type="text" class="form-control" name="apartment_number" value="<?php echo htmlspecialchars($homeowner['apartment_number']); ?>" required>
            </div>
            <div class="form-group">
                <label>Contact Number</label>
                <input type="text" class="form-control" name="contact_number" value="<?php echo htmlspecialchars($homeowner['contact_number']); ?>" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" class="form-control" name="username" value="<?php echo htmlspecialchars($homeowner['username']); ?>" required>
            </div>
            <button type="submit" name="update_owner" class="btn btn-primary">Update Homeowner</button>
            <a href="manage-homeowners.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>
