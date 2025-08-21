<?php
session_start();
include('includes/dbconn.php');

if (strlen($_SESSION['avmsaid'] == 0)) {
    header('location:logout.php');
}

// Check if 'id' is passed in the URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Sanitize input

    // Delete query
    $query = "DELETE FROM homeowners WHERE ID = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        // Redirect back with success message
        header("Location: manage-homeowners.php?msg=Homeowner deleted successfully!");
    } else {
        // Redirect back with error message
        header("Location: manage-homeowners.php?msg=Error deleting homeowner.");
    }
    $stmt->close();
} else {
    // Redirect back if no ID is passed
    header("Location: manage-homeowners.php");
}
?>
