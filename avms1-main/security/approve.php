<?php
include('includes/dbconn.php');

$id = intval($_GET['id']);
$action = $_GET['action'];

if ($action == 'accept') {
    $query = mysqli_query($con, "UPDATE tblvisitor SET Status='Approved' WHERE ID='$id'");
} elseif ($action == 'reject') {
    $query = mysqli_query($con, "UPDATE tblvisitor SET Status='Rejected' WHERE ID='$id'");
}

header('Location: visitor_management.php');
exit();
?>
