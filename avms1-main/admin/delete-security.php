<?php
session_start();
error_reporting(0);
include('includes/dbconn.php');

if (strlen($_SESSION['avmsaid'] == 0)) {
    header('location:logout.php');
} else {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        $query = "DELETE FROM security_personnel WHERE id='$id'";
        mysqli_query($con, $query);

        header('location: manage-security.php');
    }
}
?>

